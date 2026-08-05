# Coreenact Support Portal

A multi-tenant Microsoft Dynamics 365 Business Central Support Ticket & AMC Management Portal built with PHP 8, MySQL, Bootstrap 5, vanilla JavaScript, and an MVC structure.

## Features

- Session-based authentication with role based access control
- Multi-tenant customer isolation
- Customer, contract, AMC ledger, ticket, assignment, worklog, SLA, knowledge base, notification, service report, and audit modules
- Automatic AMC hour deduction on ticket closure
- Bootstrap responsive dashboards with light/dark mode
- AJAX forms and REST-style API endpoints
- CSV report exports and printable service report output

## Quick Start

1. Create a MySQL database.
2. Import `database/schema.sql` and `database/seed.sql`.
3. Copy `.env.example` to `.env` and update database credentials.
4. Point Apache/Nginx document root to this folder and enable URL rewriting for `.htaccess`.
5. Login with `admin@coreenact.com` / `Password@123` and change the password immediately.

## Tests

Run:

```bash
php tests/run.php
```
