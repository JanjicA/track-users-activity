# Track Users Activity

A small PHP application for signing in, recording what a signed-in person does, and showing those events to an administrator. It uses PHP and MySQL directly. There is no framework, no Composer, and no ORM.

## What it does

- Register, log in, and log out with a PHP session
- Store passwords with `password_hash()` and check POST forms with a CSRF token
- Two roles: `user` and `admin`
- **Page A** offers Buy a cow. The click is stored, the browser returns to the page, and the button is replaced by “thankYou.” A refresh shows the button again
- **Page B** offers a download. The click is stored and the browser receives `sample.exe`
- **Stats** (`/admin/stats`) lists events for an admin, with filters for user, action, and one calendar day
- **Reports** (`/admin/reports`) shows the last 7 days for an admin: Page A views, Page B views, Buy a cow clicks, and Download clicks, both as a Chart.js line chart and as a table

A guest who opens a real page is sent to `/login`. An address that does not exist returns 404. A signed-in user who opens an admin page without the `admin` role gets 403.

## Technology

PHP 8.1 or newer (enums, `strict_types`), MySQL 8, PDO, Docker Compose, HTML, CSS, and a small amount of JavaScript. Chart.js is loaded from a CDN.

## Requirements

- PHP 8.1+ with the `pdo_mysql` extension
- Docker and Docker Compose, or MySQL 8 already running locally

## Setup

1. Clone the repository and enter the project directory.

2. Create `.env` in the project root. These values match `docker-compose.yml`:

   ```dotenv
   APP_ENV=local
   APP_DEBUG=true
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_NAME=track-user-activity
   DB_USER=user
   DB_PASS=Pass.123
   ```

   `.env` is listed in `.gitignore`. Do not commit it.

3. Start MySQL:

   ```bash
   docker compose up -d
   ```

4. Create the tables, then load the two demo accounts. The host `127.0.0.1` is required so MySQL authenticates `user` over TCP:

   ```bash
   docker compose exec -T mysql mysql -uuser -p'Pass.123' -h 127.0.0.1 track-user-activity < database/schema.sql
   docker compose exec -T mysql mysql -uuser -p'Pass.123' -h 127.0.0.1 track-user-activity < database/seed.sql
   ```

5. Keep a file at `storage/downloads/sample.exe`. It is sent as a download and is never executed by PHP. The repository ships an empty placeholder; replace it if you want a real file.

6. Start the built-in server with `public/index.php` as the router, so every address goes through that file and real files under `public/` are still served:

   ```bash
   php -S 127.0.0.1:8080 -t public public/index.php
   ```

   Open http://127.0.0.1:8080

## Demo accounts

`database/seed.sql` inserts both accounts. A person who registers through the form gets the role `user`.

| Email | Password | Role |
| --- | --- | --- |
| user@user.com | user123 | user |
| admin@admin.com | admin123 | admin |

Log in as the admin, then open `/admin/stats` or `/admin/reports`.

## Routes

| Method | Route | What it does | Who can open it |
| --- | --- | --- | --- |
| GET | `/` | Home | Signed in |
| GET, POST | `/login` | Login form and sign-in | Public |
| GET, POST | `/register` | Registration form and new account | Public |
| GET | `/logout` | Ends the session | Signed in |
| GET | `/page-a` | Buy a cow | Signed in |
| GET | `/page-b` | Download | Signed in |
| GET | `/buy-cow` | Stores the click and returns to Home | Signed in |
| GET | `/download` | Stores the click and sends `sample.exe` | Signed in |
| GET | `/admin/stats` | Event list and filters | Admin |
| GET | `/admin/reports` | Last 7 days, chart and table | Admin |

## Layout of the code

```text
.
├── database/
│   ├── schema.sql
│   └── seed.sql
├── public/
│   ├── assets/
│   │   ├── css/style.css
│   │   └── js/reports.js
│   └── index.php
├── src/
│   ├── Controller/
│   ├── Enum/ActionType.php
│   ├── Repository/
│   ├── Service/AuthService.php
│   ├── bootstrap.php
│   ├── Csrf.php
│   ├── Database.php
│   └── Env.php
├── storage/downloads/sample.exe
├── views/
│   ├── admin/
│   ├── auth/
│   ├── errors/
│   ├── layouts/app.php
│   └── pages/
└── docker-compose.yml
```

`public/index.php` reads the request and calls a controller. Controllers decide who is allowed in. `AuthService` handles registration, login, logout, and the current user. Repositories talk to MySQL through PDO. `bootstrap.php` starts the session, loads `.env`, and connects to the database. Page views are fragments; `views/layouts/app.php` is the full document.

## What gets stored

Rows go into `activities`: `user_id`, `action`, an optional `target`, and `created_at`.

| Action | Target | Recorded when |
| --- | --- | --- |
| `registration` | empty | Registration succeeds |
| `login` | empty | Login succeeds |
| `logout` | empty | The user logs out |
| `view-page` | `page-a` | Page A is opened |
| `view-page` | `page-b` | Page B is opened |
| `button-click` | `buy-cow` | Buy a cow is clicked |
| `button-click` | `download` | Download is requested |

The stats date filter is one calendar day: from that midnight up to, but not including, the next midnight. Reports always cover today and the six days before it. A day with no events is still shown, with zeros.

The stats table prints `/` when `target` is empty.

## Notes

- Queries use prepared statements. The session id is regenerated after login.
- CSRF is checked on POST (login and register). The download, the cow click, logout, and the admin pages are GET requests.
- Output that comes from the database or the query string is escaped in the views.
- Hiding a link in the navigation is not the access check. The check runs again on the request.
- `sample.exe` lives outside `public/`.
- The chart needs a network connection because Chart.js is loaded from a CDN.
- This is a local demonstration. A public deployment would also need HTTPS, a non-debug error mode, and locked-down file permissions.
