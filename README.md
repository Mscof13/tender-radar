# TenderRadar

A small web portal for browsing public tenders and the companies that win them, built with plain PHP and MySQL.

All tenders, contracts and companies are generated sample data. They do not describe real tenders or contracts.

![Tender list](screenshots/tenders.png)

## Features

- Search by tender title, buyer or city
- Filter by active or expired tenders
- Pagination that keeps the current search and filter
- Tender page with the winning company and contract value
- Company page with number of wins, total value and most frequent buyers

## Built with

PHP (PDO), MySQL / MariaDB, Apache, HTML and CSS. No framework.

## Database

```mermaid
erDiagram
    buyers ||--o{ tenders : publishes
    tenders ||--o| contracts : "results in"
    companies ||--o{ contracts : wins

    buyers {
        int id PK
        varchar name
        varchar city
    }
    tenders {
        int id PK
        varchar title
        int buyer_id FK
        decimal value
        date deadline
    }
    companies {
        int id PK
        varchar name
        varchar city
    }
    contracts {
        int id PK
        int tender_id FK
        int company_id FK
        decimal value
    }
```

`contracts.tender_id` is unique, so each tender can have only one winner.

## How a request works

```mermaid
flowchart LR
    Browser -->|request| Apache
    Apache --> PHP
    PHP -->|prepared statement| MySQL
    MySQL -->|rows| PHP
    PHP -->|HTML| Browser
```

## Run it locally (Windows, XAMPP)

1. Install [XAMPP](https://www.apachefriends.org) and start Apache and MySQL.
2. Clone the project into `C:\xampp\htdocs`:

   ```powershell
   cd C:\xampp\htdocs
   git clone https://github.com/Mscof13/tender-radar.git
   ```

3. In phpMyAdmin (`http://localhost/phpmyadmin`), create a database named `tender_radar` and import `schema.sql`.
4. Generate 10,000 sample tenders:

   ```powershell
   cd C:\xampp\htdocs\tender-radar
   C:\xampp\php\php.exe seed.php
   ```

5. Open `http://localhost/tender-radar/`.

The connection settings are in `db.php`. They use XAMPP's defaults and are meant for local use only.

## Technical notes

- **SQL injection:** user input reaches the database only through prepared statements. The page number is converted to an integer before it is used in `LIMIT` / `OFFSET`.
- **XSS:** text is escaped with `htmlspecialchars` before it is displayed.
- **Pagination:** the count and the list share the same search and filter conditions, so the totals always match the results.

## Use of AI

I built this project while learning PHP, with an AI assistant as a tutor. It explained concepts, provided parts of the code and helped me debug.

## Next steps

- Measure search speed on 100,000 tenders and add indexes
- Filter by city and industry
