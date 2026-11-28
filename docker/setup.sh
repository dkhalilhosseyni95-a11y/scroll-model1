#!/bin/sh
# One-shot WordPress provisioning for the MOON dev environment.
# Idempotent: safe to run on every container boot.
set -e

cd /var/www/html

echo "[setup] waiting for wp-config.php"
i=0
while [ ! -f wp-config.php ]; do
	i=$((i + 1))
	if [ "$i" -gt 90 ]; then
		echo "[setup] wp-config.php was never created" >&2
		exit 1
	fi
	sleep 2
done

echo "[setup] waiting for the database"
i=0
until php -r '$h=getenv("WORDPRESS_DB_HOST");$p=3306;if(strpos($h,":")!==false){list($h,$p)=explode(":",$h);}exit(@mysqli_connect($h,getenv("WORDPRESS_DB_USER"),getenv("WORDPRESS_DB_PASSWORD"),getenv("WORDPRESS_DB_NAME"),(int)$p)?0:1);' >/dev/null 2>&1; do
	i=$((i + 1))
	if [ "$i" -gt 40 ]; then
		echo "[setup] database is not reachable" >&2
		exit 1
	fi
	sleep 3
done

if ! wp core is-installed >/dev/null 2>&1; then
	echo "[setup] installing WordPress at $WP_SITE_URL"
	wp core install \
		--url="$WP_SITE_URL" \
		--title="$WP_TITLE" \
		--admin_user="$WP_ADMIN_USER" \
		--admin_password="$WP_ADMIN_PASSWORD" \
		--admin_email="$WP_ADMIN_EMAIL" \
		--skip-email
fi

echo "[setup] Persian locale"
wp option update WPLANG fa_IR >/dev/null 2>&1 || true
wp language core install fa_IR --activate >/dev/null 2>&1 || echo "[setup] language pack download failed; the theme's bundled RTL fallback is used"

echo "[setup] WooCommerce"
if ! wp plugin is-installed woocommerce >/dev/null 2>&1; then
	wp plugin install woocommerce --activate
elif ! wp plugin is-active woocommerce >/dev/null 2>&1; then
	wp plugin activate woocommerce
fi

echo "[setup] companion plugin"
wp plugin activate moon-companion >/dev/null 2>&1 || true

echo "[setup] MOON theme"
wp theme activate moon-ultimate

echo "[setup] permalinks and locale"
wp rewrite structure '/%postname%/' >/dev/null
wp option update timezone_string 'Asia/Tehran' >/dev/null
wp option update date_format 'Y/m/d' >/dev/null
wp option update time_format 'H:i' >/dev/null
wp option update start_of_week 6 >/dev/null

if [ -f /scripts/seed.php ]; then
	echo "[setup] demo catalogue"
	wp eval-file /scripts/seed.php
fi

# Keep stored absolute URLs pointing at the current preview host.
OLD_BASE=$(wp option get moon_seed_base 2>/dev/null || true)
if [ -n "$OLD_BASE" ] && [ "$OLD_BASE" != "$WP_SITE_URL" ]; then
	echo "[setup] moving stored URLs from $OLD_BASE to $WP_SITE_URL"
	wp search-replace "$OLD_BASE" "$WP_SITE_URL" --all-tables --precise --skip-columns=guid >/dev/null || true
	wp option update moon_seed_base "$WP_SITE_URL" >/dev/null
fi

# WP-CLI cannot write .htaccess without an Apache SAPI, so install the
# standard WordPress rewrite block directly. WordPress keeps it in sync from
# the admin (which runs under Apache).
if [ -f .htaccess ]; then
	python_missing_marker=0
	grep -q 'RewriteRule . /index.php' .htaccess || python_missing_marker=1
	if [ "$python_missing_marker" = "1" ]; then
		cat >> .htaccess <<'HTACCESS'

<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
RewriteBase /
RewriteRule ^index\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.php [L]
</IfModule>
HTACCESS
	fi
fi

wp cache flush >/dev/null 2>&1 || true
wp rewrite flush --hard >/dev/null 2>&1 || true

echo "[setup] done"
