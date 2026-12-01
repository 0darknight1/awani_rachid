#!/bin/sh
set -e

WP="wp --path=/var/www/html"
DB_HOST=$(echo "${WORDPRESS_DB_HOST}" | cut -d: -f1)

echo "[sdbo-store-v2] Waiting for wp-config.php..."
i=0
while [ ! -f /var/www/html/wp-config.php ] && [ $i -lt 60 ]; do
  i=$((i + 1))
  sleep 2
done

echo "[sdbo-store-v2] Waiting for MariaDB (${DB_HOST})..."
i=0
until php -r 'exit(@mysqli_connect(explode(":", getenv("WORDPRESS_DB_HOST"))[0], getenv("WORDPRESS_DB_USER"), getenv("WORDPRESS_DB_PASSWORD"), getenv("WORDPRESS_DB_NAME")) ? 0 : 1);' >/dev/null 2>&1; do
  i=$((i + 1))
  if [ $i -gt 45 ]; then
    echo "[sdbo-store-v2] ERROR: Database not reachable."
    exit 1
  fi
  sleep 2
done

if ! $WP core is-installed >/dev/null 2>&1; then
  echo "[sdbo-store-v2] Installing WordPress (SDBO Market) at ${WP_URL}..."
  $WP core install \
    --url="${WP_URL}" \
    --title="${WP_TITLE:-SDBO Market}" \
    --admin_user="${WP_ADMIN_USER}" \
    --admin_password="${WP_ADMIN_PASSWORD}" \
    --admin_email="${WP_ADMIN_EMAIL}" \
    --skip-email

  $WP language core install fr_FR --activate || true
  $WP option update blogdescription "Électroménager, Image & Son · Maison & Cuisine au Maroc"
  $WP option update timezone_string "Africa/Casablanca"
  $WP option update date_format "d/m/Y"
  $WP option update time_format "H:i"
fi

$WP rewrite structure '/%postname%/' --hard || true
if [ ! -f /var/www/html/.htaccess ]; then
  cat << 'EOF' > /var/www/html/.htaccess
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
EOF
fi

if ! $WP plugin is-installed woocommerce >/dev/null 2>&1; then
  echo "[sdbo-store-v2] Installing WooCommerce..."
  $WP plugin install woocommerce --activate
else
  $WP plugin activate woocommerce || true
fi
$WP language plugin install woocommerce fr_FR || true

echo "[sdbo-store-v2] Activating sdbo-store-v2 theme and sdbo-market-core plugin..."
$WP theme activate sdbo-store-v2
$WP plugin activate sdbo-market-core

echo "[sdbo-store-v2] Seeding SDBO Market catalog, pages, COD, regions, and settings..."
$WP eval 'if (class_exists("SDBO_Seeder")) { SDBO_Seeder::run(); }'
$WP option update woocommerce_coming_soon no
$WP option update woocommerce_store_pages_only no
$WP option update woocommerce_registration_generate_password no
$WP rewrite flush --hard || true

echo "[sdbo-store-v2] Done! Open ${WP_URL}"
