<?php include 'include/header.php';?>
<?php
$orderItems = !empty($order_items) ? $order_items : [];
$hasOrder = !empty($paid_order);
?>
<div class="d-flex">
    <?php include 'include/sidebar.php';?>
    <div class="content w-100 marketplace-section">
        <div class="container-fluid p-0">
            <div class="itanoh-checkout-page">
                <div class="itanoh-checkout-card itanoh-thanks">
                    <div class="itanoh-checkout-card-body">
                        <img class="itanoh-thanks-logo" src="<?php echo base_url(); ?>/assets/images/logo.png" alt="ITANOH">
                        <div class="itanoh-thanks-icon">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <h1>Merci pour votre achat</h1>
                        <p>Votre paiement a été confirmé. Un e-mail de confirmation vous a été envoyé.</p>

                        <?php if ($hasOrder) { ?>
                            <div class="itanoh-thanks-order">
                                <div class="itanoh-summary-row">
                                    <span>Commande</span>
                                    <strong>#<?php echo (int) $paid_order->id; ?></strong>
                                </div>
                                <?php foreach ($orderItems as $item) { ?>
                                    <div class="itanoh-thanks-item">
                                        <span><?php echo esc($item->title); ?> × <?php echo (int) $item->quantity; ?></span>
                                        <strong>$<?php echo number_format(((float)$item->price) * max(1, (int)$item->quantity), 2); ?></strong>
                                    </div>
                                <?php } ?>
                                <div class="itanoh-summary-total">
                                    <span>Total payé</span>
                                    <strong>$<?php echo number_format((float) $paid_order->total_amount, 2); ?></strong>
                                </div>
                            </div>
                        <?php } else { ?>
                            <div class="itanoh-thanks-order">
                                <p class="mb-0">Votre commande est enregistrée. Vous pouvez la consulter dans Mes commandes.</p>
                            </div>
                        <?php } ?>

                        <div class="itanoh-checkout-actions">
                            <a class="itanoh-checkout-btn" href="<?php echo base_url();?>/order">Mes commandes</a>
                            <a class="itanoh-checkout-btn-light" href="<?php echo base_url();?>/marketplace">Retour au marché</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'include/footer.php';?>
