FROM node:22-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci
COPY src ./src
COPY index.php ./
RUN mkdir -p public && npm run build:css

FROM php:8.3-apache

WORKDIR /var/www/html

COPY index.php app.js ./
COPY --from=assets /app/public/build.css ./build.css
COPY public/alfont_com_Zain-PC-VF.ttf ./alfont_com_Zain-PC-VF.ttf

EXPOSE 80
