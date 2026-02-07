#!/usr/bin/env bash
set -euo pipefail
BASE="http://127.0.0.1:8000/?r=api"
COOKIE_FILE="/tmp/isp_smoke_cookies.txt"
ADMIN_EMAIL="admin@example.com"
ADMIN_PWD="admin123"

echo "Starting smoke tests against $BASE"
rm -f "$COOKIE_FILE"

echo "1) Login as admin"
curl -s -X POST "$BASE/login" -d "email=$ADMIN_EMAIL&password=$ADMIN_PWD" -c "$COOKIE_FILE" -o /tmp/isp_smoke_login.json
if ! grep -q '"ok":true' /tmp/isp_smoke_login.json; then
  echo "Login failed:"; cat /tmp/isp_smoke_login.json; exit 2
fi
echo " -> login OK"

echo "2) GET /me"
curl -s -b "$COOKIE_FILE" "$BASE/me" -o /tmp/isp_smoke_me.json
jq -e '.ok==true' /tmp/isp_smoke_me.json >/dev/null || (echo "me check failed"; cat /tmp/isp_smoke_me.json; exit 3)
echo " -> /me OK"

echo "3) GET /admin/overview"
curl -s -b "$COOKIE_FILE" "$BASE/admin/overview" -o /tmp/isp_smoke_admin.json
jq -e '.ok==true' /tmp/isp_smoke_admin.json >/dev/null || (echo "admin overview failed"; cat /tmp/isp_smoke_admin.json; exit 4)
echo " -> admin overview OK"

echo "4) GET /manager/overview"
curl -s -b "$COOKIE_FILE" "$BASE/manager/overview" -o /tmp/isp_smoke_manager.json
jq -e '.ok==true' /tmp/isp_smoke_manager.json >/dev/null || (echo "manager overview failed"; cat /tmp/isp_smoke_manager.json; exit 5)
echo " -> manager overview OK"

echo "5) GET /customer/overview"
curl -s -b "$COOKIE_FILE" "$BASE/customer/overview" -o /tmp/isp_smoke_customer.json
jq -e '.ok==true' /tmp/isp_smoke_customer.json >/dev/null || (echo "customer overview failed"; cat /tmp/isp_smoke_customer.json; exit 6)
echo " -> customer overview OK"

echo "All smoke tests passed."
exit 0
