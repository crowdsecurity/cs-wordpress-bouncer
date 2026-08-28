#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

PHAR_VERSION="0.18.19"
PHAR="$ROOT/php-scoper.phar"

if [[ ! -f "$PHAR" ]]; then
	curl -sSL "https://github.com/humbug/php-scoper/releases/download/${PHAR_VERSION}/php-scoper.phar" -o "$PHAR"
fi

rm -rf vendor build/vendor-scoped
composer install --no-dev --prefer-dist --no-scripts

php "$PHAR" add-prefix --config=scoper.inc.php --output-dir=build/vendor-scoped --force vendor

rm -rf vendor
mv build/vendor-scoped vendor
rmdir build 2>/dev/null || true

composer dump-autoload --classmap-authoritative --no-dev

echo "Vendor scoped with prefix CrowdSec\\Vendor."
