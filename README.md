# Video editor portfolio

A responsive portfolio built with PHP, Vue 3, and Tailwind CSS, with English, French, and Arabic (RTL) content.

## Run with Docker

Configure the admin login before starting the container:

```powershell
Copy-Item .env.example .env
```

Edit `.env` and replace `ADMIN_PASSWORD` with a long, unique password. Then run:

```sh
docker compose up --build
```

Open [http://localhost:8080](http://localhost:8080). The default port is bound to this computer only. For public hosting, put the app behind an HTTPS reverse proxy. Stop the container with `Ctrl+C`, or run `docker compose down` in another terminal.

## Admin dashboard

Open [http://localhost:8080/admin](http://localhost:8080/admin) and sign in with the credentials from `.env`. The Arabic, right-to-left dashboard can add, edit, publish, and delete projects, with five projects per page. Titles and categories are stored in English, French, and Arabic; the public portfolio displays the latest five published projects. Video URLs can be public YouTube, Facebook, or direct HTTPS `.mp4`, `.webm`, or `.ogg` links.

The database is initialized automatically from `database/schema.sql` for SQLite or `database/schema.mysql.sql` for MySQL. Docker stores SQLite in the `portfolio_data` volume; InfinityFree uses the MySQL configuration described in [DEPLOY_INFINITYFREE.md](./DEPLOY_INFINITYFREE.md).

## Application structure

`public/index.php` is the single front controller. Route definitions live in `routes/web.php`; controllers in `app/Controllers`, the video model in `app/Models`, and PHP templates in `app/Views`. Add application URLs through the router rather than creating separate PHP entry points.

Tailwind CSS is compiled during the Docker image build. The local Zain variable font is loaded from `public/`; font sizes can be customized in the `@theme` section of `src/input.css`. Hero and profile photos are configured in `app/Views/portfolio.php`.

Replace the example email and social profile URLs in `app/Views/portfolio.php` with Abdellah's contact details when available.

## InfinityFree deployment

See [DEPLOY_INFINITYFREE.md](./DEPLOY_INFINITYFREE.md) for shared-hosting setup, MySQL configuration, upload paths, and `.htaccess` access restrictions.
# alajwed-portfolio
