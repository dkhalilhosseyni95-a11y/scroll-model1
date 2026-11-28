#!/bin/sh
# One-shot WordPress bootstrap for the MOON development stack.
# Idempotent: every step checks state first, so restarting the stack never
# wipes products, orders or settings.
set -e

WP="wp --path=/var/www/html --allow-root --quiet"

log() { printf '[moon-setup] %s\n' "$1"; }

log "waiting for the database"
i=0
while [ "$i" -lt 60 ]; do
	if php -r '
		$h = getenv( "WORDPRESS_DB_HOST" );
		$pos = strrpos( $h, ":" );
		$host = $pos === false ? $h : substr( $h, 0, $pos );
		$port = $pos === false ? 3306 : (int) substr( $h, $pos + 1 );
		$c = @fsockopen( $host, $port, $errno, $errstr, 2 );
		exit( $c ? 0 : 1 );
	'; then
		break
	fi
	i=$((i + 1))
	sleep 2
done

if [ ! -f /var/www/html/wp-load.php ]; then
	log "downloading WordPress core"
	$WP core download --version=6.7.1 --locale=fa_IR --skip-content
fi

# Apache runs as uid 33; WordPress must be able to write uploads, cache and
# upgrades. The theme and plugin directories stay read-only bind mounts.
mkdir -p /var/www/html/wp-content/uploads /var/www/html/wp-content/upgrade /var/www/html/wp-content/cache
chown -R 33:33 /var/www/html/wp-content/uploads /var/www/html/wp-content/upgrade /var/www/html/wp-content/cache 2>/dev/null || true
chmod -R 0775 /var/www/html/wp-content/uploads 2>/dev/null || true

if [ ! -f /var/www/html/wp-config.php ]; then
	log "writing wp-config.php"
	$WP config create \
		--dbname="$WORDPRESS_DB_NAME" \
		--dbuser="$WORDPRESS_DB_USER" \
		--dbpass="$WORDPRESS_DB_PASSWORD" \
		--dbhost="$WORDPRESS_DB_HOST" \
		--dbcharset=utf8mb4 \
		--extra-php <<'PHP'
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', '/var/www/html/wp-content/debug.log' );
define( 'WP_DEBUG_DISPLAY', false );
define( 'SCRIPT_DEBUG', true );
define( 'FS_METHOD', 'direct' );
define( 'DISALLOW_FILE_EDIT', false );
PHP
fi

if ! $WP core is-installed 2>/dev/null; then
	log "installing WordPress"
	$WP core install \
		--url="${MOON_SITE_URL:-http://localhost:3000}" \
		--title="MOON" \
		--admin_user=admin \
		--admin_password="${MOON_ADMIN_PASS:-moon-admin-1234}" \
		--admin_email=admin@moon.test \
		--skip-email
fi

if ! $WP plugin is-installed woocommerce 2>/dev/null; then
	log "installing WooCommerce"
	# Pinned: the theme declares support up to WooCommerce 9.9, and the newest
	# release requires a newer WordPress core than the pinned 6.7.1.
	$WP plugin install woocommerce --version=9.9.5 --activate
else
	$WP plugin activate woocommerce 2>/dev/null || true
fi

log "activating theme and companion plugin"
$WP theme activate moon-ultimate
$WP plugin activate moon-companion 2>/dev/null || true

log "base settings"
$WP rewrite structure '/%postname%/' 2>/dev/null || true
$WP option update timezone_string 'Asia/Tehran' >/dev/null
$WP option update blogdescription 'MOON ULTIMATE — فروشگاه پوشاک لوکس' >/dev/null
$WP option update woocommerce_currency 'IRT' >/dev/null
$WP option update woocommerce_default_country 'IR:THR' >/dev/null
$WP option update woocommerce_calc_taxes 'no' >/dev/null
$WP option update woocommerce_enable_guest_checkout 'yes' >/dev/null
$WP option update woocommerce_enable_ajax_add_to_cart 'yes' >/dev/null
$WP option update woocommerce_cart_redirect_after_add 'no' >/dev/null
$WP option update woocommerce_allow_tracking 'no' >/dev/null
$WP option update woocommerce_onboarding_profile '{"completed":true,"skipped":true}' --format=json >/dev/null 2>&1 || true
$WP option update woocommerce_task_list_hidden 'yes' >/dev/null 2>&1 || true
$WP option update woocommerce_coming_soon 'no' >/dev/null 2>&1 || true

log "WooCommerce pages"
$WP eval 'if ( class_exists( "WC_Install" ) ) { WC_Install::create_pages(); }' >/dev/null 2>&1 || true

log "theme pages and homepage builder"
$WP eval 'if ( function_exists( "moon_run_auto_setup" ) ) { moon_run_auto_setup(); }' >/dev/null 2>&1 || true
$WP eval 'if ( class_exists( "Moon_Compare" ) ) { Moon_Compare::ensure_page(); }' >/dev/null 2>&1 || true

# Pretty permalinks need a rewrite block; Apache reads it from .htaccess.
if [ ! -f /var/www/html/.htaccess ]; then
	cat > /var/www/html/.htaccess <<'HT'
# BEGIN WordPress
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]
RewriteBase /
RewriteRule ^index\.php$ - [L]
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule . /index.php [L]
</IfModule>
# END WordPress
HT
fi

# Journal index page (posts page) used by the theme's blog layout.
WPQ="wp --path=/var/www/html --allow-root"
if ! $WPQ post list --post_type=page --name=journal --field=ID 2>/dev/null | grep -q '[0-9]'; then
	journal_id=$($WPQ post create --post_type=page --post_status=publish --post_title='مجله' --post_name=journal --porcelain)
	$WP option update page_for_posts "$journal_id" >/dev/null
fi

if ! $WP option get moon_sample_products_imported >/dev/null 2>&1; then
	log "seeding the 24 sample products"
	for start in 0 3 6 9 12 15 18 21; do
		$WP eval-file /moon-env/seed-products.php "$start" >/dev/null 2>&1 || true
	done
fi

$WP cache flush >/dev/null 2>&1 || true

log "ready"
