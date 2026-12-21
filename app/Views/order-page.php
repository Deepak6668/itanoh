<?php include 'include/header.php';?>
<?php
$orders = !empty($orders) ? $orders : [];
?>
    <div class="d-flex">
        <?php include 'include/sidebar.php';?>
        <div class="content w-100 marketplace-section">
            <div class="container-fluid p-0">
                <div class="itanoh-checkout-page">
                    <div class="itanoh-checkout-head">
                        <div>
                            <h1>Mes commandes</h1>
                            <p>Suivez vos achats, la date de commande et le statut actuel.</p>
                        </div>
                    </div>

                    <?php if (empty($orders)) { ?>
                        <div class="itanoh-checkout-card">
                            <div class="itanoh-checkout-card-body">
                                <div class="itanoh-empty-cart">
                                    <i class="bi bi-bag-check"></i>
                                    <h5 class="mb-2">Aucune commande</h5>
                                    <p class="text-muted mb-3">Vos achats apparaîtront ici après le paiement.</p>
                                    <a href="<?php echo base_url(); ?>/marketplace" class="itanoh-checkout-btn" style="max-width:220px;margin:0 auto;">Voir le marché</a>
                                </div>
                            </div>
                        </div>
                    <?php } else { ?>
                        <?php foreach ($orders as $order) {
                            $status = itanoh_order_status_meta($order, 'fr');
                            $location = !empty($order->location) ? $order->location : ['country' => '', 'state' => '', 'city' => ''];
                            $place = array_filter([
                                trim((string) $order->address),
                                trim((string) $order->postal_code),
                                trim((string) $location['city']),
                                trim((string) $location['state']),
                                trim((string) $location['country']),
                            ]);
                        ?>
                        <div class="itanoh-checkout-card itanoh-order-card">
                            <div class="itanoh-order-card-head">
                                <div>
                                    <h2>Commande #<?php echo (int) $order->id; ?></h2>
                                    <p><i class="bi bi-calendar3"></i> <?php echo esc(itanoh_format_order_date($order, 'fr')); ?></p>
                                </div>
                                <div class="itanoh-order-badges">
                                    <span class="itanoh-order-badge <?php echo esc($status['payment_class']); ?>"><?php echo esc($status['payment_label']); ?></span>
                                    <span class="itanoh-order-badge <?php echo esc($status['shipping_class']); ?>"><?php echo esc($status['shipping_label']); ?></span>
                                </div>
                            </div>
                            <div class="itanoh-checkout-card-body">
                                <?php foreach ($order->items as $item) {
                                    $ex = explode(',', (string) ($item->pro_img ?? ''));
                                    $img = !empty($ex[0]) ? base_url() . '/' . $ex[0] : base_url() . '/assets/images/img1.jpg';
                                    $qty = max(1, (int) $item->quantity);
                                    $line = ((float) $item->price) * $qty;
                                ?>
                                <div class="itanoh-order-item">
                                    <a class="itanoh-order-photo" href="<?php echo base_url() . '/product/' . (int) $item->product_id; ?>">
                                        <img src="<?php echo esc($img); ?>" alt="<?php echo esc($item->title); ?>">
                                    </a>
                                    <div class="itanoh-order-item-info">
                                        <a class="itanoh-order-item-title" href="<?php echo base_url() . '/product/' . (int) $item->product_id; ?>"><?php echo esc(ucwords(strtolower((string) $item->title))); ?></a>
                                        <div class="itanoh-order-item-meta">$<?php echo number_format((float) $item->price, 2); ?> × <?php echo $qty; ?></div>
                                    </div>
                                    <strong class="itanoh-order-item-price">$<?php echo number_format($line, 2); ?></strong>
                                </div>
                                <?php } ?>

                                <div class="itanoh-order-grid">
                                    <div>
                                        <span>Livraison</span>
                                        <strong><?php echo esc(trim($order->first_name . ' ' . $order->last_name)); ?></strong>
                                        <p><?php echo esc(implode(', ', $place)); ?></p>
                                        <p><?php echo esc($order->phone); ?> · <?php echo esc($order->email); ?></p>
                                    </div>
                                    <div class="itanoh-order-totals">
                                        <div class="itanoh-summary-row">
                                            <span>Sous-total</span>
                                            <strong>$<?php echo number_format((float) $order->subtotal, 2); ?></strong>
                                        </div>
                                        <div class="itanoh-summary-row">
                                            <span>Frais de livraison</span>
                                            <strong>$<?php echo number_format((float) $order->shipping_cost, 2); ?></strong>
                                        </div>
                                        <div class="itanoh-summary-total">
                                            <span>Total payé</span>
                                            <strong>$<?php echo number_format((float) $order->total_amount, 2); ?></strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
<?php include 'include/footer.php';?>
