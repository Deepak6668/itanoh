<?php

if (!function_exists('itanoh_ensure_marketplace_schema')) {
    function itanoh_ensure_marketplace_schema()
    {
        $db = db_connect();
        $fields = $db->getFieldNames('product');

        if (!in_array('seller_id', $fields, true)) {
            $db->query("ALTER TABLE `product` ADD COLUMN `seller_id` INT(11) NOT NULL DEFAULT 0 AFTER `id`");
            $fields[] = 'seller_id';
        }
        if (!in_array('seller_type', $fields, true)) {
            $db->query("ALTER TABLE `product` ADD COLUMN `seller_type` VARCHAR(20) NOT NULL DEFAULT 'admin' AFTER `seller_id`");
            $fields[] = 'seller_type';
        }
        if (!in_array('approval_status', $fields, true)) {
            $db->query("ALTER TABLE `product` ADD COLUMN `approval_status` VARCHAR(20) NOT NULL DEFAULT 'approved' AFTER `status`");
        }

        $db->query("UPDATE `product` SET `seller_id` = 0 WHERE `seller_id` IS NULL");
        $db->query("UPDATE `product` SET `seller_type` = 'admin' WHERE `seller_type` IS NULL OR `seller_type` = ''");
        $db->query("UPDATE `product` SET `approval_status` = 'approved' WHERE `approval_status` IS NULL OR `approval_status` = ''");
    }
}

if (!function_exists('itanoh_product_unit_price')) {
    function itanoh_product_unit_price($product)
    {
        $discount = isset($product->discounted_price) ? (float) $product->discounted_price : 0;
        if ($discount > 0) {
            return $discount;
        }

        return (float) $product->price;
    }
}

if (!function_exists('itanoh_shipping_row_amount')) {
    function itanoh_shipping_row_amount($row)
    {
        if (!$row) {
            return null;
        }
        if (isset($row->free_shipping) && (string) $row->free_shipping === '1') {
            return 0.0;
        }
        if (isset($row->amount) && $row->amount !== null && $row->amount !== '') {
            return (float) $row->amount;
        }
        if (isset($row->cost) && $row->cost !== null && $row->cost !== '') {
            return (float) $row->cost;
        }

        return null;
    }
}

if (!function_exists('itanoh_lookup_shipping_amount')) {
    function itanoh_lookup_shipping_amount($countryId, $categoryId, $productId)
    {
        $db = db_connect();
        $countryId = (int) $countryId;
        $categoryId = (int) $categoryId;
        $productId = (int) $productId;

        $find = static function ($sql) use ($db) {
            $query = $db->query($sql);
            if ($query && $query->getNumRows() > 0) {
                return itanoh_shipping_row_amount($query->getRow());
            }

            return null;
        };

        if ($countryId > 0 && $productId > 0) {
            $amount = $find("SELECT * FROM shipping WHERE country_id='" . $countryId . "' AND product_id='" . $productId . "' AND status='1' ORDER BY id DESC LIMIT 1");
            if ($amount !== null) {
                return $amount;
            }
        }

        if ($countryId > 0 && $categoryId > 0) {
            $amount = $find("SELECT * FROM shipping WHERE country_id='" . $countryId . "' AND category_id='" . $categoryId . "' AND (product_id='0' OR product_id='' OR product_id IS NULL) AND status='1' ORDER BY id DESC LIMIT 1");
            if ($amount !== null) {
                return $amount;
            }
        }

        if ($countryId > 0) {
            $amount = $find("SELECT * FROM shipping WHERE country_id='" . $countryId . "' AND (category_id='0' OR category_id='' OR category_id IS NULL) AND (product_id='0' OR product_id='' OR product_id IS NULL) AND status='1' ORDER BY id DESC LIMIT 1");
            if ($amount !== null) {
                return $amount;
            }
        }

        $amount = $find("SELECT * FROM shipping WHERE country_id='0' AND (category_id='0' OR category_id='' OR category_id IS NULL) AND (product_id='0' OR product_id='' OR product_id IS NULL) AND status='1' ORDER BY id DESC LIMIT 1");

        return $amount === null ? 0.0 : $amount;
    }
}

