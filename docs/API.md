# Study Helpers API

REST API for the Study Helpers App (Laravel 13 + Sanctum + MySQL).

**Base URL:** `http://localhost:8000/api/v1`

## Quick start

```bash
# Migrate & seed demo data
php artisan migrate
php artisan db:seed

# Tests (requires MySQL database: back_end_study_apps_test)
# CREATE DATABASE back_end_study_apps_test;
php artisan test

# Start server
php artisan serve
```

**Demo account (after seeding):**

| Field | Value |
|-------|-------|
| Email | `demo@studyhelpers.app` |
| Password | `password` |

## Authentication

Use Bearer tokens from register/login on all protected routes.

```http
Authorization: Bearer {token}
Accept: application/json
Content-Type: application/json
```

### Register

`POST /auth/register`

```json
{
  "name": "Jane Doe",
  "email": "jane@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "device_name": "react-web"
}
```

### Login

`POST /auth/login`

### Logout / Me

- `POST /auth/logout` (authenticated)
- `GET /auth/me` (authenticated)

Auth routes are rate-limited to **10 requests/minute per IP**.

---

## Response format

**Success:**

```json
{
  "success": true,
  "message": "Human-readable message",
  "data": { }
}
```

**Validation error (422):**

```json
{
  "message": "The title field is required.",
  "errors": { "title": ["The title field is required."] }
}
```

**Unauthorized (401):** Missing or invalid token.

---

## Todos

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/todos` | List (paginated) |
| POST | `/todos` | Create |
| GET | `/todos/{id}` | Show |
| PUT/PATCH | `/todos/{id}` | Update |
| DELETE | `/todos/{id}` | Delete |
| PATCH | `/todos/{id}/toggle` | Toggle completion |

**List filters:** `completed`, `overdue`, `priority`, `due_before`, `due_after`, `search`, `per_page`

---

## Pomodoro

| Method | Endpoint |
|--------|----------|
| GET | `/pomodoro/settings` |
| PUT | `/pomodoro/settings` |
| GET | `/pomodoro/sessions` |
| POST | `/pomodoro/sessions` |
| GET | `/pomodoro/sessions/{id}` |
| POST | `/pomodoro/sessions/{id}/complete` |
| POST | `/pomodoro/sessions/{id}/cancel` |

**Start session body:**

```json
{
  "session_type": "focus",
  "todo_id": 1,
  "notes": "Chapter 5"
}
```

`session_type`: `focus`, `short_break`, `long_break`

---

## Flashcards

| Method | Endpoint |
|--------|----------|
| GET/POST | `/flashcard-decks` |
| GET/PUT/DELETE | `/flashcard-decks/{id}` |
| GET/POST | `/flashcard-decks/{id}/flashcards` |
| GET/PUT/DELETE | `/flashcard-decks/{id}/flashcards/{cardId}` |
| POST | `/flashcard-decks/{id}/study/start` |
| POST | `/flashcard-study-sessions/{id}/reviews` |
| POST | `/flashcard-study-sessions/{id}/complete` |

**Review body:**

```json
{
  "flashcard_id": 1,
  "result": "correct"
}
```

`result`: `correct`, `incorrect`, `skipped`

---

## Mind maps

| Method | Endpoint |
|--------|----------|
| GET/POST | `/mind-maps` |
| GET/PUT/DELETE | `/mind-maps/{id}` |

**Graph JSON shape:**

```json
{
  "graph_data": {
    "nodes": [{ "id": "n1", "label": "Topic", "x": 100, "y": 50 }],
    "edges": [{ "id": "e1", "source": "n1", "target": "n2" }]
  },
  "viewport": { "x": 0, "y": 0, "zoom": 1 }
}
```

**List filters:** `favorites`, `search`, `per_page`

---

## Progress

| Method | Endpoint |
|--------|----------|
| GET | `/progress/streak` |
| GET | `/progress/daily-stats?from=2026-05-01&to=2026-05-21` |
| GET | `/progress/summary?days=7` |

---

## React integration tips

1. Store token in memory or `localStorage` after login.
2. Use Axios/fetch interceptor to attach `Authorization: Bearer {token}`.
3. Handle `401` by redirecting to login.
4. Use `per_page` and `meta` from list endpoints for pagination.
5. Import `docs/postman_collection.json` into Postman for manual testing.

## OpenAPI

Machine-readable spec: [`docs/openapi.yaml`](openapi.yaml)
