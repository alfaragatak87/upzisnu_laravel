#!/usr/bin/env bash
set -euo pipefail

BASE_URL="${1:-http://127.0.0.1:8000}"

PUBLIC_PATHS=(
  "/"
  "/program"
  "/berita"
  "/galeri"
  "/tentang"
  "/donasi"
  "/kontak"
  "/gkoin"
  "/login"
)

PROTECTED_PATHS=(
  "/admin/dashboard"
  "/admin/gkoin/dusun"
  "/admin/gkoin/setoran"
  "/admin/gkoin/rekap"
  "/admin/gkoin/publik"
  "/admin/backup"
  "/petugas/setoran"
)

print_check() {
  local path="$1"
  local code="$2"
  printf "%-35s -> %s\n" "$path" "$code"
}

echo "Smoke check: ${BASE_URL}"
echo "----------------------------------------"
echo "Public routes (expected 200):"
for path in "${PUBLIC_PATHS[@]}"; do
  code="$(curl -k -L -s -o /dev/null -w '%{http_code}' "${BASE_URL}${path}")"
  print_check "$path" "$code"
done

echo
echo "Protected routes (expected 302/303 -> /login for guest):"
for path in "${PROTECTED_PATHS[@]}"; do
  code="$(curl -k -s -o /dev/null -w '%{http_code}' "${BASE_URL}${path}")"
  print_check "$path" "$code"
done
