#!/usr/bin/env bash
# One-time local install: database, WordPress, theme, plugins, permalinks, starter pages.
# Run from the repo root in Git Bash, with Laragon started (MySQL running):
#   bash scripts/install-local.sh
# Git Bash would otherwise turn arguments like "/%postname%/" into Windows paths.
export MSYS_NO_PATHCONV=1
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT/source"

# Third-party plugins print PHP 8.4 deprecation notices under WP_DEBUG; hide that noise here.
# The exit status of WP-CLI is kept, so `set -e` and `if wp core is-installed` still work.
wp() {
	local out status=0
	out="$(php vendor/wp-cli/wp-cli/php/boot-fs.php --path=web "$@" 2>&1)" || status=$?
	if [ -n "$out" ]; then printf '%s\n' "$out" | grep -v '^Deprecated:' || true; fi
	return "$status"
}

URL="${WP_URL:-http://dawood.test}"
ADMIN_USER="${WP_ADMIN_USER:-dawood}"
ADMIN_EMAIL="${WP_ADMIN_EMAIL:-admin@dawood.test}"

if [ ! -f vendor/wp-cli/wp-cli/php/boot-fs.php ]; then
	echo "Run 'composer install' in source/ first." >&2
	exit 1
fi

if [ ! -f web/wp-load.php ]; then
	wp core download --skip-content
fi

# Create the database with PHP/mysqli (wp db create needs a mysql client on PATH).
DB_NAME="$(wp config get DB_NAME)"
DB_USER="$(wp config get DB_USER)"
DB_PASS="$(wp config get DB_PASSWORD)"
DB_HOST="$(wp config get DB_HOST)"
php -r '
	mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
	[$h, $u, $p, $d] = array_slice($argv, 1);
	$db = new mysqli($h, $u, $p);
	$db->query("CREATE DATABASE IF NOT EXISTS `" . $db->real_escape_string($d) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
	echo "Database `$d` ready.\n";
' "$DB_HOST" "$DB_USER" "$DB_PASS" "$DB_NAME"

if wp core is-installed 2>/dev/null; then
	echo "WordPress is already installed at $URL."
else
	ADMIN_PASS="$(php -r 'echo bin2hex(random_bytes(8));')"
	wp core install --url="$URL" --title="Dawood Mehmood" --admin_user="$ADMIN_USER" \
		--admin_email="$ADMIN_EMAIL" --admin_password="$ADMIN_PASS" --skip-email
	echo
	echo "  Admin login:  $URL/wp-admin   user: $ADMIN_USER   password: $ADMIN_PASS"
	echo "  (local only, change it in Users → Profile if you like)"
	echo
fi

wp option update blogdescription "Web Engineer · WordPress Team Lead"
wp option update timezone_string "Asia/Karachi"
wp rewrite structure '/%postname%/' --hard

wp theme activate dawood
wp plugin activate contact-form-7 duplicate-post wordpress-seo wp-migrate-db create-block-theme

# Starter pages: Home (static front page) and Blog (posts page), plus Contact.
page_id() { wp post list --post_type=page --name="$1" --field=ID --format=ids; }
[ -n "$(page_id home)" ]    || wp post create --post_type=page --post_title="Home" --post_name=home --post_status=publish
[ -n "$(page_id blog)" ]    || wp post create --post_type=page --post_title="Blog" --post_name=blog --post_status=publish
[ -n "$(page_id contact)" ] || wp post create --post_type=page --post_title="Contact" --post_name=contact --post_status=publish
wp option update show_on_front page
wp option update page_on_front "$(page_id home)"
wp option update page_for_posts "$(page_id blog)"

# Platform terms for the portfolio filter.
for term in WordPress Shopify HubSpot Webflow Squarespace Custom; do
	wp term create platform "$term" 2>/dev/null || true
done

wp rewrite flush --hard
echo "Done. Open $URL"
