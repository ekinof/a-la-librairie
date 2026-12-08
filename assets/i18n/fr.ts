// The French texts of the interface. The git vocabulary is translated (tag: étiquette, merge: fusion),
// except commit, which French developers use as is. The shell commands and the git names (main, HEAD,
// ep-s01e04) stay in English.
// The keys of this object are the schema of the messages: see assets/i18n/index.ts.
export default {
    site: {
        name: 'À LA {accent}',
        accent: 'LIBRAIRIE',
        tagline: "Les livres et citations d'À La French, épisode par épisode.",
        credits: "Projet fait par {author}. Ce n'est pas un projet officiel : À La French n'en est pas responsable.",
    },
    nav: {
        label: 'Navigation principale',
        episodes: 'Épisodes',
        books: 'Livres',
        channel: 'YouTube ↗',
        channelLabel: "La chaîne YouTube d'À la French (nouvel onglet)",
    },
    search: {
        label: 'Rechercher un épisode par son titre',
        placeholder: "titre d'épisode…",
        hint: 'encore quelques lettres… ({min} minimum)',
        empty: 'aucun épisode pour « {text} »',
        results: 'Épisodes trouvés',
        books: 'aucun livre | {n} livre | {n} livres',
        count: '{n} épisode | {n} épisode | {n} épisodes',
        countPartial: '{shown} épisodes sur {total}',
        more: '+ {n} épisode | + {n} épisode | + {n} épisodes',
        loadingMore: 'chargement…',
        keys: '↑↓ naviguer · échap fermer',
    },
    list: {
        failed: 'Le chargement a échoué : {error}',
        loading: 'chargement de la page suivante…',
        scroll: 'faites défiler pour charger la suite',
    },
    timeline: {
        title: 'Le journal des épisodes',
        lead:
            "La ligne verte, c'est l'émission. Chaque épisode est une étiquette. S'il parle de livres, une branche est ouverte, "
            + "chaque livre y devient un commit, puis la branche est fusionnée et l'étiquette posée sur le commit de fusion. "
            + "Sans livre, l'étiquette est posée sur main telle quelle, sans nouveau commit.",
        legend: {
            main: "main · l'émission",
            branch: "branche d'épisode",
            tagOnly: 'étiquette seule · sans livre',
        },
        count: '{episodes}/{total} épisodes · {books} livres',
        loadMore: 'Charger les épisodes précédents',
        empty: 'Aucun épisode.',
        firstEpisode: '■ commit initial · premier épisode',
        merged: "Fusion de la branche '{branch}' · {date}",
        tagOnly: 'étiquette seule sur main · aucun livre · {date}',
    },
    episode: {
        back: '< retour aux épisodes',
        loading: "chargement de l'épisode…",
        notFoundTitle: 'Épisode introuvable',
        notFoundLead: "erreur : le chemin '{slug}' ne correspond à aucun fichier connu de git.",
        player: "Vidéo de l'épisode {tag} sur YouTube",
        info: {
            label: "Informations sur l'épisode",
            title: 'Infos',
            episode: 'Épisode',
            date: 'Diffusé le',
            books: 'Livres',
            noBook: 'aucun',
            youtube: '> ouvrir sur YouTube ↗',
        },
        speakers: 'Intervenants',
        books: "Les livres de l'épisode",
        emptyTitle: 'Aucun livre cité dans cet épisode.',
        emptyLead: "L'étagère reste vide cette fois-ci. Les livres des autres épisodes sont tous sur la page Livres.",
        emptyLink: '> parcourir tous les livres',
    },
    books: {
        title: 'Les livres',
        lead: "Tous les livres évoqués dans l'émission, du plus récent au plus ancien. Sous chaque livre, les épisodes qui en parlent.",
        count: 'aucun livre | {n} livre · du plus récent au plus ancien | {n} livres · du plus récent au plus ancien',
        citedIn: 'Cité dans',
        loadMore: 'Charger plus de livres',
        empty: 'Aucun livre.',
    },
    notFound: {
        title: 'Page introuvable',
        lead: 'erreur : le chemin ne correspond à aucun fichier connu de git.',
        back: '> retour au journal des épisodes',
    },
};
