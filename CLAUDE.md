# ENB Webcraft — Project Instructions

## Stage
**mockup**

## Deployment Method
**TBD** (WordPress already installed at enbwebcraft.com — likely git-deployed)

## Overview
ENB Webcraft is the user's own web design agency. This is the agency homepage — a clean, modern one-page site focused on booking discovery calls. Design direction: white/light backgrounds, Flame Orange (#D97B2B) accents, ample whitespace, professional and cutting-edge.

## Domain & Hosting
- **Domain:** enbwebcraft.com
- **Cloudways App ID:** 6309891
- **WP Admin:** https://enbwebcraft.com/wp-admin/
- **Also hosts:** Client preview deploys at /preview/{slug}/

## Tech Stack
- WordPress custom theme (no page builders)
- Pure HTML/CSS/JS in PHP template files
- Google Fonts: Inter (all weights)
- CSS prefix: `enb-` (e.g., `.enb-hero`, `.enb-header`)

## Key References
- Read `docs/brand.md` before building ANY visual element
- Read `docs/storybrand.md` for all messaging and copy direction
- Read `docs/services.md` for service descriptions and capabilities
- Read `docs/pages.md` for section structure and content plan
- Read `docs/patterns.md` before writing ANY HTML/CSS

## Primary CTA
"Book Your Free Discovery Call" — links to https://calendar.app.google/39NoczYMnA7PuEYVA

## Folder Structure
```
ENBWebcraft/
  CLAUDE.md              -- This file
  index.html             -- HTML mockup (preview-deploy.py source)
  style.css              -- Mockup CSS
  assets/images/         -- Logo, screenshots, icons
  docs/                  -- Brand, StoryBrand, services, pages, patterns
```

## Deployment

### Preview (mockup stage)
```
python preview-deploy.py "ENBWebcraft" --upload
```
