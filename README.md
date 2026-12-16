# Video editor portfolio

A responsive portfolio built with PHP, Vue 3, and Tailwind CSS, with English, French, and Arabic (RTL) content.

## Run with Docker

```sh
docker compose up --build
```

Open [http://localhost:8080](http://localhost:8080). Stop the container with `Ctrl+C`, or run `docker compose down` in another terminal.

## Add project videos

In `app.js`, replace the five empty values in `videoLinks` with public YouTube, Facebook, or direct `.mp4`, `.webm`, or `.ogg` URLs. The player displays the selected item from the latest-films list. Update the translated project titles and categories in the `copy` object as needed.

Tailwind CSS is compiled during the Docker image build. The local Zain variable font is loaded from `public/`; font sizes can be customized in the `@theme` section of `src/input.css`. Hero and profile photos are configured in `index.php`.

Replace the example email and social profile URLs in `index.php` with Abdellah's contact details when available.
# alajwed-portfolio
