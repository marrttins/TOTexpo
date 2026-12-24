# Titans of Tech Conference & Expo (TOTEXPO 2027)

**Official Laravel Web Platform & Admin CMS for Titans of Tech Conference & Expo (TOTCE 2027) — Theme: Digital Sovereignty.**

- **Event Date:** July 23, 2027 (Morning Session: 9:00 AM – 4:00 PM | 23rd TOT Africa Awards Gala: 6:00 PM – 8:00 PM)
- **Venue:** Oriental Hotel, Lekki, Lagos, Nigeria
- **Tech Stack:** Laravel 13, PHP 8.5, MariaDB/MySQL, Metis Bootstrap 5.3 Admin Dashboard

## Key Features
- **Public Conference Portal:** Terrapinn-inspired White, Blue, Yellow & Orange UI featuring Prologue (*Digital Sovereignty*), Topics for Discussion, Event Structure, Interactive Africa 6-Country Map, Industries, Clickable TOTEXPO Events (`/events/{slug}`), Animated Sponsors Marquee, Speakers Directory, Agenda, Expo & Packages, TOT Awards, Gallery, and CAPTCHA-protected Registration & Contact forms.
- **Metis Admin Dashboard (`/admin`):** Manage Site Settings, Branding/Logos, SEO, Hero & Section Images (with upload & delete), Events (Main Image + Multi-Image Gallery), Speakers, Agenda Sessions, Sponsors (Logo Grid, JPG/PNG/WEBP only), Gallery, Awards, Registrations (CSV Export), and Inquiries.

## Local Setup
1. Configure `.env` for your MySQL database (`totexpo`).
2. Run `composer install` and `php artisan key:generate`.
3. Run `php artisan migrate --seed`.
