# À la librairie

The books cited in the podcast « À la French », episode by episode.

The app is a Symfony API with a Vue front end built by Vite. It runs in Docker:
FrankenPHP serves PHP, and PostgreSQL stores the data. The Docker setup comes
from [Symfony Docker](https://github.com/dunglas/symfony-docker).

## Development

### Requirements

- Docker Compose v2.10 or later
- Git
- `make` (optional: each `make` target is a `docker compose` command, see the `Makefile`)

You don't need PHP, Composer or Node.js on your machine: they run in the containers.

### Install

1. Clone the repository:

   ```console
   git clone <repository-url> a-la-librairie
   cd a-la-librairie
   ```

2. Build the images:

   ```console
   docker compose build --pull
   ```

3. Start the containers:

   ```console
   make up
   ```

   This command starts 3 services:

   - `php`: FrankenPHP, with Xdebug installed but off. The first start runs
     `composer install`.
     Each start runs the Doctrine migrations.
   - `database`: PostgreSQL 19.
   - `node`: the Vite dev server. It runs `corepack yarn install`, then serves the front
     end with hot reload.

4. Load data. Choose one of the 2 options:

   - the full data of the podcast, from `src/Infrastructure/Import/Data/`. Run the
     command again after each change of the data: it creates the missing rows and
     updates the others, found by their id. Add `--dry-run` to see the changes
     without writing them:

     ```console
     make sf c='app:data:import'
     ```

   - the demo fixtures (the first 5 episodes), from `tests/Foundry/Story/DemoStory.php`:

     ```console
     make sf c='foundry:load-fixtures demo'
     ```

5. Open https://localhost and accept the self-signed TLS certificate.

Stop the containers with `make down`.

### Daily work

| Task | Command |
| --- | --- |
| Run a console command | `make sf c='debug:router'` |
| Import the podcast data after a change in `src/Infrastructure/Import/Data/` | `make sf c='app:data:import'` |
| See what the import would change | `make sf c='app:data:import --dry-run'` |
| Create the test databases (once, and after a new migration) | `make test.db` |
| Run the tests in parallel | `make test` |
| Run some tests | `make test c='--filter=Book'` |
| Generate the code coverage report in `var/coverage/` | `make test.coverage` |
| Run the front-end tests (Vitest, in `tests/js/`) | `make test.js` |
| Run all the code checks | `make style.check` |
| Fix the code style | `make style.fix` |
| Add a PHP package | `make composer c='require vendor/package'` |
| Add a JS package | `docker compose exec node corepack yarn add package` |
| Check the TypeScript types | `make style.js` |
| Read the logs | `docker compose logs -f php` and `var/log/dev.log` |

ParaTest runs the tests in 4 processes. Each process uses its own database,
`app_test1` to `app_test4`, and `bin/phpunit` uses `app_test`. Change the
number of processes with `PROCESSES`, for example `make test.db test PROCESSES=8`.

### Xdebug

Xdebug slows down every request, so it is off by default. Turn it on only when
you need it:

- `make xdebug.on` restarts the `php` container with step debugging and the
  development helpers (`XDEBUG_MODE=develop,debug`). `make xdebug.off` turns
  Xdebug off again.
- For one command, pass the mode to `docker compose exec`, for example
  `docker compose exec -e XDEBUG_MODE=debug php bin/console app:command`.
- `make test.coverage` turns on the `coverage` mode for the tests only.

The Dev Container keeps the `develop,debug` mode, for the debugger of VS Code.
See [Debugging with Xdebug](docs/xdebug.md) to configure the IDE.

### Continuous integration

`.github/workflows/ci.yaml` runs on each pull request and on each push to `main`.
A branch without pull request doesn't run it: open a pull request, or start
the workflow by hand from the Actions tab. The name of a
back-end job starts with `Symfony:` and its id with `symfony-`. A front-end job
uses `Vue:` and `vue-`.

- **Symfony: Build** builds the dev image and installs `vendor/` once. The other Symfony
  jobs load them, with `.github/actions/start-app`.
- **Symfony: Doctrine schema** migrates a test database, then runs `doctrine:schema:validate`.
- **Symfony: Static analysis** runs `composer validate`, the Symfony linters
  (container and YAML), PHPStan, PHP_CodeSniffer, PHP Mess Detector, Rector
  and PHPArkitect.
- **Symfony: Tests** runs `make test.db`, then `make test`.
- **Vue: Static analysis** checks the TypeScript types and builds the front end.
- **Vue: Tests** runs Vitest.

The Vue jobs run on the runner with Node.js 24, without Docker. Run the same
commands locally before you push.

## Production

Production runs the `frankenphp_prod` image. The image contains everything the
app needs: no volume holds the code, the vendors or the cache. Each deployment
builds a new image and replaces the container.

### What the image build does

The `Dockerfile` runs these steps, so you don't run them by hand:

1. `composer install --no-dev` from `composer.lock`.
2. `corepack yarn install --immutable` from `yarn.lock`, then `corepack yarn build`, which
   type-checks the Vue code and generates the front end in `public/build/`.
3. `composer dump-autoload --classmap-authoritative`.
4. `composer dump-env prod`, which compiles the `.env` files into `.env.local.php`.
5. `cache:clear` in the `prod` environment, which also warms up the cache.

The build reads only committed files and lock files. A file that is not
committed on the server is not in the image, except the files that
`.dockerignore` keeps out on purpose (`.env.local`, `var/`, `vendor/`,
`node_modules/`...).

### Requirements

- Docker Compose v2.24.4 or later.
- A DNS `A` record for the site domain pointing to the server.
- The shared `caddy-proxy` project must be running on the `web` Docker network.
  The proxy owns ports 80 and 443 and handles TLS. The application does not
  publish host ports.

### Configure the secrets

Docker Compose reads the project `.env` file to replace the variables of
`compose.yaml`. That file is the committed Symfony file, so don't put the
secrets in it. Write them in a file outside the repository, for example
`/etc/a-la-librairie/prod.env`, readable by root only:

```dotenv
COMPOSE_PROJECT_NAME=a-la-librairie
SERVER_NAME=your-domain.example.com
APP_SECRET=<random value>
POSTGRES_PASSWORD=<random value>
CADDY_MERCURE_JWT_SECRET=<random value>
```

Generate each random value with `openssl rand -hex 32`. Keep a copy of the file
in a safe place: the database is unreadable without `POSTGRES_PASSWORD`.

The production Compose file keeps the current Docker volumes
(`app_database_data`, `app_caddy_data` and `app_caddy_config`) when the project
name changes from `app` to `a-la-librairie`.
Before the migration, verify these names with `docker volume ls` and make a
database backup. The old project must be stopped before the new project starts.

To shorten the commands below, define an alias:

```console
alias dc='docker compose -f compose.yaml -f compose.prod.yaml --env-file /etc/a-la-librairie/prod.env'
```

### First deployment

1. Clone the repository on the server, on the `main` branch:

   ```console
   git clone <repository-url> a-la-librairie
   cd a-la-librairie
   ```

2. Make sure the shared proxy is running and the `web` network exists. Build
   the image and start the containers:

   ```console
   dc build --pull
   dc up --detach --wait
   ```

   The container runs the Doctrine migrations when it starts.

3. Import the data:

   ```console
   dc exec php bin/console app:data:import
   ```

4. Add this route to the proxy Caddyfile, then open
   `https://your-domain.example.com`:

   ```caddyfile
   your-domain.example.com {
       reverse_proxy a-la-librairie-web:80
   }
   ```

### Update

1. Get the new code:

   ```console
   git pull --ff-only
   ```

   Never edit files, and never run `composer update` or `corepack yarn install`, on the
   server. A change goes through a commit.

2. Build the new image. This step installs the vendors from `composer.lock`,
   builds the front end again and warms up a new cache:

   ```console
   dc build --pull
   ```

3. Replace the container:

   ```console
   dc up --detach --wait
   ```

   The new container runs the Doctrine migrations, then starts with the cache
   of the new image. The cache of the old version isn't kept, so there is
   nothing to clear. FrankenPHP restarts its workers, so OPcache holds the new
   code.

4. Import the data. The command changes only what differs from
   `src/Infrastructure/Import/Data/`, so it can run after each deployment.
   A database loaded with the old `scripts/import.sql` has random ids: the
   migration `Version20261212120000` gives these rows the ids of the data when
   the container starts, so run the command only after that start. The command
   does not change a deleted row, and it lists the deleted rows that are in the
   data:

   ```console
   dc exec php bin/console app:data:import
   ```

5. Check the app:

   ```console
   dc ps
   dc logs --tail=100 php
   ```

If the deployment fails, go back to the previous commit with `git checkout
<commit>`, then run steps 2 and 3 again. A migration that already ran is not
undone: run `doctrine:migrations:migrate prev` first if the old code needs the
old schema.

If the image looks stale after a build, build it again without the Docker cache:
`dc build --pull --no-cache`.

### Rename the existing Compose project

The current production containers use the Compose project name `app`. Before
pulling the commit that changes the Compose configuration, back up the
database, verify the existing volume names with `docker volume ls`, and stop
the old project using its current Compose files:

```console
dc -p app down
```

Do not add `-v`. The new production Compose file maps the project to the
existing `app_*` volumes. Then pull the commit, start the shared proxy, and
build and start the application under the `a-la-librairie` project name. This
cutover causes a short interruption.

### Update the front end only

When a deployment changes only `assets/`, `package.json` or `yarn.lock`,
there is no migration to run and no PHP cache to clear.

With Docker, the front end is in the image, so the image is built again:

```console
git pull --ff-only
dc build
dc up --detach --wait
```

Docker reuses the layer of the Composer dependencies. The build runs
`corepack yarn install --immutable` again only when `package.json` or `yarn.lock`
changed, then `corepack yarn build` and the last steps of the `Dockerfile`.

Without Docker:

```console
git pull --ff-only
corepack yarn install --immutable
corepack yarn build
```

### Without Docker

If you deploy on a server that runs PHP 8.5 and Node.js 24 directly, run the
same steps by hand, in this order:

```console
git pull --ff-only
composer install --no-dev --classmap-authoritative --no-interaction
corepack yarn install --immutable
corepack yarn build
composer dump-env prod
APP_ENV=prod bin/console cache:clear
APP_ENV=prod bin/console doctrine:migrations:migrate --no-interaction --all-or-nothing
APP_ENV=prod bin/console app:data:import
```

Then restart PHP-FPM or FrankenPHP, so that OPcache drops the old code.

## More documentation

The `docs/` folder holds the documentation of Symfony Docker:

- [Options](docs/options.md)
- [Deploying in production](docs/production.md)
- [Debugging with Xdebug](docs/xdebug.md)
- [TLS certificates](docs/tls.md)
- [Troubleshooting](docs/troubleshooting.md)
- [Using AI coding agents](docs/agents.md)

## License

MIT. See `LICENSE`.
