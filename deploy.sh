#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")"

if [ ! -f .env ]; then
    cp .env.example .env
    KEY="base64:$(openssl rand -base64 32)"
    if grep -q '^APP_KEY=' .env; then
        sed -i "s|^APP_KEY=.*|APP_KEY=${KEY}|" .env
    else
        printf '\nAPP_KEY=%s\n' "$KEY" >> .env
    fi
    echo "--------------------------------------------------------------------"
    echo "Created .env with a freshly generated APP_KEY."
    echo "Review .env now, especially DB_PASSWORD and ADMIN_PASSWORD."
    echo "Then run ./deploy.sh again to build and start the application."
    echo "--------------------------------------------------------------------"
    exit 0
fi

docker compose up -d --build

echo ""
echo "English Meat Shop is starting. Panel: http://localhost:${APP_PORT:-8080}/admin"
echo "Run 'docker compose logs -f app' to follow first-boot migration output."
