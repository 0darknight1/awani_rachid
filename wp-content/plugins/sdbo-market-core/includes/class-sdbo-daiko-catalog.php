<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Adds the full Daiko.ma-style Moroccan appliance & high-tech catalog to SDBO Market (sdbo-store-v2).
 * Idempotent: skips any SKU that already exists.
 */
class SDBO_Daiko_Catalog {
    public static function seed(): int {
        if (!class_exists('WooCommerce') || !function_exists('wc_get_product_id_by_sku')) {
            return 0;
        }

        $categories = [
            'Climatisation & Chauffage',
            'Machines à café',
            'Mobilité & High-Tech',
            'Maison & Aspirateurs',
            'Réfrigérateurs',
            'Congélateurs',
            'Cuisine',
            'Petit déjeuner',
            'Préparation culinaire',
        ];
        $catIds = [];
        foreach ($categories as $name) {
            $term = term_exists($name, 'product_cat');
            if ($term) {
                $catIds[$name] = (int) (is_array($term) ? $term['term_id'] : $term);
            } else {
                $created = wp_insert_term($name, 'product_cat');
                if (!is_wp_error($created)) {
                    $catIds[$name] = (int) $created['term_id'];
                }
            }
        }

        $waterImg = file_exists(SDBO_CORE_DIR . 'assets/images/daiko-water.jpg') ? 'daiko-water.jpg' : 'awani-fridge.png';

        $products = [
            // Climatisation & Chauffage
            ['Climatisation & Chauffage','SDBO-AC-12WIFI','SDBO Market · Climatiseur Split Mural Smart WiFi Inverter 12 000 BTU','SDBO Market','AC-12K-WIFI','12 000 BTU','daiko-ac.jpg',4299,3799,3590,2,14,true,true,'manufacturer',24,'Climatiseur split mural Smart WiFi Inverter 12 000 BTU chaud/froid, contrôle par application mobile et mode éco silencieux.','climatiseur clim inverter 12000 btu smart wifi froid chaud'],
            ['Climatisation & Chauffage','SDBO-AC-18GAIN','SDBO Market · Climatiseur Gainable Smart Inverter 18 000 BTU','SDBO Market','AC-18K-GAIN','18 000 BTU','daiko-ac.jpg',8990,null,7990,2,6,false,false,'manufacturer',24,'Climatiseur gainable encastrable Smart Inverter 18 000 BTU pour salon, bureau ou commerce.','climatiseur gainable inverter 18000 btu'],
            ['Climatisation & Chauffage','SDBO-AC-24GAIN','SDBO Market · Climatiseur Gainable Smart Inverter 24 000 BTU','SDBO Market','AC-24K-GAIN','24 000 BTU','daiko-ac.jpg',10990,null,9890,2,5,false,false,'manufacturer',24,'Climatiseur gainable Smart Inverter 24 000 BTU haute performance avec télécommande murale digitale.','climatiseur gainable inverter 24000 btu'],
            ['Climatisation & Chauffage','SDBO-AC-36GAIN','SDBO Market · Climatiseur Gainable Smart Inverter 36 000 BTU','SDBO Market','AC-36K-GAIN','36 000 BTU','daiko-ac.jpg',14490,null,12990,2,4,false,false,'manufacturer',24,'Climatiseur gainable Smart Inverter 36 000 BTU idéal grands espaces, villas et locaux professionnels.','climatiseur gainable inverter 36000 btu pro'],
            ['Climatisation & Chauffage','SDBO-HT-FB-GR','SDBO Market · Chauffage à Gaz Flamme Bleue 3 600 W Gris','SDBO Market','HT-FB3600-GR','3 600 W','daiko-heater.jpg',1199,999,890,3,18,true,true,'store',12,'Chauffage mobile à gaz Flamme Bleue 3 600 W finition gris anthracite avec sécurité ODS et roulettes pivotantes.','chauffage gaz flamme bleue 3600w gris hiver'],
            ['Climatisation & Chauffage','SDBO-HT-FB-BL','SDBO Market · Chauffage à Gaz Flamme Bleue 3 600 W Blanc','SDBO Market','HT-FB3600-BL','3 600 W','daiko-heater.jpg',1199,999,890,3,16,false,true,'store',12,'Chauffage mobile à gaz Flamme Bleue 3 600 W finition blanc épuré, allumage piézo et double sécurité.','chauffage gaz flamme bleue 3600w blanc'],
            ['Climatisation & Chauffage','SDBO-HT-OIL11','SDBO Market · Chauffage Électrique Bain d’Huile Digital 11 Éléments','SDBO Market','HT-OIL11-DIG','11 éléments','daiko-heater.jpg',999,null,850,3,15,false,false,'store',12,'Radiateur électrique bain d’huile digital 11 éléments avec thermostat programmable, écran LED et télécommande.','chauffage electrique bain huile digital radiateur'],
            ['Climatisation & Chauffage','SDBO-CE-6L','SDBO Market · Chauffe-Eau à Gaz 6 L Allumage Automatique','SDBO Market','CE-GAZ-6L','6 L / min','daiko-heater.jpg',1290,null,1120,3,12,false,false,'store',12,'Chauffe-eau à gaz instantané 6 L avec allumage électronique automatique et affichage digital de température.','chauffe eau gaz 6l salle de bain'],
            ['Climatisation & Chauffage','SDBO-COOL-40L','SDBO Market · Ventilateur Air Cooler 3 en 1 · 40 L avec Télécommande','SDBO Market','COOL-40L-3IN1','40 L','daiko-ac.jpg',1649,null,1450,2,11,false,false,'store',12,'Rafraîchisseur d’air 3 en 1 (ventilateur, humidificateur, rafraîchisseur) grand réservoir 40 L avec télécommande.','ventilateur air cooler 40l rafraichisseur'],

            // Machines à café
            ['Machines à café','SDBO-CF-19N','SDBO Market · Machine à Café Automatique Digitale 19 Bars Noir','SDBO Market','CF-19B-NOIR','19 bars','daiko-coffee.jpg',2999,2599,2390,2,12,true,true,'store',12,'Machine à café expresso automatique digitale 19 bars finition noir mat avec buse mousseur à lait inox.','machine a cafe expresso 19 bars noir cappuccino'],
            ['Machines à café','SDBO-CF-19S','SDBO Market · Machine à Café Automatique Digitale 19 Bars Silver','SDBO Market','CF-19B-SLV','19 bars','daiko-coffee.jpg',3299,null,2890,2,10,false,false,'store',12,'Machine à café expresso automatique digitale 19 bars inox brossé silver avec mousseur à lait professionnel.','machine a cafe expresso 19 bars silver inox'],
            ['Machines à café','SDBO-CF-CAPN','SDBO Market · Machine à Café Digitale Cappuccino 19 Bars Noir','SDBO Market','CF-CAP-NOIR','19 bars · Réservoir lait','daiko-coffee.jpg',3799,null,3390,2,8,true,false,'store',12,'Machine à café Cappuccino 19 bars avec réservoir à lait intégré amovible et écran tactile 1 touche.','machine a cafe cappuccino 19 bars reservoir lait noir'],
            ['Machines à café','SDBO-CF-CAPS','SDBO Market · Machine à Café Digitale Cappuccino 19 Bars Silver','SDBO Market','CF-CAP-SLV','19 bars · Réservoir lait','daiko-coffee.jpg',3999,null,3590,2,7,false,false,'store',12,'Machine à café Cappuccino 19 bars finition inox silver avec réservoir à lait amovible et programme latte/cappuccino.','machine a cafe cappuccino 19 bars silver'],
            ['Machines à café','SDBO-CF-5IN1','SDBO Market · Machine à Café Multi-Capsules Système 5 en 1 Noir','SDBO Market','CF-5IN1-BLK','5 en 1 · 19 bars','daiko-coffee.jpg',1199,null,1020,3,20,true,false,'store',12,'Machine à café compacte système 5 en 1 compatible capsules Nespresso, Dolce Gusto, ESE et café moulu.','machine a cafe capsules 5 en 1 nespresso dolce gusto'],

            // Mobilité & High-Tech
            ['Mobilité & High-Tech','SDBO-SC-MOVE','SDBO Market · Trottinette Électrique Pliable Noir Move','SDBO Market','SC-MOVE-350','350 W · 25 km/h','daiko-scooter.jpg',2990,2390,2190,2,10,true,true,'store',12,'Trottinette électrique pliable urbaine châssis aluminium, moteur 350 W, frein à disque et connexion appli Bluetooth.','trottinette electrique pliable scooter move noir'],
            ['Mobilité & High-Tech','SDBO-SC-ULTRA','SDBO Market · Trottinette Électrique Pliable Noir Ultra','SDBO Market','SC-ULTRA-500','500 W · Longue autonomie','daiko-scooter.jpg',4990,4499,4190,2,6,true,true,'store',12,'Trottinette électrique pliable Ultra haute puissance 500 W, pneus renforcés 10 pouces et autonomie étendue jusqu’à 45 km.','trottinette electrique pliable ultra 500w'],
            ['Mobilité & High-Tech','SDBO-EB-730N','SDBO Market · Écouteurs Sans Fil Bluetooth Noir Move 730','SDBO Market','EB-730-BLK','Bluetooth 5.3','daiko-earbuds.jpg',149,119,89,5,35,false,true,'store',6,'Écouteurs sans fil Bluetooth 5.3 noir mat avec boîtier de charge rapide USB-C et réduction de bruit d’appel.','ecouteurs sans fil bluetooth move 730 noir'],
            ['Mobilité & High-Tech','SDBO-EB-710B','SDBO Market · Écouteurs Sans Fil Bluetooth Blanc Flow 710','SDBO Market','EB-710-WHT','Bluetooth 5.3','daiko-earbuds.jpg',129,99,75,5,40,false,true,'store',6,'Écouteurs sans fil Bluetooth légers et ergonomiques avec autonomie 20 h et commandes tactiles.','ecouteurs sans fil bluetooth flow 710 blanc'],

            // Maison & Aspirateurs
            ['Maison & Aspirateurs','SDBO-VAC-600','SDBO Market · Aspirateur Balai avec Fil 600 W (Cordon 5 m)','SDBO Market','VAC-600W','600 W · HEPA','daiko-vacuum.jpg',549,null,460,3,22,true,false,'store',12,'Aspirateur balai 2 en 1 (balai + aspirateur à main) 600 W, filtre HEPA lavable et cordon long 5 mètres.','aspirateur balai 600w maison nettoyage'],
            ['Maison & Aspirateurs','SDBO-VAC-PRO','SDBO Market · Aspirateur Balai Sans Fil Cyclonique Pro','SDBO Market','VAC-PRO-WL','Sans fil · 45 min','daiko-vacuum.jpg',1599,1299,1150,2,12,false,true,'store',12,'Aspirateur balai sans fil cyclonique haute aspiration avec brosse motorisée LED et batterie lithium amovible.','aspirateur balai sans fil cyclonique pro'],
            ['Maison & Aspirateurs','SDBO-WAT-4ST','SDBO Market · Distributeur d’Eau Inox avec Filtre Osmose Inversée 4 Étapes','SDBO Market','WAT-RO4-INOX','Chaud / Froid · 4 étapes','' . $waterImg,2299,null,1990,2,9,true,false,'store',12,'Fontaine distributeur d’eau chaude et froide en inox avec système de filtration par osmose inversée 4 étapes.','distributeur eau fontaine inox filtre osmose'],

            // Cuisine & Froid Grand Volume
            ['Préparation culinaire','SDBO-AF-8L','SDBO Market · Friteuse Sans Huile Airfryer XL Digitale 8 L','SDBO Market','AF-8L-DIG','8 L · 1 800 W','daiko-airfryer.jpg',899,649,560,3,25,true,true,'store',12,'Friteuse sans huile Airfryer XL 8 L avec écran tactile digital, 8 programmes automatiques et panier antiadhésif.','airfryer friteuse sans huile 8l cuisine'],
            ['Réfrigérateurs','SDBO-FR-527','SDBO Market · Réfrigérateur Double Porte No Frost Inverter 527 L Inox','SDBO Market','FR-527-NF','527 L · No Frost','awani-fridge.png',6990,null,6290,2,7,true,false,'manufacturer',24,'Réfrigérateur double porte grande capacité 527 L No Frost compresseur Inverter, finition inox anti-traces.','refrigerateur double porte no frost inverter 527l frigo tlaja'],
            ['Réfrigérateurs','SDBO-FR-436SBS','SDBO Market · Réfrigérateur Side by Side No Frost Inverter 436 L','SDBO Market','FR-436-SBS','436 L · Side by Side','awani-fridge.png',8490,7490,6990,2,6,true,true,'manufacturer',24,'Réfrigérateur américain Side by Side 436 L No Frost Inverter avec contrôle digital en façade et éclairage LED.','refrigerateur side by side americain no frost 436l frigo tlaja'],
            ['Congélateurs','SDBO-FZ-225V','SDBO Market · Congélateur Vertical 225 L Inox','SDBO Market','FZ-225V-INOX','225 L · Vertical','awani-freezer.png',4299,null,3850,2,8,false,false,'manufacturer',24,'Congélateur vertical armoire 225 L finition inox avec tiroirs transparents grande capacité et congélation rapide.','congelateur vertical 225l inox armoire'],
            ['Congélateurs','SDBO-FZ-135NF','SDBO Market · Congélateur Vertical No Frost 135 L Inox','SDBO Market','FZ-135-NF','135 L · No Frost','awani-freezer.png',3299,null,2950,2,10,false,false,'manufacturer',24,'Congélateur vertical compact 135 L technologie No Frost sans givre, idéal cuisine moderne.','congelateur vertical no frost 135l inox'],
        ];

        $imgCache = [];
        $added = 0;
        foreach ($products as $item) {
            list($cat, $sku, $name, $brand, $model, $cap, $imgFile, $retail, $sale, $wsPrice, $wsMin, $stock, $featured, $bf, $wKind, $wMonths, $desc, $aliases) = $item;

            if (wc_get_product_id_by_sku($sku)) {
                continue;
            }

            if (!isset($imgCache[$imgFile])) {
                $imgCache[$imgFile] = self::upload_image($imgFile);
            }

            $product = new WC_Product_Simple();
            $product->set_name($name);
            $product->set_sku($sku);
            $product->set_status('publish');
            $product->set_catalog_visibility('visible');
            $product->set_description($desc);
            $product->set_short_description($desc);
            $product->set_regular_price((string) $retail);
            if ($sale !== null && $sale > 0 && $sale < $retail) {
                $product->set_sale_price((string) $sale);
            }
            $product->set_manage_stock(true);
            $product->set_stock_quantity($stock);
            $product->set_stock_status('instock');
            $product->set_featured($featured);
            if (!empty($catIds[$cat])) {
                $product->set_category_ids([$catIds[$cat]]);
            }
            if (!empty($imgCache[$imgFile])) {
                $product->set_image_id($imgCache[$imgFile]);
            }

            $pid = $product->save();
            if ($pid) {
                update_post_meta($pid, '_sdbo_brand', $brand);
                update_post_meta($pid, '_sdbo_model', $model);
                update_post_meta($pid, '_sdbo_capacity', $cap);
                update_post_meta($pid, '_sdbo_wholesale_price', $wsPrice);
                update_post_meta($pid, '_sdbo_wholesale_min', $wsMin);
                update_post_meta($pid, '_sdbo_warranty_kind', $wKind);
                update_post_meta($pid, '_sdbo_warranty_months', $wMonths);
                update_post_meta($pid, '_sdbo_black_friday', $bf ? 'yes' : 'no');
                update_post_meta($pid, '_sdbo_search_aliases', $aliases);
                $added++;
            }
        }
        return $added;
    }

