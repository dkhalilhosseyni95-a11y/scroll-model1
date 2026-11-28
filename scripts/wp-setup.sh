#!/bin/sh
# NETELEC SHOP — idempotent WordPress/WooCommerce provisioner.
#
# Runs once per stack start (compose service `wpcli`, exits when done). Everything
# here is safe to re-run: installs are guarded, the catalog importer only runs
# when the catalog is missing, and no existing product/order/customer data is
# ever deleted.
set -eu

cd /var/www/html
WP="wp --allow-root --path=/var/www/html"

SITE_URL="${NETELEC_SITE_URL:-http://localhost:3000}"
ADMIN_USER="${NETELEC_ADMIN_USER:-netelec}"
ADMIN_PASS="${NETELEC_ADMIN_PASSWORD:-netelec-dev-admin}"
ADMIN_EMAIL="${NETELEC_ADMIN_EMAIL:-admin@example.com}"

log() { printf '\n[netelec-setup] %s\n' "$*"; }

# ---------------------------------------------------------------- 1. wait for core
log "waiting for WordPress files"
i=0
while [ ! -f wp-includes/version.php ] || [ ! -f wp-config.php ]; do
  i=$((i + 1))
  if [ "$i" -gt 120 ]; then
    log "WordPress files did not appear"; exit 1
  fi
  sleep 2
done

log "waiting for database"
i=0
until $WP db query 'SELECT 1' >/dev/null 2>&1; do
  i=$((i + 1))
  if [ "$i" -gt 60 ]; then
    log "database unreachable"; exit 1
  fi
  sleep 2
done

# ------------------------------------------------------------ 2. install WordPress
if $WP core is-installed >/dev/null 2>&1; then
  log "WordPress already installed"
else
  log "installing WordPress at $SITE_URL"
  $WP core install \
    --url="$SITE_URL" \
    --title="NETELEC SHOP" \
    --admin_user="$ADMIN_USER" \
    --admin_password="$ADMIN_PASS" \
    --admin_email="$ADMIN_EMAIL" \
    --skip-email
fi

# Keep generated URLs pointing at the proxied dev origin (the storefront strips
# the origin from media URLs, so absolute links never leak into the browser).
$WP option update home "$SITE_URL" >/dev/null
$WP option update siteurl "$SITE_URL" >/dev/null
$WP option update blogdescription "تجهیزات تخصصی شبکه و الکترونیک" >/dev/null
$WP option update timezone_string "Asia/Tehran" >/dev/null
# Persian locale: the language pack makes WordPress itself RTL (is_rtl()) and
# gives the admin Persian labels. Best effort — the theme forces dir="rtl"
# from the locale, so a failed download does not break the storefront.
$WP language core install fa_IR --activate >/dev/null 2>&1 || $WP option update WPLANG "fa_IR" >/dev/null || true
$WP rewrite structure '/%postname%/' >/dev/null 2>&1 || true

# ------------------------------------------------------------- 3. WooCommerce
if $WP plugin is-installed woocommerce >/dev/null 2>&1; then
  log "WooCommerce present"
else
  log "installing WooCommerce"
  $WP plugin install woocommerce --activate
fi
$WP plugin activate woocommerce >/dev/null 2>&1 || true

# The owner's theme and importer, plus the REST bridge the storefront talks to.
$WP theme activate netelec >/dev/null 2>&1 || log "theme activation skipped"
$WP plugin activate netelec-shop-importer >/dev/null 2>&1 || log "shop importer activation skipped"
$WP plugin activate netelec-bridge >/dev/null 2>&1 || log "bridge activation skipped"

# Store contact details as published on netelecshop.ir/contact. These feed the
# storefront header/footer and the NETELEC theme options; the owner edits them in
# wp-admin > NETELEC panel.
$WP eval '
  $opts = (array) get_option( "netelec_settings", array() );
  $opts["phone"]         = "09030283376";
  $opts["footer_phone"]  = "09030283376";
  $opts["footer_email"]  = "sajjadgggg1387@gmail.ir";
  $opts["footer_address"] = "یزد";
  $opts["brand_name"]    = "نت‌الک شاپ";
  $opts["topbar_text"]   = "ارسال سریع به سراسر ایران · ضمانت اصالت کالا · مشاوره تخصصی خرید";
  update_option( "netelec_settings", $opts );
  update_option( "netelec_phone", "09030283376" );
  update_option( "netelec_email", "sajjadgggg1387@gmail.ir" );
' >/dev/null 2>&1 || log "theme options skipped"

