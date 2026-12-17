# Deploying to InfinityFree

The app's public entry point and browser assets are kept in `public/`. When the project is uploaded to `htdocs`, the root `.htaccess` internally routes site requests into that directory and denies web access to application source, configuration, and database files.

## 1. Prepare the project

1. Build the CSS locally:

   ```sh
   npm run build
   ```

2. In the InfinityFree control panel, create a MySQL database and user. Record the exact database host, database name, username, and password shown there. The database host may not be `localhost`.

3. Copy `config/hosting.example.php` to `config/hosting.php`. Fill in:
   - `admin_username` and a long, unique `admin_password`
   - `db_host`, `db_name`, `db_user`, and `db_password` from the hosting panel
   - Leave `db_driver` as `mysql`; set `db_port` to the port given by the host (usually `3306`)

   `config/hosting.php` contains credentials. It is ignored by Git and blocked by `.htaccess`; do not commit or share it.

## 2. Upload to `htdocs`

Upload the project contents into `htdocs` while preserving the directory layout. In particular, upload:

- The root `.htaccess`
- `app/`, `bootstrap.php`, `config/`, `database/`, and `routes/`
- The complete `public/` directory, including its `.htaccess`, `index.php`, `app.js`, `build.css`, and font

Do not upload `.env`, `.git/`, `node_modules/`, or the local `data/` directory. Do not upload the repository as an extra nested folder; `public/` and the root `.htaccess` must be directly under `htdocs`.

The root `.htaccess` denies direct requests to private source/config/database paths and maps public requests into `public/`. `public/.htaccess` then routes application URLs such as `/admin` through the public front controller. Keep both `.htaccess` files in place.

## 3. Verify

1. Open the hosted domain. The first request creates the MySQL tables and five editable placeholder projects from `database/schema.mysql.sql`.
2. Open `/admin` and sign in with the credentials set in `config/hosting.php`.
3. Confirm that these private paths return `403` or `404`, not file contents:
   - `/config/hosting.php`
   - `/database/schema.mysql.sql`
   - `/bootstrap.php`
   - `/.env`

The admin can manage all projects and paginate through the list. Only the five latest published projects are displayed publicly. If PHP reports a missing PDO MySQL driver or the database cannot connect, check InfinityFree's selected PHP version/extensions and verify the database host and credentials in the control panel.

## Notes

- The app requires PHP 8.1 or later and PDO MySQL on the shared host.
- Keep PHP files and folders at their normal hosting permissions (commonly `644` for files and `755` for folders); do not make the entire account world-writable.
- Docker continues to use SQLite locally. The InfinityFree MySQL settings only take effect when `config/hosting.php` exists or corresponding environment variables are configured.
- The site uses external Vue, image, YouTube, and Facebook resources; the browser needs network access to those services.
