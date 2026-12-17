FROM node:22-alpine AS assets

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci
COPY src ./src
COPY app ./app
COPY public/index.php ./public/index.php
RUN mkdir -p public && npm run build:css

FROM php:8.3-apache

WORKDIR /var/www/html

RUN mkdir -p /var/lib/portfolio && chown www-data:www-data /var/lib/portfolio
RUN a2enmod rewrite

COPY docker/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY app ./app
COPY bootstrap.php ./bootstrap.php
COPY database ./database
COPY routes ./routes
COPY public ./public
COPY --from=assets /app/public/build.css ./public/build.css

EXPOSE 80
