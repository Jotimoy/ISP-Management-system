#!/usr/bin/env bash
# Simple smoke test for admin API endpoints (cookie-based auth)
set -euo pipefail

API=${API:-http://127.0.0.1:8000/?r=api}
JAR=$(mktemp)

echo "API base: $API"

echo "1) POST /login"
curl -s -c $JAR -X POST -H 'Content-Type:application/json' -d '{"email":"admin@example.com","password":"admin123"}' "$API/login" | jq || true

echo "2) GET /me (should return user)"
curl -s -b $JAR "$API/me" | jq || true

echo "3) GET /admin/staff"
curl -s -b $JAR "$API/admin/staff" | jq || true

echo "4) GET /admin/settings"
curl -s -b $JAR "$API/admin/settings" | jq || true

echo "5) POST /admin/settings (save test)"
curl -s -b $JAR -X POST -H 'Content-Type:application/json' -d '{"company_name":"Smoke Test Co","contact":"+880100000"}' "$API/admin/settings" | jq || true

echo "6) POST /logout"
curl -s -b $JAR -X POST "$API/logout" | jq || true

rm -f $JAR
echo "Smoke test finished"
