# Docker Setup & Hostinger Deployment Guide

This guide explains how to deploy the Hushmand License Server on Hostinger using Docker.

## Files Created:
1. `Dockerfile`: PHP 8.3-FPM image pre-configured with Nginx, Supervisor, Composer, and required PHP extensions (SQLite, MySQL, Mbstring, BCMath, GD).
2. `docker-compose.yml`: Fully self-contained Docker Compose configuration using SQLite for persistent and zero-hassle database storage.
3. `docker/nginx.conf`: Nginx server block optimized for Laravel.
4. `docker/supervisord.conf`: Process manager configuration to run both PHP-FPM and Nginx simultaneously inside the container.

---

## How to Deploy on Hostinger VPS / Docker Manager:

1. **Upload or Push your project** to your server/repository.
2. Ensure you have the `docker-compose.yml` file in the root of your project.
3. If using Hostinger's **Docker Manager** (hPanel):
   - Go to your VPS -> **Docker** section.
   - Create a new project or paste the contents of `docker-compose.yml` directly into the deployment configuration.
   - Set any environment variables if needed (e.g., generate a fresh `APP_KEY` by running `php artisan key:generate` locally or inside the container).
4. Run/Start the container. It will automatically:
   - Install dependencies via Composer.
   - Setup Nginx & PHP-FPM.
   - Initialize the SQLite database.
   - Expose the app on port `8080` (or map it directly to port `80` or `443` through a reverse proxy).

### Generating an Application Key:
If you need an `APP_KEY`, you can run:
```bash
docker exec -it hushmand_license_server php artisan key:generate --show
```
Then update your environment variable `APP_KEY` in your docker configuration.
