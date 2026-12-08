# /// script
# requires-python = ">=3.10"
# dependencies = [
#     "youtube-transcript-api>=1.2",
#     "yt-dlp",
# ]
# ///
"""Download the transcripts of every video of a YouTube channel.

Each transcript is saved as docs/transcripts/<publication date>.txt, for example
2025-12-10.txt. The oldest videos come first. A video whose file already exists is
skipped, so the script only downloads the missing episodes when it runs again.

YouTube blocks an IP that sends too many anonymous requests. The script then stops:
run it again later, it continues where it stopped. With --cookies-from-browser or
--cookies, the script sends the cookies of a YouTube account and downloads the
subtitles with yt-dlp, which YouTube blocks much less. A cookies file gives access to
the account: keep it out of the repository.

Usage, from the root of the project:

    pipx run .claude/scripts/fetch_transcripts.py
    pipx run .claude/scripts/fetch_transcripts.py --cookies-from-browser firefox
    pipx run .claude/scripts/fetch_transcripts.py --cookies-from-browser "firefox:/mnt/c/Users/<user>/AppData/Roaming/Mozilla/Firefox/Profiles/<profile>"
    pipx run .claude/scripts/fetch_transcripts.py --cookies ~/.config/youtube-cookies.txt
"""

from __future__ import annotations

import argparse
import json
import sys
import time
from datetime import datetime
from pathlib import Path

from youtube_transcript_api import RequestBlocked, YouTubeTranscriptApi
from yt_dlp import YoutubeDL
from yt_dlp.networking.exceptions import HTTPError
from yt_dlp.utils import DownloadError

PROJECT_DIR = Path(__file__).resolve().parents[2]


class Blocked(Exception):
    """YouTube refuses the requests of this IP or of this account."""


class NoSubtitles(Exception):
    """The video has no subtitles in the requested language."""


def auth_options(cookies: Path | None, browser: str | None) -> dict:
    """Return the yt-dlp options that send the cookies of a YouTube account."""
    if cookies is not None:
        return {"cookiefile": str(cookies)}
    if browser is not None:
        name, _, profile = browser.partition(":")
        # yt-dlp expects (browser, profile, keyring, container).
        return {"cookiesfrombrowser": (name, profile or None, None, None)}
    return {}


def ydl_options(auth: dict) -> dict:
    return {
        "quiet": True,
        "no_warnings": True,
        "skip_download": True,
        # Without a JavaScript runtime, YouTube returns almost no video format and yt-dlp
        # stops. The script only needs the metadata and the subtitles.
        "ignore_no_formats_error": True,
        **auth,
    }


def list_video_ids(channel: str, auth: dict, min_minutes: float) -> list[str]:
    """Return the ids of the videos that last at least min_minutes, the oldest first."""
    # The /videos tab excludes the shorts and the live streams.
    url = f"https://www.youtube.com/{channel}/videos"
    with YoutubeDL(ydl_options(auth) | {"extract_flat": True}) as ydl:
        info = ydl.extract_info(url, download=False)
    ids = []
    for entry in info.get("entries") or []:
        if not entry.get("id"):
            continue
        duration = entry.get("duration")
        # A video without a known duration is kept, so that no episode is lost.
        if duration is not None and duration < min_minutes * 60:
            print(f"short  {entry['id']}: {format_timestamp(duration)} ({entry.get('title', '')})")
            continue
        ids.append(entry["id"])
    # The tab lists the newest video first.
    return list(reversed(ids))


def extract_video(ydl: YoutubeDL, video_id: str) -> dict:
    try:
        return ydl.extract_info(f"https://www.youtube.com/watch?v={video_id}", download=False)
    except DownloadError as error:
        if "429" in str(error) or "not a bot" in str(error):
            raise Blocked(str(error)) from error
        raise


def publication_date(info: dict) -> str:
    return datetime.strptime(info["upload_date"], "%Y%m%d").date().isoformat()


def format_timestamp(seconds: float) -> str:
    minutes, seconds = divmod(int(seconds), 60)
    hours, minutes = divmod(minutes, 60)
    return f"{hours:02d}:{minutes:02d}:{seconds:02d}"


def fetch_with_api(api: YouTubeTranscriptApi, video_id: str, language: str) -> tuple[str, str, list[str]]:
    with YoutubeDL(ydl_options({})) as ydl:
        info = extract_video(ydl, video_id)
    try:
        transcript = api.fetch(video_id, languages=[language])
    except RequestBlocked as error:
        raise Blocked(str(error)) from error
    lines = [f"[{format_timestamp(snippet.start)}] {snippet.text}" for snippet in transcript]
    return publication_date(info), info.get("title", ""), lines


