# The Slush Pile — Freelance Editorial Tracker

A small full-stack app for tracking freelance editing, formatting, and
illustration work from intake through delivery — built as the tool I
actually wanted for my own freelance work, not a tutorial clone.

**Stack:** React (frontend) · CakePHP + MySQL (backend REST API)

## Why this project

Generic to-do apps don't show much. This one tracks real freelance
workflow: which client, what stage a manuscript is at (intake → in
progress → revision → delivered), what's due soon, and what's
currently on the books revenue-wise. It's the kind of tool I'd keep
using after the interview is over.

## Features

- Kanban-style board across four editorial stages
- Filter by client
- Add / advance / delete projects
- Due-date awareness (flags overdue and due-soon work)
- Active revenue total across in-progress work
- REST API backend (CakePHP) backed by MySQL, with validation and
  a Clients ↔ Projects relationship

## Project structure

```
backend/     CakePHP models, controllers, schema.sql, routes
frontend/    React app (src/App.jsx)
```

## Running the backend

1. Install CakePHP 5 (`composer create-project cakephp/app`) and copy
   the contents of `backend/src` and `backend/config` into your app.
2. Create a MySQL database and run `backend/schema.sql` against it.
3. Point `config/app_local.php` at that database.
4. `bin/cake server` — the API is now live at `/projects.json` and
   `/clients.json`.

## Running the frontend

```
cd frontend
npm install
npm run dev
```

The app ships with in-memory mock data so it runs standalone with no
backend required. To connect it to the real API, replace the mock
arrays at the top of `src/App.jsx` with `fetch('/projects.json')` and
`fetch('/clients.json')` calls — the field names already match the
CakePHP schema exactly, so no data reshaping is needed.

## What I'd add next

- Auth (CakePHP Authentication plugin) so this could support more than
  one freelancer
- Drag-and-drop between columns
- Per-client invoicing summary
