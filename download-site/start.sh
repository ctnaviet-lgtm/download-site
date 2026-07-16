#!/bin/bash

# Run migrations
php artisan migrate --force

# Seed database if empty
php artisan db:seed --force

# Start server
php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
