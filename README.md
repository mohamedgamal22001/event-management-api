# Event Management API

[![tests](https://github.com/mohamedgamal22001/event-management-api/actions/workflows/tests.yml/badge.svg?branch=demo-deploy)](https://github.com/mohamedgamal22001/event-management-api/actions/workflows/tests.yml)

A Laravel 12 REST API for creating and managing events. It uses Laravel Sanctum for token-based authentication and returns event data through API resources.

Live demo: [Try the API](https://event-management-api-wkg7.onrender.com). This free instance sleeps after 15 minutes of inactivity, so the first request may take up to a minute. Demo data resets on restart.

## Features

- Email and password login that returns a Sanctum token
- Public event listing and individual event details
- Authenticated event creation, updates, and deletion
- Event validation, authorization, pagination, and relationship loading
- Rate limiting on event creation and deletion

## Tech stack

- Laravel 12
- PHP 8.2+
- MySQL or another database configured through Laravel
- Laravel Sanctum

## API routes

All routes below are registered in `routes/api.php` and use Laravel's `/api` prefix.

| Method | Route | Purpose | Access |
|---|---|---|---|
| POST | `/api/login` | Sign in and receive a token | Public |
| POST | `/api/logout` | Revoke the signed-in user's tokens | Sanctum token |
| GET | `/api/user` | Return the authenticated user | Sanctum token |
| GET | `/api/events` | List events | Public |
| GET | `/api/events/{event}` | Show an event | Public |
| POST | `/api/events` | Create an event | Sanctum token |
| PUT/PATCH | `/api/events/{event}` | Update an event | Sanctum token |
| DELETE | `/api/events/{event}` | Delete an event | Sanctum token |

Send a token on protected requests with:

```http
Authorization: Bearer YOUR_TOKEN
```

## Setup

```bash
git clone https://github.com/mohamedgamal22001/event-management-api.git
cd event-management-api
composer install
cp .env.example .env
php artisan key:generate
```

Set the database connection in `.env`, then run:

```bash
php artisan migrate
php artisan serve
```

Use Postman or another HTTP client to call the routes above.

## Data model

Events belong to a user and can have attendee records. The current API route file registers event routes; it does not register attendee endpoints.

## Testing

The suite runs on PHPUnit against an in-memory SQLite database, so it needs no
external services:

```bash
php artisan test
```

It covers the behaviour the API promises:

- listing events, newest first, paginated fifteen per page
- loading the `user` and `attendees` relations only when `?include=` asks for them
- showing a single event and returning 404 for one that does not exist
- logging in for a Sanctum token, rejecting wrong credentials, and revoking
  tokens on logout
- creating an event with a token, rejecting guests with 401, and ignoring a
  `user_id` sent in the body in favour of the authenticated user
- validation failures on create and update (required fields, date order, name length)
- updating and deleting your own event, 403 on somebody else's
- the 60-requests-per-minute write throttle returning 429
- creating attendee rows through mass assignment and through the event
  relation, and the event policy, as unit tests

GitHub Actions runs the same suite on PHP 8.4 with SQLite on every push and pull
request: `.github/workflows/tests.yml`.
