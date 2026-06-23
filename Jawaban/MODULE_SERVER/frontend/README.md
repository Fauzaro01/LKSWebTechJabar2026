# TripPlanner — Frontend (Phase 2 Web App)

React + Vite SPA implementing the full Phase 2 specification, built on top of
the HTML/CSS design system provided in `SERVER MODULE MEDIA/template-html/`
and wired to the Phase 1 Laravel REST API.

## Tech Stack

- Vite 5 + React 18
- React Router v6 (client-side routing)
- Axios (HTTP client with auth token interceptor)
- Plain CSS — `src/styles/global.css` is the original template stylesheet,
  copied verbatim, with a small additive block at the bottom for things the
  static mockup didn't need (loading spinner, disabled buttons, drag
  feedback, error banners). No CSS framework, no rewritten classes.

## Setup

```bash
# 1. Install dependencies
npm install

# 2. Configure the API base URL
cp .env.example .env
# VITE_API_URL=http://localhost:8000/api  (defaults to this if omitted)

# 3. Run the dev server
npm run dev
# App available at http://localhost:5173
```

Make sure the Phase 1 backend is running (see `../backend/README.md`) and
that `SANCTUM_STATEFUL_DOMAINS` / CORS on the backend allow
`http://localhost:5173`.

## Pages & Routes

| Route | Page | Access |
|---|---|---|
| `/login` | Sign in | Guest only (redirects to `/itineraries` if already logged in) |
| `/register` | Create account | Guest only |
| `/itineraries` | Itinerary list, create/edit/delete | Authenticated |
| `/itineraries/:slug/builder` | Block builder (add/edit/reorder/remove) | Authenticated |
| `/itineraries/:slug/preview` | Read-only rendered preview | Authenticated |

`/` redirects to `/itineraries` or `/login` depending on session state.
Any unknown path redirects to `/`.

## Keyboard Shortcuts

- `Alt+N` — open "New Itinerary" (Itineraries page)
- `Alt+B` — jump to the "Add Block" panel (Builder page)
- `Esc` — close the open modal / confirm dialog / field editor

## How it talks to the API

- `src/lib/api.js` — Axios instance; attaches `Authorization: Bearer <token>`
  to every request, and clears the local session if any request comes back
  `401`.
- `src/lib/endpoints.js` — one function per Phase 1 endpoint (auth /
  itineraries / templates / blocks), matching the documented request/response
  shapes exactly.
- `src/context/AuthContext.jsx` — holds `user`/`token` in `localStorage`
  (there's no `/me` endpoint in the API, so the user object returned at
  login/register time is what's cached client-side).

## Design notes / assumptions

- **Single source stylesheet.** Every page reuses the exact class names from
  `login.html`, `register.html`, `itineraries.html`, `builder.html`, and
  `preview.html`. Nothing was renamed or restructured — only converted from
  static markup into real React components with state and event handlers.
- **Builder uses a single inline "Add Block" panel** (not a togglable
  drawer), matching `builder.html` exactly. `Alt+B` scrolls to it and
  focuses the template `<select>`, rather than "opening" anything.
- **Block field editor is a single-open accordion.** Clicking a block's
  header opens it (and closes any other open block), matching the visual of
  `builder.html` (one block shown expanded, the rest collapsed).
- **Reordering is native HTML5 drag-and-drop** on each block's header — no
  extra dependency was added for this. Dropping immediately calls
  `PUT .../blocks/reorder` ("saved automatically", per the spec), then
  re-fetches the itinerary so it reflects the position values the database
  actually computed.
- **Preview block rendering mirrors `preview.html`'s template→layout
  mapping exactly**: `overview` → hero, `day-plan` → about, `activities` →
  services grid, `accommodation` → hero-section, `transport` → contact,
  `budget` → about. Each maps its own field slugs (e.g. `cover_image`,
  `hotel_image`) into the matching placeholder/image slot, falling back to
  the same icon+label placeholder the template uses when a field hasn't
  been filled in (or its image URL fails to load).
- **Login's 401 error** ("Username or password incorrect") isn't tied to a
  specific field by the API, but the reference design shows it attached to
  the password field — so that's where it's rendered.
