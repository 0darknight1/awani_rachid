# SDBO Store v2 (WordPress + WooCommerce Docker Edition)

Complete Dockerized **WordPress + WooCommerce** e-commerce platform designed for Moroccan appliance, electronics, and home equipment retail & wholesale (**COD-only checkout**, custom `/administration/` back-office, 60-product catalog, Black Friday, wholesale quotes, warranties/SAV, smart FR/Darija search, and interactive assistant).

## Key Features
- **Custom Theme (`wp-content/themes/sdbo-store-v2`)**:
  - Clean responsive catalog layout with 2-column split hero carousel, category icon strip, featured & new-arrivals grids, promo banners, Care/SAV pillars, showroom section, and dark footer with Google Maps embed.
  - Sticky mobile header, slide-out cart drawer, floating mobile cart pill, product comparator, wishlist, and smart FR/Darija search + advisor widget.
- **Core Plugin (`wp-content/plugins/sdbo-market-core`)**:
  - Exclusive **Cash on Delivery (COD)** & retail guest checkout + 12 official Moroccan regions + configurable installation fee & store pickup label.
  - Standalone **Custom Admin Panel** at `/administration/` (dashboard KPIs, products & CSV export, categories, orders, customers + forgot-password/WhatsApp reset links, store branding/logo/showroom/Maps/SMTP settings, wholesale quotes, warranties/SAV, callbacks, trade-ins, shipping/COD, users).
  - Automated idempotent catalog seeder (60 products across 12 categories with retail, promo/Black Friday, and wholesale pricing).

## Quick Start (Local Docker)

1. Copy the environment template and set your passwords:
   ```bash
   cp .env.example .env
   ```
2. Start the stack (MariaDB 10.11 + WordPress PHP 8.3 Apache + automatic WooCommerce & catalog seeder):
   ```bash
   docker compose up -d
   ```
3. Open in your browser once `wp-setup` finishes:
   - **Storefront:** `http://localhost:8094`
   - **Admin Panel:** `http://localhost:8094/administration/`

## Project Structure
- `docker-compose.yml` — Local standalone Docker Compose stack (port `8094`)
- `vps-deploy/docker-compose.yml` — Production VPS Docker Compose stack (port `8082`)
- `wp-setup/setup.sh` — Idempotent WP-CLI bootstrapper (WordPress, WooCommerce, theme, plugin, pages, COD, Moroccan regions, and catalog)
- `wp-content/themes/sdbo-store-v2/` — Custom WooCommerce storefront theme
- `wp-content/plugins/sdbo-market-core/` — Core commerce workflows, custom admin panel, and product seeders