if (!function_exists('itanoh_cart_shipping_amount')) {
    function itanoh_cart_shipping_amount($userId, $countryId)
    {
        $db = db_connect();
        $userId = (int) $userId;
        $query = $db->query("SELECT cart.product_id, product.cat_id FROM cart INNER JOIN product ON product.id = cart.product_id WHERE cart.user_id='" . $userId . "' AND cart.status='0' AND product.status='1'");
        $items = $query ? $query->getResult() : [];
        $max = 0.0;

        foreach ($items as $item) {
            $amount = (float) itanoh_lookup_shipping_amount($countryId, (int) $item->cat_id, (int) $item->product_id);
            if ($amount > $max) {
                $max = $amount;
            }
        }

        return $max;
    }
}

if (!function_exists('itanoh_cart_subtotal')) {
    function itanoh_cart_subtotal($userId)
    {
        $db = db_connect();
        $userId = (int) $userId;
        $query = $db->query("SELECT cart.quantity, cart.price, product.price, product.discounted_price FROM cart INNER JOIN product ON product.id = cart.product_id WHERE cart.user_id='" . $userId . "' AND cart.status='0' AND product.status='1'");
        $items = $query ? $query->getResult() : [];
        $total = 0.0;

        foreach ($items as $item) {
            $unit = itanoh_product_unit_price($item);
            if ($unit <= 0 && isset($item->price)) {
                $unit = (float) $item->price;
            }
            $total += $unit * max(1, (int) $item->quantity);
        }

        return round($total, 2);
    }
}

if (!function_exists('itanoh_refresh_cart_prices')) {
    function itanoh_refresh_cart_prices($userId)
    {
        $db = db_connect();
        $userId = (int) $userId;
        $query = $db->query("SELECT cart.id, cart.quantity, product.price, product.discounted_price, product.quantity AS stock FROM cart INNER JOIN product ON product.id = cart.product_id WHERE cart.user_id='" . $userId . "' AND cart.status='0' AND product.status='1'");
        $items = $query ? $query->getResult() : [];

        foreach ($items as $item) {
            $unit = itanoh_product_unit_price($item);
            $qty = max(1, (int) $item->quantity);
            $stock = (int) $item->stock;
            if ($stock > 0 && $qty > $stock) {
                $qty = $stock;
            }
            $total = round($unit * $qty, 2);
            $db->query("UPDATE cart SET quantity='" . $qty . "', price='" . $unit . "', total_price='" . $total . "' WHERE id='" . (int) $item->id . "'");
        }
    }
}

if (!function_exists('itanoh_ensure_order_notify_schema')) {
    function itanoh_ensure_order_notify_schema()
    {
        try {
            $db = db_connect();
            $fields = $db->getFieldNames('customer_order');
            if (!in_array('notify_sent', $fields, true)) {
                $db->query("ALTER TABLE `customer_order` ADD COLUMN `notify_sent` TINYINT(1) NOT NULL DEFAULT 0");
            }
        } catch (\Throwable $e) {
            log_message('error', 'Order notify schema: ' . $e->getMessage());
        }
    }
}

if (!function_exists('itanoh_admin_email')) {
    function itanoh_admin_email()
    {
        $db = db_connect();
        $row = $db->query("SELECT email FROM users WHERE username='adminpanel' LIMIT 1")->getRow();
        if ($row && !empty($row->email)) {
            return trim((string) $row->email);
        }

        $from = trim((string) env('email.fromEmail'));
        return $from !== '' ? $from : '';
    }
}

