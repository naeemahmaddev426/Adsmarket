# AdsMarket

AdsMarket is a classified ads platform built with Laravel, PHP and MySQL.

## Features

- User Authentication
- Ad Posting System
- Categories & Subcategories
- Search & Filtering
- Admin Dashboard
- Image Uploads

## Tech Stack

- Laravel
- PHP
- MySQL
- JavaScript
- Bootstrap

## Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Docker Setup

Start the application, MySQL, and phpMyAdmin containers:

```bash
docker compose up -d --build
```

- Application: http://localhost:8080
- phpMyAdmin: http://localhost:8081
- MySQL from the host: `127.0.0.1:3307`

Docker uses the database name, username, and password from `.env`. The
application connects to MySQL at `adsmarket_db:3306` inside the Docker network.
Sign in to phpMyAdmin with the same database credentials. To load the included
database dump on a fresh setup, select the configured database, open **Import**,
choose [`adsmarket.sql`](./adsmarket.sql), and start the import. The database is
stored in a Docker volume and is retained when the containers are stopped.

## Author

Naeem Ahmad

### Connect With Me

- GitHub: https://github.com/naeemahmaddev426
- LinkedIn: https://www.linkedin.com/in/naeem-ahmad-2ba783413/

## Status

Project completed and maintained by Naeem Ahmad.
