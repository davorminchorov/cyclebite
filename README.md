# CycleBite

A multi-tenant SaaS platform for cycle menu management with integrated CRM capabilities. CycleBite serves multiple food service verticals (institutional, meal prep, corporate catering) with a menu-centric design.

## Tech Stack

| Component | Technology |
|-----------|------------|
| Backend | Laravel 12 with Octane (FrankenPHP) |
| Database | MySQL 8.4 |
| Cache/Queue | Redis 8.4 + Laravel Horizon |
| Search | Meilisearch |
| Real-time | Laravel Reverb (WebSockets) |
| Frontend | Next.js (separate repository) |
| Reverse Proxy | Traefik v3 |
| Dev Environment | Spin (Docker) |

## Requirements

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (or Docker Engine + Docker Compose)
- [Spin](https://serversideup.net/open-source/spin/) - Docker development CLI

### Installing Spin

```bash
# macOS (Homebrew)
brew install serversideup/tap/spin

# Linux / WSL
bash -c "$(curl -fsSL https://raw.githubusercontent.com/serversideup/spin/main/tools/install.sh)"
```

## Local development

Development uses one shared Traefik proxy for all Spin projects on the machine instead of a
per-project Traefik. Set it up once:

1. `git clone https://github.com/davorminchorov/spin-template-laravel-stack /tmp/spin-template`
   and copy `proxy/docker-compose.yml` and `proxy/traefik.yml` to `~/.spin-proxy/`.
2. Certificates (needs `mkcert`, run `mkcert -install` once):
   ```
   mkcert -cert-file ~/.spin-proxy/certs/default.pem -key-file ~/.spin-proxy/certs/default-key.pem "*.test" localhost 127.0.0.1 ::1
   mkcert -cert-file ~/.spin-proxy/certs/cyclebite.pem -key-file ~/.spin-proxy/certs/cyclebite-key.pem cyclebite.test "*.cyclebite.test"
   ```
   Then create `~/.spin-proxy/dynamic/default.yml` and `~/.spin-proxy/dynamic/cyclebite.yml`
   (see the template README for the two files).
3. Resolve `*.test` to 127.0.0.1 (dnsmasq + `/etc/resolver/test`, or add the hostnames below to `/etc/hosts`).
4. `docker compose -f ~/.spin-proxy/docker-compose.yml up -d`

Then `spin up` as usual.

| Service | URL |
|---------|-----|
| App | https://cyclebite.test |
| Vite | https://vite.cyclebite.test |
| Mailpit | https://mailpit.cyclebite.test |
| Reverb | https://reverb.cyclebite.test |
| Meilisearch | https://meilisearch.cyclebite.test |
| Database | localhost:46226 (override with `DB_FORWARD_PORT`) |
| Traefik dashboard | http://localhost:8080 |

## Getting Started

### 1. Clone the repository

```bash
git clone git@github.com:davorminchorov/cyclebite.git
cd cyclebite
```

### 2. Configure environment

```bash
cp .env.example .env
```

Update the `.env` file with appropriate values:

```env
APP_NAME=CycleBite
APP_URL=https://cyclebite.test

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=cyclebite
DB_USERNAME=cyclebite
DB_PASSWORD=cyclebite
```

### 3. Local domain resolution

Hostnames end in `.test` and resolve to `127.0.0.1` automatically once the shared development
proxy is installed (dnsmasq). See "Local development" below for one-time setup.

### 4. Trust the local SSL certificate

The project includes self-signed certificates for local HTTPS. To avoid browser warnings:

**macOS:**
```bash
sudo security add-trusted-cert -d -r trustRoot -k /Library/Keychains/System.keychain .infrastructure/conf/traefik/dev/certificates/local-ca.pem
```

**Linux (Ubuntu/Debian):**
```bash
sudo cp .infrastructure/conf/traefik/dev/certificates/local-ca.pem /usr/local/share/ca-certificates/local-ca.crt
sudo update-ca-certificates
```

### 5. Start the development environment

```bash
spin up
```

This starts all services:
- **php** - Laravel Octane application server
- **node** - Vite dev server for frontend assets
- **mysql** - MySQL 8.4 database
- **redis** - Redis for cache and queues
- **horizon** - Laravel Horizon queue worker
- **reverb** - Laravel Reverb WebSocket server
- **meilisearch** - Search engine
- **mailpit** - Email testing
- **schedule** - Laravel scheduler

Routing to `*.cyclebite.test` is handled by the shared development proxy (see "Local development"
below), which must be running before `spin up`.

### 6. Install dependencies and set up the application

```bash
# Install PHP dependencies
spin exec php composer install

# Generate application key
spin exec php php artisan key:generate

# Run database migrations
spin exec php php artisan migrate

# Install Node dependencies
spin exec node npm install
```

## Development URLs

| Service | URL |
|---------|-----|
| Application | https://cyclebite.test |
| Vite Dev Server | https://vite.cyclebite.test |
| Mailpit (Email) | https://mailpit.cyclebite.test |
| Reverb (WebSocket) | https://reverb.cyclebite.test |
| Meilisearch | https://meilisearch.cyclebite.test |
| Traefik Dashboard | http://localhost:8080 |

## Common Commands

### Spin Commands

```bash
# Start all services
spin up

# Start in detached mode (background)
spin up -d

# Stop all services
spin down

# View logs
spin logs

# View logs for specific service
spin logs php

# Execute command in PHP container
spin exec php <command>

# Execute command in Node container
spin exec node <command>
```

### Artisan Commands

```bash
# Run migrations
spin exec php php artisan migrate

# Run migrations fresh with seeders
spin exec php php artisan migrate:fresh --seed

# Clear all caches
spin exec php php artisan optimize:clear

# Create a new model with migration, factory, and seeder
spin exec php php artisan make:model ModelName -mfs

# Run the queue worker (if not using Horizon)
spin exec php php artisan queue:work
```

### Testing

```bash
# Run all tests
spin exec php php artisan test

# Run specific test file
spin exec php php artisan test tests/Feature/ExampleTest.php

# Run tests with filter
spin exec php php artisan test --filter=testName

# Run tests in parallel
spin exec php php artisan test --parallel
```

### Code Quality

```bash
# Run Laravel Pint (code formatter)
spin exec php vendor/bin/pint

# Run Pint on changed files only
spin exec php vendor/bin/pint --dirty
```

### Database

```bash
# Access MySQL CLI
spin exec mysql mysql -u cyclebite -pcyclebite cyclebite

# Run database seeds
spin exec php php artisan db:seed

# Reset database
spin exec php php artisan migrate:fresh
```

### Horizon (Queue Management)

Horizon is automatically started with `spin up`. Access the dashboard at:
https://cyclebite.test/horizon

```bash
# Restart Horizon after code changes
spin exec php php artisan horizon:terminate
```

### Meilisearch

```bash
# Import/sync search indexes
spin exec php php artisan scout:sync-index-settings
spin exec php php artisan scout:import "App\\Models\\YourModel"
```

## Project Structure

```
cyclebite/
├── app/                    # Application code
│   ├── Console/           # Artisan commands
│   ├── Http/              # Controllers, middleware, requests
│   └── Models/            # Eloquent models
├── bootstrap/             # Framework bootstrap files
├── config/                # Configuration files
├── database/
│   ├── factories/         # Model factories
│   ├── migrations/        # Database migrations
│   └── seeders/           # Database seeders
├── docs/                  # Documentation
│   └── spec.md           # Product specification
├── public/                # Public assets
├── resources/
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript/TypeScript
│   └── views/            # Blade templates
├── routes/                # Route definitions
├── storage/               # Generated files, logs
├── tests/                 # Test files
│   ├── Feature/          # Feature tests
│   └── Unit/             # Unit tests
├── .infrastructure/       # Docker/infrastructure config
│   └── conf/
│       └── traefik/      # Traefik configuration
├── docker-compose.yml     # Base Docker Compose config
├── docker-compose.dev.yml # Development overrides
├── Dockerfile.php         # PHP/Laravel container
└── Dockerfile.node        # Node.js container
```

## Environment Configuration

Key environment variables for development:

| Variable | Description | Default |
|----------|-------------|---------|
| `APP_URL` | Application URL | `https://cyclebite.test` |
| `DB_HOST` | Database host | `mysql` |
| `DB_DATABASE` | Database name | `cyclebite` |
| `DB_USERNAME` | Database user | `cyclebite` |
| `DB_PASSWORD` | Database password | `cyclebite` |
| `REDIS_HOST` | Redis host | `redis` |
| `REDIS_PASSWORD` | Redis password | `redispassword` |
| `MEILISEARCH_HOST` | Meilisearch URL | `http://meilisearch:7700` |
| `MEILISEARCH_KEY` | Meilisearch API key | `developmentkey1234567890` |

## Troubleshooting

### Containers won't start

```bash
# Check for port conflicts
spin down
docker ps -a

# Remove all containers and volumes, start fresh
spin down -v
spin up
```

### Permission issues

Spin automatically handles user/group ID mapping. If you still encounter issues:

```bash
# Fix storage permissions
spin exec php chmod -R 775 storage bootstrap/cache
spin exec php chown -R www-data:www-data storage bootstrap/cache
```

### Database connection refused

Wait for MySQL to be fully healthy before running migrations:

```bash
# Check container health
docker ps

# MySQL should show "healthy" status before proceeding
spin exec php php artisan migrate
```

### SSL certificate not trusted

Re-add the certificate to your system trust store (see step 4 above), then restart your browser.

### Vite assets not loading

Ensure the Node container is running and check logs:

```bash
spin logs node
```

If needed, rebuild:

```bash
spin exec node npm run build
```

## Documentation

- [Product Specification](docs/spec.md) - Detailed product requirements and technical design

## License

Proprietary - All rights reserved.
