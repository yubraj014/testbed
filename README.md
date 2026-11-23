# Laravel Learning Project (Docker)

Laravel + Nginx + PHP-FPM + MySQL + Redis + phpMyAdmin, all in Docker.

## Setup
    cp .env.example .env          # then set real passwords
    docker compose up -d --build
    docker compose exec app composer install
    cp src/.env.example src/.env  # set DB_* to match .env
    docker compose exec app php artisan key:generate
    docker compose exec app php artisan migrate

## URLs
- App: http://localhost:8000
