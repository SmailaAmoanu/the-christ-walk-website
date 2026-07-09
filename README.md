# The Christ Walk Website

Official website source for **The Christ Walk**, a Christian devotional, Bible answers, prayer, testimony, youth/teens, resources, and encouragement platform.

## Purpose

The Christ Walk exists to help believers walk daily with Christ through:

- Spirit-filled devotionals
- Bible answers and biblical encouragement
- Prayer requests and testimonies
- Youth, teens, and children-focused content
- Christian books and resources
- Community and subscription features

## Project Structure

```text
the-christ-walk-website/
├── index.php
├── pages/
├── actions/
├── admin/
├── includes/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── config/
│   └── db.example.php
├── uploads/
├── schema.sql
├── sitemap.php
├── robots.txt
└── README.md
```

## Tech Stack

- PHP
- MySQL
- HTML
- CSS
- JavaScript

## Local Setup

1. Copy `config/db.example.php` to `config/db.php`.
2. Update `config/db.php` with your local database credentials.
3. Create a MySQL database.
4. Import `schema.sql`.
5. Serve the project using a local PHP server, XAMPP, Laragon, or similar.

Example PHP local server:

```bash
php -S localhost:8000
```

Then open:

```text
http://localhost:8000
```

## Security Notes

The real database credentials are intentionally not included in this repository.

Do not commit:

- `config/db.php`
- raw uploaded files
- server backups
- database dumps containing private data
- admin credentials

## Author

Built and maintained by **Smaila Amoanu**.

## Status

This repository contains the cleaned GitHub-ready website source. Deployment credentials, live database credentials, and production uploads should remain private.