if (!function_exists('itanoh_product_seller_contact')) {
    function itanoh_product_seller_contact($product)
    {
        $sellerType = isset($product->seller_type) ? strtolower(trim((string) $product->seller_type)) : 'admin';
        $sellerId = isset($product->seller_id) ? (int) $product->seller_id : 0;

        if ($sellerType === 'user' && $sellerId > 0) {
            $db = db_connect();
            $user = $db->query("SELECT user_id, name, email FROM users WHERE user_id='" . $sellerId . "' LIMIT 1")->getRow();
            if ($user && !empty($user->email)) {
                return [
                    'type' => 'user',
                    'id' => $sellerId,
                    'name' => !empty($user->name) ? $user->name : 'Vendeur',
                    'email' => trim((string) $user->email),
                ];
            }
        }

        return [
            'type' => 'admin',
            'id' => 0,
            'name' => 'ITANOH',
            'email' => itanoh_admin_email(),
        ];
    }
}

if (!function_exists('itanoh_order_items_with_products')) {
    function itanoh_order_items_with_products($orderId)
    {
        $db = db_connect();
        itanoh_ensure_marketplace_schema();
        $orderId = (int) $orderId;
        $query = $db->query("SELECT customer_order_item.product_id, customer_order_item.quantity, customer_order_item.price, product.title, product.pro_img, product.seller_id, product.seller_type FROM customer_order_item LEFT JOIN product ON product.id = customer_order_item.product_id WHERE customer_order_item.order_id='" . $orderId . "'");

        return $query ? $query->getResult() : [];
    }
}

if (!function_exists('itanoh_ensure_order_date_schema')) {
    function itanoh_ensure_order_date_schema()
    {
        try {
            $db = db_connect();
            $fields = $db->getFieldNames('customer_order');
            if (!in_array('placed_at', $fields, true)) {
                $db->query("ALTER TABLE `customer_order` ADD COLUMN `placed_at` DATETIME NULL DEFAULT NULL AFTER `transaction_id`");
                $db->query("UPDATE `customer_order` SET `placed_at` = `created_at` WHERE (`placed_at` IS NULL OR `placed_at` = '0000-00-00 00:00:00') AND `created_at` IS NOT NULL AND `created_at` <> '0000-00-00 00:00:00'");
            }
        } catch (\Throwable $e) {
            log_message('error', 'Order date schema: ' . $e->getMessage());
        }
    }
}

if (!function_exists('itanoh_order_datetime')) {
    function itanoh_order_datetime($order)
    {
        if (!empty($order->placed_at) && $order->placed_at !== '0000-00-00 00:00:00') {
            return (string) $order->placed_at;
        }
        if (!empty($order->created_at) && $order->created_at !== '0000-00-00 00:00:00') {
            return (string) $order->created_at;
        }

        return '';
    }
}

if (!function_exists('itanoh_format_order_date')) {
    function itanoh_format_order_date($order, $locale = 'fr')
    {
        $raw = itanoh_order_datetime($order);
        if ($raw === '') {
            return '—';
        }
        $ts = strtotime($raw);
        if (!$ts) {
            return $raw;
        }
        if ($locale === 'fr') {
            $months = [1 => 'janv.', 2 => 'févr.', 3 => 'mars', 4 => 'avr.', 5 => 'mai', 6 => 'juin', 7 => 'juil.', 8 => 'août', 9 => 'sept.', 10 => 'oct.', 11 => 'nov.', 12 => 'déc.'];
            return date('d', $ts) . ' ' . $months[(int) date('n', $ts)] . ' ' . date('Y', $ts) . ', ' . date('H:i', $ts);
        }

        return date('d M Y, h:i A', $ts);
    }
}

if (!function_exists('itanoh_order_location')) {
    function itanoh_order_location($order)
    {
        $db = db_connect();
        $countryId = (int) ($order->country ?? 0);
        $stateId = (int) ($order->state ?? 0);
        $cityId = (int) ($order->city ?? 0);
        $country = $countryId > 0 ? '' : trim((string) ($order->country ?? ''));
        $state = $stateId > 0 ? '' : trim((string) ($order->state ?? ''));
        $city = $cityId > 0 ? '' : trim((string) ($order->city ?? ''));
        if ($country === '0') {
            $country = '';
        }
        if ($state === '0') {
            $state = '';
        }
        if ($city === '0') {
            $city = '';
        }

        if ($countryId > 0) {
            $row = $db->query("SELECT Name FROM countries WHERE Country_ID='" . $countryId . "' LIMIT 1")->getRow();
            if ($row && !empty($row->Name)) {
                $country = $row->Name;
            }
        }
        if ($stateId > 0) {
            $row = $db->query("SELECT name FROM states WHERE id='" . $stateId . "' LIMIT 1")->getRow();
            if ($row && !empty($row->name)) {
                $state = $row->name;
            }
        }
        if ($cityId > 0) {
            $row = $db->query("SELECT name FROM cities WHERE id='" . $cityId . "' LIMIT 1")->getRow();
            if ($row && !empty($row->name)) {
                $city = $row->name;
            }
        }

        return [
            'country' => $country,
            'state' => $state,
            'city' => $city,
        ];
    }
}

