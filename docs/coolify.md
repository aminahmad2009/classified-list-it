# ListIt - Coolify Deployment

One service, one deployment. No separate frontend service.

## Coolify setup

- Source: GitHub repo `aminahmad2009/classified-list-it`, branch `main`.
- Build type: Dockerfile, not Nixpacks.
- Dockerfile path: `docker/Dockerfile` at repo root.
- Port: 80.
- Domains: set the production domain in Coolify, then set APP_URL to match.

## Linked services in Coolify

- PostgreSQL 16, database `listit`, user `listit`.
- Redis 7, for cache, session, and queue.

## Environment variables - set in Coolify, never commit them

- APP_KEY - generate with `php artisan key:generate --show`, paste the value.
- APP_ENV=production, APP_DEBUG=false, APP_URL=https://your-domain
- DB_CONNECTION=pgsql, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD - from the linked Postgres service.
- REDIS_HOST, REDIS_PORT, REDIS_PASSWORD - from the linked Redis service.
- CACHE_STORE=redis, QUEUE_CONNECTION=redis, SESSION_DRIVER=redis.
- FILESYSTEM_DISK=s3 in production, local in dev.
- AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, AWS_DEFAULT_REGION, AWS_BUCKET, AWS_ENDPOINT - S3-compatible storage for listing photos.
- REVERB_APP_ID, REVERB_APP_KEY, REVERB_APP_SECRET - for chat, in Phase 2.
- MAIL_MAILER, MAIL_HOST, MAIL_PORT, MAIL_USERNAME, MAIL_PASSWORD, MAIL_FROM_ADDRESS.
- EXPO_PUSH_ENABLED=true - only when push notifications are wanted (Phase 3). False or unset means no push is sent. Expo Push needs no server credential.
- GD or Imagick on the deploy host (php8.3-gd) - so listing photo thumbnails are real 400px images. Without it, thumbnails fall back to the uploaded file.

## Deploy commands

Run on each deploy, after the image builds:
- `php artisan migrate --force`
- `php artisan storage:link`
- `php artisan config:cache`
- `php artisan route:cache`
- `php artisan view:cache`

## Worker

- Run one queue worker in the same stack: `php artisan queue:work --tries=3`.
- Horizon is configured in `config/horizon.php`. In production, run `php artisan horizon` instead of a plain queue worker if you want the Horizon dashboard.

## What not to do

- Do not create a second Coolify service for a frontend.
- Do not set SESSION_DRIVER to file in production with more than one replica.
- Do not commit `.env` or any secret. Rotate any key that was ever committed.
