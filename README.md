# ListIt - Free Classifieds and Listings

Free classifieds and listings, web and mobile, in one codebase.

- Post free ads in 30 seconds, browse local listings, chat with sellers, save favourites.
- Launch market in the mockups: Chicago, IL, USD.
- One codebase, one deployment. No separate frontend and backend. See `plans/02-build-plan-single-codebase.md` for why and how.

## Folders

- `plans/` - project plan and single-codebase build plan
- `docs/` - design system, screens, data model
- `samples/` - the 11 design mockup images Amin shared on 2026-12-14, renamed by screen

## Status

- 2026-12-14: Plan v3, single codebase. Stack locked: Laravel 12 monolith, Blade + Tailwind + Livewire, PostgreSQL 16, Redis 7, Docker on Coolify, one service. Design mockups collected, 11 screens.
- Phase 0 started 2026-12-14: Laravel scaffold, design tokens, categories, seed catalog.
- Working prototype: built in Muse as a separate preview app (slug `listit`). This repo is the production build target, not the prototype.

## Quick start - after the build starts

See `plans/02-build-plan-single-codebase.md`, Phase 0 to Phase 4.

## Design source

All screens in `samples/` are mockup templates, not final production screenshots. The build takes the ideas from them and makes them solid: same teal theme, same flows, real search, real posting, real chat, real favourites.