def fetch_with_ytdlp(video_id: str, language: str, auth: dict) -> tuple[str, str, list[str]]:
    with YoutubeDL(ydl_options(auth)) as ydl:
        info = extract_video(ydl, video_id)
        # Subtitles written by the channel first, then the automatic ones in the original language.
        tracks = (
            (info.get("subtitles") or {}).get(language)
            or (info.get("automatic_captions") or {}).get(f"{language}-orig")
            or (info.get("automatic_captions") or {}).get(language)
            or []
        )
        url = next((track["url"] for track in tracks if track.get("ext") == "json3"), None)
        if url is None:
            raise NoSubtitles(f"no {language} subtitles")
        try:
            data = json.loads(ydl.urlopen(url).read())
        except HTTPError as error:
            if error.status == 429:
                raise Blocked(str(error)) from error
            raise

    lines = []
    for event in data.get("events", []):
        text = "".join(segment.get("utf8", "") for segment in event.get("segs") or []).strip()
        if text:
            lines.append(f"[{format_timestamp(event.get('tStartMs', 0) / 1000)}] {text}")
    return publication_date(info), info.get("title", ""), lines


def find_existing_file(output_dir: Path, video_url: str) -> Path | None:
    for path in output_dir.glob("*.txt"):
        with path.open(encoding="utf-8") as file:
            if video_url in file.readline() + file.readline():
                return path
    return None


def free_path(output_dir: Path, date: str) -> Path:
    """Return <date>.txt, or <date>-2.txt... when another video has the same date."""
    path = output_dir / f"{date}.txt"
    number = 2
    while path.exists():
        path = output_dir / f"{date}-{number}.txt"
        number += 1
    return path


def main() -> int:
    parser = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
    parser.add_argument("--channel", default="@alafrench", help="channel handle (default: @alafrench)")
    parser.add_argument("--language", default="fr", help="transcript language (default: fr)")
    parser.add_argument(
        "--output",
        type=Path,
        default=PROJECT_DIR / "docs" / "transcripts",
        help="output directory (default: docs/transcripts)",
    )
    cookies = parser.add_mutually_exclusive_group()
    cookies.add_argument(
        "--cookies-from-browser",
        metavar="BROWSER[:PROFILE]",
        help="read the YouTube cookies of a browser, for example firefox or firefox:<profile directory>",
    )
    cookies.add_argument("--cookies", type=Path, help="cookies.txt file of a YouTube account (Netscape format)")
    parser.add_argument(
        "--min-minutes",
        type=float,
        default=40,
        help="ignore the videos shorter than this, such as teasers (default: 40)",
    )
    parser.add_argument("--delay", type=float, default=5.0, help="seconds between two videos (default: 5)")
    args = parser.parse_args()

    if args.cookies is not None and not args.cookies.is_file():
        print(f"{args.cookies} does not exist", file=sys.stderr)
        return 2

    auth = auth_options(args.cookies, args.cookies_from_browser)
    args.output.mkdir(parents=True, exist_ok=True)
    api = YouTubeTranscriptApi()
    failures: list[str] = []

    video_ids = list_video_ids(args.channel, auth, args.min_minutes)
    print(f"{len(video_ids)} videos of {args.min_minutes:g} minutes or more on {args.channel}")

    for video_id in video_ids:
        video_url = f"https://www.youtube.com/watch?v={video_id}"
        existing = find_existing_file(args.output, video_url)
        if existing is not None:
            print(f"skip   {video_id}: already in {existing.name}")
            continue

        try:
            if auth:
                date, title, lines = fetch_with_ytdlp(video_id, args.language, auth)
            else:
                date, title, lines = fetch_with_api(api, video_id, args.language)
        except Blocked:
            print(f"YouTube blocks the requests (at {video_id}). Run the script again later.", file=sys.stderr)
            return 1
        # yt-dlp and youtube-transcript-api raise many error types: one failure must not stop the others.
        except Exception as error:
            print(f"error  {video_id}: {type(error).__name__}: {error}".splitlines()[0], file=sys.stderr)
            failures.append(video_id)
            time.sleep(args.delay)
            continue

        path = free_path(args.output, date)
        path.write_text("\n".join([title, video_url, "", *lines]) + "\n", encoding="utf-8")
        print(f"saved  {video_id}: {path.name} ({title})")
        time.sleep(args.delay)

    if failures:
        print(f"{len(failures)} video(s) failed: {', '.join(failures)}", file=sys.stderr)
        return 1
    return 0


if __name__ == "__main__":
    sys.exit(main())