    private static function upload_image(string $filename): int {
        $existing = get_posts([
            'post_type'   => 'attachment',
            'meta_key'    => '_sdbo_seed_image',
            'meta_value'  => $filename,
            'numberposts' => 1,
            'fields'      => 'ids',
        ]);
        if (!empty($existing)) {
            return (int) $existing[0];
        }
        $src = SDBO_CORE_DIR . 'assets/images/' . $filename;
        if (!file_exists($src)) {
            return 0;
        }
        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';

        $upload = wp_upload_bits($filename, null, file_get_contents($src));
        if (!empty($upload['error'])) {
            return 0;
        }
        $filetype = wp_check_filetype($upload['file'], null);
        $attach_id = wp_insert_attachment([
            'post_mime_type' => $filetype['type'] ?: 'image/jpeg',
            'post_title'     => pathinfo($filename, PATHINFO_FILENAME),
            'post_content'   => '',
            'post_status'    => 'inherit',
        ], $upload['file']);
        if (is_wp_error($attach_id)) {
            return 0;
        }
        $meta = wp_generate_attachment_metadata($attach_id, $upload['file']);
        wp_update_attachment_metadata($attach_id, $meta);
        update_post_meta($attach_id, '_sdbo_seed_image', $filename);
        return (int) $attach_id;
    }
}
