# Smart Feature Toggle System

A DevOps package for Laravel that implements dynamic feature flags with an AI-driven automated kill switch. It monitors your error logs and automatically disables experimental features if they cause a spike in critical exceptions.

## Features
- **Middleware Integration:** Protects routes using `CheckFeatureFlag` middleware.
- **High Performance:** Heavily utilizes `Cache::remember()` to store feature flags for 5 minutes, preventing DB bottlenecks.
- **AI Kill Switch:** An Artisan command (`php artisan feature:monitor`) scans `laravel.log` and uses an LLM to determine if a recent error was caused by a specific feature, flipping the kill switch if necessary.

## Setup & Installation
1. Install dependencies:
   ```bash
   composer install
   ```
2. Set up environment:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Add your OpenAI Key in `.env`:
   ```text
   OPENAI_API_KEY="sk-..."
   ```
4. Run migrations:
   ```bash
   php artisan migrate
   ```
5. Run the monitor (can be scheduled in Kernel):
   ```bash
   php artisan feature:monitor
   ```
