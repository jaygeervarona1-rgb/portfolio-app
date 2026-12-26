# Personal Portfolio with Admin Dashboard

IT 110 Web Systems and Technologies final project by Jaygeer S. Varona.

A public portfolio with a private Manage Projects page where the owner can add, edit, and delete projects.

**Built with:** Laravel Vue Starter Kit, Inertia, Vue, FormKit, Laravel Form Requests, SQLite

## Requirements

- PHP 8.3 or higher
- Composer
- Node.js (developed on version 24)

## Setup

```bash
git clone https://github.com/jaygeervarona1-rgb/portfolio-app.git
cd portfolio-app
composer install
npm install
cp .env.example .env
php artisan key:generate
```

## Database (SQLite)

`.env.example` already uses SQLite. Create the tables with:

```bash
php artisan migrate
```

If it asks to create the SQLite database file, answer **yes**.

## Run

```bash
npm run build
composer run dev
```

Open http://localhost:8000

## Demo owner account

1. In `.env`, set `OWNER_EMAIL=owner@example.com`
2. Run `php artisan config:clear`
3. Open http://localhost:8000/register and register using `owner@example.com` and any password of at least 8 characters.
4. Click **Manage Projects** in the sidebar.

Only the account that matches `OWNER_EMAIL` can manage projects.

A new database has no projects. Add them in Manage Projects. Sample images are in `public/Image`, for example `Image/GWM.jpg`.

## Screenshots

### Public portfolio

![Public portfolio](screenshots/portfolio.png)

### Dashboard

![Manage Projects](screenshots/dashboard.png)

## Browser checks

| Check | Result |
| --- | --- |
| Add a project, and it appears on the public portfolio | Passed |
| Edit a project, and the change is saved | Passed |
| Delete a project, and it is removed from the public portfolio | Not yet checked |
| Submit without a title, and a validation message shows | Passed |
| Signed-out visitor is sent to the login page | Passed |
| Signed-in non-owner gets 403 | Passed |
| Layout works at phone and desktop widths | Not yet checked |