if (!function_exists('itanoh_order_status_meta')) {
    function itanoh_order_status_meta($order, $locale = 'fr')
    {
        $paid = isset($order->status) && (string) $order->status === '1';
        $shipping = trim((string) ($order->shipping_status ?? ''));

        if ($locale === 'fr') {
            $paymentLabel = $paid ? 'Payé' : 'Paiement en attente';
            if ($shipping === 'Delivered') {
                $shipLabel = 'Livré';
                $shipClass = 'is-delivered';
            } elseif ($shipping === 'Shipped') {
                $shipLabel = 'Expédié';
                $shipClass = 'is-shipped';
            } else {
                $shipLabel = $paid ? 'En préparation' : 'En attente';
                $shipClass = 'is-pending';
            }
        } else {
            $paymentLabel = $paid ? 'Paid' : 'Unpaid';
            if ($shipping === 'Delivered') {
                $shipLabel = 'Delivered';
                $shipClass = 'is-delivered';
            } elseif ($shipping === 'Shipped') {
                $shipLabel = 'Shipped';
                $shipClass = 'is-shipped';
            } else {
                $shipLabel = $paid ? 'Processing' : 'Pending';
                $shipClass = 'is-pending';
            }
        }

        return [
            'paid' => $paid,
            'payment_label' => $paymentLabel,
            'payment_class' => $paid ? 'is-paid' : 'is-unpaid',
            'shipping_label' => $shipLabel,
            'shipping_class' => $shipClass,
            'shipping_value' => $shipping,
        ];
    }
}

if (!function_exists('itanoh_orders_with_details')) {
    function itanoh_orders_with_details($whereSql)
    {
        $db = db_connect();
        itanoh_ensure_marketplace_schema();
        itanoh_ensure_order_notify_schema();
        itanoh_ensure_order_date_schema();

        $query = $db->query("SELECT customer_order.*, users.name AS account_name, users.email AS account_email, users.phone AS account_phone, users.username AS account_username FROM customer_order LEFT JOIN users ON users.user_id = customer_order.customer_id WHERE " . $whereSql . " ORDER BY customer_order.id DESC");
        $orders = $query ? $query->getResult() : [];

        foreach ($orders as $order) {
            $items = itanoh_order_items_with_products((int) $order->id);
            $subtotal = 0.0;
            foreach ($items as $item) {
                if (empty($item->title)) {
                    $item->title = 'Produit';
                }
                $subtotal += ((float) $item->price) * max(1, (int) $item->quantity);
            }
            $order->items = $items;
            $order->subtotal = round($subtotal, 2);
            $order->location = itanoh_order_location($order);
        }

        return $orders;
    }
}

if (!function_exists('itanoh_mail_html_wrap')) {
    function itanoh_mail_html_wrap($title, $bodyHtml)
    {
        $logo = 'cid:itanoh-logo';
        return '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body style="margin:0;padding:0;background:#f4f6fa;font-family:Arial,sans-serif;">'
            . '<table align="center" width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;margin:24px auto;background:#ffffff;border:1px solid #e8eef6;border-radius:16px;overflow:hidden;">'
            . '<tr><td style="background:#ffffff;padding:22px 20px 12px;text-align:center;"><img src="' . $logo . '" alt="ITANOH" width="180" style="height:42px;width:auto;display:inline-block;"></td></tr>'
            . '<tr><td style="background:#2f6bff;padding:14px 20px;text-align:center;color:#fff;"><span style="font-size:18px;font-weight:bold;">' . $title . '</span></td></tr>'
            . '<tr><td style="padding:24px;color:#334155;font-size:15px;line-height:1.6;">' . $bodyHtml . '</td></tr>'
            . '<tr><td style="background:#f4f6fa;padding:14px 20px;text-align:center;font-size:12px;color:#64748b;">ITANOH Marketplace</td></tr>'
            . '</table></body></html>';
    }
}