# ------------------------------------------------------- 4. store configuration
log "configuring WooCommerce"
$WP option update woocommerce_store_address "یزد" >/dev/null
$WP option update woocommerce_store_city "یزد" >/dev/null
$WP option update woocommerce_default_country "IR:YAZ" >/dev/null
$WP option update woocommerce_currency "IRR" >/dev/null
$WP option update woocommerce_price_num_decimals "0" >/dev/null
$WP option update woocommerce_enable_reviews "yes" >/dev/null
$WP option update woocommerce_enable_review_rating "yes" >/dev/null
$WP option update woocommerce_review_rating_required "yes" >/dev/null
$WP option update woocommerce_calc_taxes "no" >/dev/null
$WP option update woocommerce_enable_guest_checkout "yes" >/dev/null
$WP option update woocommerce_enable_checkout_login_reminder "yes" >/dev/null
$WP option update woocommerce_cart_redirect_after_add "no" >/dev/null
$WP option update woocommerce_registration_generate_password "no" >/dev/null
$WP option update woocommerce_ship_to_countries "specific" >/dev/null
$WP option update woocommerce_specific_ship_to_countries '["IR"]' --format=json >/dev/null
# Direct bank transfer is the only gateway that needs no third-party credentials.
# The owner must connect their real gateway (e.g. WooCommerce PayPal Payments) for
# online payments; the storefront reads whatever gateways WooCommerce enables.
$WP option update woocommerce_bacs_settings '{"enabled":"yes","title":"پرداخت با انتقال بانکی","description":"پس از ثبت سفارش، اطلاعات پرداخت برای شما ارسال می‌شود.","instructions":"پس از ثبت سفارش، شماره سفارش خود را برای هماهنگی پرداخت با پشتیبانی در میان بگذارید."}' --format=json >/dev/null

# Shipping: one zone covering Iran with a flat rate that the owner must set.
$WP eval '
if ( ! class_exists( "WC_Shipping_Zones" ) ) { return; }
$zones = WC_Shipping_Zones::get_zones();
$found = null;
foreach ( $zones as $zone ) {
    if ( "ایران" === $zone["zone_name"] ) { $found = $zone["zone_id"]; }
}
if ( ! $found ) {
    $zone = new WC_Shipping_Zone();
    $zone->set_zone_name( "ایران" );
    $zone->add_location( "IR", "country" );
    $zone->save();
    $found = $zone->get_id();
}
$zone = new WC_Shipping_Zone( $found );
$methods = $zone->get_shipping_methods();
if ( empty( $methods ) ) {
    $zone->add_shipping_method( "flat_rate" );
    $methods = $zone->get_shipping_methods();
}
foreach ( $methods as $method ) {
    $option_key = $method->get_instance_option_key();
    $settings = (array) get_option( $option_key, array() );
    $settings["title"] = "ارسال به سراسر ایران";
    $settings["cost"]  = isset( $settings["cost"] ) && "" !== $settings["cost"] ? $settings["cost"] : "0";
    update_option( $option_key, $settings );
}
' >/dev/null 2>&1 || log "shipping zone setup skipped"

# --------------------------------------------------------------- 5. the catalog
PRODUCT_COUNT="$($WP post list --post_type=product --post_status=publish --format=count 2>/dev/null || echo 0)"
log "published products: $PRODUCT_COUNT"

if [ "$PRODUCT_COUNT" -lt 24 ]; then
  log "importing the NETELEC catalog (categories, attributes, brands, images, products)"
  $WP eval '
    if ( ! class_exists( "NETELEC_Shop_Importer" ) ) { echo "importer-missing\n"; return; }
    $importer = new NETELEC_Shop_Importer();
    $method = new ReflectionMethod( $importer, "run_import" );
    $method->setAccessible( true );
    $result = $method->invoke( $importer );
    if ( is_wp_error( $result ) ) {
        echo "IMPORT ERROR: " . $result->get_error_message() . "\n";
    } else {
        echo "imported: created={$result["created"]} updated={$result["updated"]} images={$result["images"]} children={$result["children"]}\n";
    }
  '
else
  log "catalog already present, skipping import"
fi

# ------------------------------------------------- 6. pages, posts, blog archive
log "seeding theme pages and articles"
$WP eval '
  if ( function_exists( "netelec_create_pages" ) ) { netelec_create_pages(); }
  if ( function_exists( "netelec_seed_demo_posts" ) ) { netelec_seed_demo_posts(); }
  $shop = get_page_by_path( "shop" );
  if ( ! $shop && function_exists( "wc_get_page_id" ) ) { $shop = get_post( wc_get_page_id( "shop" ) ); }
  echo "pages-ready\n";
' || log "page seeding skipped"

