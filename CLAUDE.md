# Koma — Anime Tracker

## Project Overview
Laravel 12 anime tracking web app connected to Supabase (PostgreSQL).
Uses Blade templates + Livewire for interactivity, Tailwind CSS via CDN, and Jikan API v4 for anime data.

## Tech Stack
- **Backend**: Laravel 12 (PHP 8.5)
- **Frontend**: Blade + Livewire + Tailwind CSS (CDN, no Vite/npm)
- **Database**: Supabase PostgreSQL
- **Anime Data**: Jikan API v4 (https://api.jikan.moe/v4) — no API key required
- **Auth**: Laravel Breeze (Blade stack)

## Code Style & Rules

### Comments
- **Always write comments in English**
- Comment every method, class, and non-obvious block of code
- Use PHPDoc blocks for all methods and classes
- Explain the "why", not just the "what"

Example:
```php
/**
 * Fetch anime details from the Jikan API by MyAnimeList ID.
 * We cache the result for 24 hours to avoid hitting rate limits.
 */
public function getAnimeById(int $malId): array
{
    // Cache key based on MAL ID to avoid redundant API calls
    return Cache::remember("anime_{$malId}", now()->addHours(24), function () use ($malId) {
        return Http::get("https://api.jikan.moe/v4/anime/{$malId}")->json();
    });
}
```

### General Rules
- Use **English** for all variable names, method names, class names, and comments
- Use **French** only for user-facing UI text (blade templates)
- Follow Laravel conventions (MVC, service classes, form requests)
- Keep controllers thin — move business logic to Service classes
- Always validate user input with Form Requests

### File Structure
```
app/
├── Http/
│   ├── Controllers/       # Thin controllers, delegate to services
│   ├── Livewire/          # Livewire components
│   └── Requests/          # Form request validation
├── Models/                # Eloquent models with PHPDoc properties
├── Services/
│   └── JikanService.php   # All Jikan API calls go here
resources/
├── views/
│   ├── layouts/
│   │   └── app.blade.php  # Main layout with Tailwind CDN
│   ├── livewire/          # Livewire component views
│   └── pages/             # Static blade pages
```

### Database
- **Connection**: Supabase PostgreSQL via Session Pooler
- **Migrations**: always add descriptive comments explaining the table's purpose
- **Models**: always define `$fillable`, casts, and relationships

### Anime Entry Statuses
```php
// Valid statuses for anime_entries.status
'watching'  // Currently watching
'completed' // Finished all available episodes
'paused'    // Temporarily stopped
'dropped'   // Abandoned
'planned'   // Want to watch later
```

### Jikan API
- Base URL: `https://api.jikan.moe/v4`
- Always cache responses (minimum 24h) to respect rate limits (3 req/sec)
- Key endpoints used:
  - `GET /anime?q={query}` — search anime
  - `GET /anime/{id}` — anime details
  - `GET /schedules` — airing schedule for notifications

### Tailwind CSS
- Loaded via CDN in `layouts/app.blade.php` — no build step required
- No custom config file needed for this project

## Commands
```bash
php artisan serve          # Start local dev server on localhost:8000
php artisan migrate        # Run migrations against Supabase
php artisan make:livewire  # Create a new Livewire component
```