if (!function_exists('itanoh_send_html_mail')) {
    function itanoh_send_html_mail($toEmail, $subject, $htmlBody)
    {
        $toEmail = trim((string) $toEmail);
        if ($toEmail === '' || !filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        try {
            if (!class_exists('\\PHPMailer\\PHPMailer\\PHPMailer')) {
                $autoload = ROOTPATH . 'vendor/autoload.php';
                if (is_file($autoload)) {
                    require_once $autoload;
                }
            }

            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            $host = (string) (env('email.SMTPHost') ?: 'smtp.gmail.com');
            $user = (string) (env('email.SMTPUser') ?: '');
            $pass = (string) (env('email.SMTPPass') ?: '');
            $port = (int) (env('email.SMTPPort') ?: 587);
            $crypto = (string) (env('email.SMTPCrypto') ?: 'tls');
            $fromEmail = (string) (env('email.fromEmail') ?: $user);
            $fromName = (string) (env('email.fromName') ?: 'ITANOH');

            $mail->isSMTP();
            $mail->SMTPDebug = 0;
            $mail->Host = $host;
            $mail->SMTPAuth = true;
            $mail->AuthType = 'LOGIN';
            $mail->Username = $user;
            $mail->Password = $pass;
            $mail->SMTPSecure = $crypto;
            $mail->Port = $port;
            $mail->Timeout = (int) (env('email.SMTPTimeout') ?: 30);
            $mail->CharSet = 'UTF-8';
            $mail->setFrom($fromEmail, $fromName);
            $mail->addAddress($toEmail);
            $mail->Subject = $subject;
            $logoPath = FCPATH . 'assets/images/logo.png';
            if (is_file($logoPath)) {
                $mail->addEmbeddedImage($logoPath, 'itanoh-logo', 'logo.png', 'base64', 'image/png');
            } else {
                $htmlBody = str_replace('cid:itanoh-logo', base_url() . '/assets/images/logo.png', $htmlBody);
            }
            $mail->Body = $htmlBody;
            $mail->isHTML(true);
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true,
                ],
            ];

            return $mail->send();
        } catch (\Throwable $e) {
            log_message('error', 'Order mail failed for ' . $toEmail . ': ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('itanoh_send_order_emails')) {
    function itanoh_send_order_emails($orderId)
    {
        $db = db_connect();
        itanoh_ensure_marketplace_schema();
        itanoh_ensure_order_notify_schema();

        $orderId = (int) $orderId;
        $order = $db->query("SELECT * FROM customer_order WHERE id='" . $orderId . "' LIMIT 1")->getRow();
        if (!$order || (string) $order->status !== '1') {
            return false;
        }
        if (isset($order->notify_sent) && (string) $order->notify_sent === '1') {
            return true;
        }

        $items = itanoh_order_items_with_products($orderId);
        $buyerName = trim($order->first_name . ' ' . $order->last_name);
        $buyerEmail = trim((string) $order->email);
        if ($buyerEmail === '') {
            $buyer = $db->query("SELECT email, name FROM users WHERE user_id='" . (int) $order->customer_id . "' LIMIT 1")->getRow();
            if ($buyer && !empty($buyer->email)) {
                $buyerEmail = trim((string) $buyer->email);
            }
        }

        $itemRows = '';
        $sellerGroups = [];
        foreach ($items as $item) {
            $lineTotal = round(((float) $item->price) * max(1, (int) $item->quantity), 2);
            $title = esc($item->title);
            $itemRows .= '<tr>'
                . '<td style="padding:8px 0;border-bottom:1px solid #eef2f7;">' . $title . '</td>'
                . '<td style="padding:8px 0;border-bottom:1px solid #eef2f7;text-align:center;">' . (int) $item->quantity . '</td>'
                . '<td style="padding:8px 0;border-bottom:1px solid #eef2f7;text-align:right;">$' . number_format($lineTotal, 2) . '</td>'
                . '</tr>';

            $seller = itanoh_product_seller_contact($item);
            $key = strtolower($seller['email'] !== '' ? $seller['email'] : ('seller-' . $seller['type'] . '-' . $seller['id']));
            if (!isset($sellerGroups[$key])) {
                $sellerGroups[$key] = [
                    'seller' => $seller,
                    'rows' => '',
                    'subtotal' => 0.0,
                ];
            }
            $sellerGroups[$key]['rows'] .= '<tr>'
                . '<td style="padding:8px 0;border-bottom:1px solid #eef2f7;">' . $title . '</td>'
                . '<td style="padding:8px 0;border-bottom:1px solid #eef2f7;text-align:center;">' . (int) $item->quantity . '</td>'
                . '<td style="padding:8px 0;border-bottom:1px solid #eef2f7;text-align:right;">$' . number_format($lineTotal, 2) . '</td>'
                . '</tr>';
            $sellerGroups[$key]['subtotal'] += $lineTotal;
        }

        $tableHead = '<table width="100%" cellpadding="0" cellspacing="0" style="margin:16px 0;"><tr>'
            . '<th align="left" style="padding:8px 0;border-bottom:1px solid #dbe4f0;">Produit</th>'
            . '<th align="center" style="padding:8px 0;border-bottom:1px solid #dbe4f0;">Qté</th>'
            . '<th align="right" style="padding:8px 0;border-bottom:1px solid #dbe4f0;">Total</th>'
            . '</tr>';

        $address = esc($order->address) . ', ' . esc($order->postal_code);
        $buyerBody = '<p>Bonjour ' . esc($buyerName) . ',</p>'
            . '<p>Merci pour votre achat. Votre paiement a été confirmé.</p>'
            . '<p><strong>Commande #' . (int) $order->id . '</strong><br>Montant : <strong>$' . number_format((float) $order->total_amount, 2) . '</strong><br>Livraison : $' . number_format((float) $order->shipping_cost, 2) . '</p>'
            . $tableHead . $itemRows . '</table>'
            . '<p>Adresse de livraison :<br>' . $address . '</p>'
            . '<p>Vous pouvez suivre votre commande depuis la page Mes commandes.</p>'
            . '<p>Cordialement,<br><strong>Équipe ITANOH</strong></p>';

        if ($buyerEmail !== '') {
            itanoh_send_html_mail($buyerEmail, 'Confirmation de commande #' . (int) $order->id, itanoh_mail_html_wrap('Commande confirmée', $buyerBody));
        }

        foreach ($sellerGroups as $group) {
            $seller = $group['seller'];
            if (empty($seller['email'])) {
                continue;
            }
            $sellerBody = '<p>Bonjour ' . esc($seller['name']) . ',</p>'
                . '<p>Une nouvelle commande a été payée pour vos produits sur ITANOH.</p>'
                . '<p><strong>Commande #' . (int) $order->id . '</strong><br>Client : ' . esc($buyerName) . '<br>E-mail : ' . esc($buyerEmail) . '<br>Téléphone : ' . esc($order->phone) . '</p>'
                . $tableHead . $group['rows'] . '</table>'
                . '<p>Sous-total de vos produits : <strong>$' . number_format((float) $group['subtotal'], 2) . '</strong></p>'
                . '<p>Adresse de livraison :<br>' . $address . '</p>'
                . '<p>Cordialement,<br><strong>Équipe ITANOH</strong></p>';
            itanoh_send_html_mail($seller['email'], 'Nouvelle vente #' . (int) $order->id, itanoh_mail_html_wrap('Nouvelle commande', $sellerBody));
        }

        $db->query("UPDATE customer_order SET notify_sent='1' WHERE id='" . $orderId . "'");
        return true;
    }
}