# WooCommerce needs its own pages (shop/cart/checkout/my-account) to exist.
$WP wc --user="$ADMIN_USER" tool run install_pages >/dev/null 2>&1 || \
  $WP eval 'if ( class_exists( "WC_Install" ) ) { WC_Install::create_pages(); }' >/dev/null 2>&1 || true

# The storefront links to a contact page and a shopping guide; make sure the
# contact page exists even on a fresh database.
$WP eval '
  if ( ! get_page_by_path( "contact" ) ) {
    wp_insert_post( array(
      "post_type" => "page", "post_status" => "publish",
      "post_title" => "تماس با ما", "post_name" => "contact",
      "post_content" => "<p>برای مشاوره خرید، استعلام قیمت و پیگیری سفارش با ما در تماس باشید.</p>",
    ) );
  }
' >/dev/null 2>&1 || true

# Content pages the storefront links to. Everything here stays editable in
# wp-admin > Pages. No business policy, address or guarantee is invented: pages
# that depend on the owner'"'"'s own terms say so explicitly.
log "creating storefront content pages"
$WP eval '
  $pages = array();

  $pages["faq"] = array(
    "title" => "پرسش‌های متداول",
    "content" => "<p>پاسخ کوتاه به پرسش‌هایی که بیشتر از ما پرسیده می‌شود. اگر پاسخ خود را پیدا نکردید، از صفحه تماس با ما پیام بگذارید.</p>
      <details><summary>چرا قیمت برخی کالاها «استعلامی» است؟</summary><p>قیمت برخی اقلام تخصصی به نرخ ارز، سری ساخت و شرایط تأمین وابسته است. برای این کالاها قیمت و موجودی پس از ثبت درخواست استعلام، به‌صورت دقیق اعلام می‌شود.</p></details>
      <details><summary>چطور مدل درست سوئیچ یا اکسس‌پوینت را انتخاب کنم؟</summary><p>تعداد پورت و کاربران، سرعت پورت‌ها و uplink، نیاز به PoE و توان کل، و قابلیت مدیریت از معیارهای اصلی انتخاب هستند. مشخصات فنی هر کالا در صفحه محصول و در ووکامرس ثبت شده است.</p></details>
      <details><summary>PoE دقیقاً چه کاری انجام می‌دهد؟</summary><p>PoE برق و داده را روی یک کابل شبکه منتقل می‌کند تا اکسس‌پوینت یا دوربین بدون آداپتور جداگانه تغذیه شود. هنگام خرید، بودجه توان کل سوئیچ را بررسی کنید، نه فقط توان هر پورت.</p></details>
      <details><summary>سفارش من چه زمانی ارسال می‌شود؟</summary><p>زمان آماده‌سازی و تحویل به روش ارسال و موجودی کالا بستگی دارد و در مرحله تسویه حساب و در پیگیری سفارش اعلام می‌شود.</p></details>
      <details><summary>گارانتی محصولات چگونه است؟</summary><p>مدت و شرایط گارانتی هر کالا مطابق برچسب و فاکتور فروشنده است. برای جزئیات هر مدل، پیش از خرید از پشتیبانی سؤال کنید.</p></details>
      <details><summary>امکان بازگشت کالا وجود دارد؟</summary><p>شرایط بازگشت کالا در صفحه «شرایط بازگشت کالا» آمده است. برای هماهنگی، شماره سفارش خود را به پشتیبانی اعلام کنید.</p></details>",
  );

  $pages["shopping-guide"] = array(
    "title" => "راهنمای خرید تجهیزات شبکه از نت‌الک شاپ",
    "content" => "<p>برای راه‌اندازی یا توسعه یک شبکه پایدار، انتخاب تجهیزات باید بر اساس نوع کاربری، تعداد کاربران، سرعت موردنیاز و زیرساخت موجود انجام شود. در نت‌الک شاپ می‌توانید گروه‌های اصلی تجهیزات شبکه را با مشخصات فنی دقیق بررسی و مقایسه کنید.</p>
      <h2>تجهیزات اکتیو شبکه</h2>
      <p>روتر و مودم، سوئیچ و اکسس‌پوینت لایه فعال شبکه را می‌سازند. در انتخاب سوئیچ، تعداد و سرعت پورت‌ها، پشتیبانی PoE، ظرفیت سوئیچینگ و امکان مدیریت (VLAN) را بررسی کنید. برای اکسس‌پوینت، استاندارد وای‌فای و تراکم کاربران مهم است.</p>
      <h2>تجهیزات پسیو شبکه</h2>
      <p>کابل، سوکت، کیستون، پچ‌پنل و رک، زیرساخت فیزیکی شبکه هستند. رده کابل (Cat5e یا Cat6)، جنس هادی، نوع شیلد و طول مسیر را با نیاز پروژه تطبیق دهید. کیفیت اجرا و سوکت‌زنی به اندازه کیفیت کابل اهمیت دارد.</p>
      <h2>تجهیزات فیبر نوری</h2>
      <p>برای مسیرهای طولانی و پهنای باند بالا، فیبر نوری انتخاب اصلی است. نوع فیبر (Single Mode یا Multi Mode)، نوع کانکتور (LC یا SC) و ماژول سازگار با پورت سوئیچ را حتماً بررسی کنید.</p>
      <h2>دوربین مداربسته</h2>
      <p>دوربین تحت شبکه با دستگاه ضبط NVR یا DVR کار می‌کند. وضوح تصویر، دید در شب، پشتیبانی PoE و ظرفیت ذخیره‌سازی متناسب با تعداد کانال و مدت نگهداری تصاویر از معیارهای انتخاب هستند.</p>
      <h2>امنیت و مدیریت شبکه</h2>
      <p>فایروال سخت‌افزاری و گیت‌وی امن، کنترل ترافیک و دسترسی را ممکن می‌کنند. تعداد کاربران همزمان، توان پردازشی و امکانات VPN از عوامل مهم انتخاب هستند.</p>
      <h2>ابزار نصب و تست</h2>
      <p>تستر کابل، توان‌سنج نوری و ابزار سوکت‌زنی، کیفیت اجرای شبکه را تضمین می‌کنند. برای پروژه‌های فیبر نوری، توان‌سنج نوری و منبع نور ابزار ضروری هستند.</p>
      <p>برای انتخاب نهایی، مشخصات فنی هر محصول را در صفحه همان کالا ببینید و در صورت نیاز از مشاوره تخصصی ما استفاده کنید.</p>",
  );

  $pages["shipping"] = array(
    "title" => "شیوه‌های ارسال",
    "content" => "<p>ارسال سفارش‌ها به سراسر ایران انجام می‌شود. روش ارسال، هزینه و زمان تحویل در مرحله تسویه حساب بر اساس نشانی شما نمایش داده می‌شود و پس از ثبت سفارش در حساب کاربری قابل پیگیری است.</p>
      <p>هزینه و زمان ارسال در ووکامرس تنظیم می‌شود؛ برای شرایط دقیق ارسال ویژه یا محموله‌های سنگین، پیش از ثبت سفارش با پشتیبانی هماهنگ کنید.</p>",
  );

  $pages["returns"] = array(
    "title" => "شرایط بازگشت کالا",
    "content" => "<p>شرایط بازگشت و تعویض کالا تابع قوانین فروشگاه و وضعیت کالا است. برای ثبت درخواست بازگشت، شماره سفارش و علت را به پشتیبانی اعلام کنید تا روند بررسی آغاز شود.</p>
      <p>این متن باید توسط مدیر فروشگاه با شرایط رسمی و تأییدشده تکمیل شود؛ در وردپرس > برگه‌ها قابل ویرایش است.</p>",
  );

  $pages["warranty"] = array(
    "title" => "گارانتی و خدمات پس از فروش",
    "content" => "<p>مدت و شرایط گارانتی هر کالا مطابق برچسب و فاکتور فروشنده درج می‌شود. برای اطلاع از گارانتی یک مدل مشخص، پیش از خرید با پشتیبانی تماس بگیرید.</p>
      <p>خدمات پس از فروش و پیگیری گارانتی از طریق پشتیبانی فروشگاه انجام می‌شود.</p>",
  );

  foreach ( $pages as $slug => $page ) {
    if ( get_page_by_path( $slug ) ) { continue; }
    wp_insert_post( array(
      "post_type"    => "page",
      "post_status"  => "publish",
      "post_title"   => $page["title"],
      "post_name"    => $slug,
      "post_content" => $page["content"],
    ) );
  }
' >/dev/null 2>&1 || log "content page seeding skipped"

# Permalinks last: product/category slugs are stable after the import.
$WP rewrite flush --hard >/dev/null 2>&1 || true

# ------------------------------------------------------------ 7. file ownership
chown -R www-data:www-data /var/www/html/wp-content/uploads 2>/dev/null || true
chown www-data:www-data /var/www/html/wp-content 2>/dev/null || true
chmod -R 775 /var/www/html/wp-content/uploads 2>/dev/null || true

log "done — products: $($WP post list --post_type=product --post_status=publish --format=count 2>/dev/null || echo '?')"
