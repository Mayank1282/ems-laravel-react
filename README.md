# Employee Management System — HR Platform

A role-based HR platform for managing departments, employees, salaries, leaves and overtime.
Administrators run the organisation from a dashboard; employees sign in to view and manage their own profile.

Built as a **decoupled SPA**: a Laravel REST API and a React 19 front end, deployed separately.

**Live demo:** https://mayank-ems-laravel-react.vercel.app

```
ems-laravel-react/
├── employee-management-backend/    Laravel 12 API (Sanctum, MySQL)
└── employee-management-frontend/   React 19 + Vite + Tailwind v4 SPA
```

Each folder has its own README with setup steps and full details:

- [Backend README](./employee-management-backend/README.md)
- [Frontend README](./employee-management-frontend/README.md)

---

## What it does

**Administrators**
- See a dashboard with headcount statistics, charts and a recent activity feed
- Create, edit and remove departments
- Add employees — a user account is provisioned automatically with each new employee
- Manage salaries, leave requests and overtime
- Search, filter (by department and status) and paginate every list
- Review an activity log that records every write operation

**Employees**
- Sign in with their own account
- View and update their profile, including an avatar upload
- See only their own data — navigation and routes are restricted by role

---

## Architecture

The front end and back end are two separate applications that talk over HTTP.

- The **React SPA** handles routing, UI state and forms, and calls the API through Axios.
- The **Laravel API** owns authentication, authorisation, validation and all business rules.
- **Laravel Sanctum** issues bearer tokens on login; every protected request carries one.
- **Roles** (Admin / Employee) are resolved through route middleware on the API, and the
  front end mirrors them to show or hide navigation — the API remains the source of truth.

### Backend structure

| Concern | Where it lives |
|---|---|
| HTTP layer | Thin controllers that delegate to services |
| Business logic | Service classes |
| Validation | Form Requests |
| Response shaping | API Resources, with a standardised JSON response format |
| Access control | Sanctum authentication + role middleware |
| Audit trail | Activity logging on every create, update and delete |

---

## Tech stack

| Layer | Choice |
|---|---|
| Backend | Laravel 12, PHP 8.5 |
| Auth | Laravel Sanctum (bearer tokens) |
| Database | MySQL (TiDB Cloud in production) |
| Backend hosting | Railway (Docker) |
| Frontend | React 19, Vite, Tailwind CSS v4, React Router v7 |
| HTTP client | Axios |
| Charts | Recharts |
| UI extras | Lucide icons, React Hot Toast, light / dark mode |
| Frontend hosting | Vercel |

---

## Why a decoupled SPA

Keeping the API separate from the interface means the same endpoints can serve any client —
the React app today, a mobile app or a third-party integration later — without changing the backend.
It also makes the boundary explicit: the front end never decides who can do what; it only asks the API.

---

## Running locally

Start the backend first, then the frontend. Full instructions, environment variables and
seed data are in each folder's README:

1. [`employee-management-backend`](./employee-management-backend/README.md) — install dependencies, configure `.env`, run migrations and seeders, start the API
2. [`employee-management-frontend`](./employee-management-frontend/README.md) — install dependencies, point the API URL at your backend, start Vite
