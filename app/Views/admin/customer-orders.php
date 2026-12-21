<?php include 'include/header.php';?>
<?php
$orders = !empty($orders) ? $orders : [];
$orderPayload = [];
foreach ($orders as $order) {
    $status = itanoh_order_status_meta($order, 'en');
    $location = !empty($order->location) ? $order->location : ['country' => '', 'state' => '', 'city' => ''];
    $items = [];
    foreach ($order->items as $item) {
        $ex = explode(',', (string) ($item->pro_img ?? ''));
        $qty = max(1, (int) $item->quantity);
        $items[] = [
            'title' => (string) $item->title,
            'qty' => $qty,
            'price' => number_format((float) $item->price, 2, '.', ''),
            'line' => number_format(((float) $item->price) * $qty, 2, '.', ''),
            'img' => !empty($ex[0]) ? base_url() . '/' . $ex[0] : base_url() . '/assets/images/img1.jpg',
        ];
    }
    $orderPayload[(int) $order->id] = [
        'id' => (int) $order->id,
        'date' => itanoh_format_order_date($order, 'en'),
        'payment_label' => $status['payment_label'],
        'payment_class' => $status['payment_class'],
        'shipping_label' => $status['shipping_label'],
        'shipping_class' => $status['shipping_class'],
        'shipping_value' => $status['shipping_value'],
        'account_name' => !empty($order->account_name) ? $order->account_name : 'Unknown user',
        'account_username' => (string) ($order->account_username ?? ''),
        'account_email' => (string) ($order->account_email ?? ''),
        'order_name' => trim($order->first_name . ' ' . $order->last_name),
        'email' => (string) $order->email,
        'phone' => (string) $order->phone,
        'customer_id' => (int) $order->customer_id,
        'address' => (string) $order->address,
        'postal_code' => (string) $order->postal_code,
        'city' => (string) $location['city'],
        'state' => (string) $location['state'],
        'country' => (string) $location['country'],
        'subtotal' => number_format((float) $order->subtotal, 2, '.', ''),
        'shipping_cost' => number_format((float) $order->shipping_cost, 2, '.', ''),
        'total_amount' => number_format((float) $order->total_amount, 2, '.', ''),
        'transaction_id' => (string) $order->transaction_id,
        'items' => $items,
    ];
}
?>
        <div class="main-panel">
          <div class="content-wrapper admin-orders-page">
            <div class="page-header">
              <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                  <i class="mdi mdi-cart-outline"></i>
                </span> Orders
              </h3>
            </div>

            <div class="card admin-orders-table-card">
              <div class="card-body">
                <input type="hidden" class="txt_csrfname" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" />
                <?php if (empty($orders)) { ?>
                  <div class="text-center text-muted py-5">No paid orders yet.</div>
                <?php } else { ?>
                <div class="table-responsive">
                  <table id="adminOrdersTable" class="table table-striped border admin-orders-table">
                    <thead>
                      <tr>
                        <th>Order</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Products</th>
                        <th>Shipping</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-center">Details</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($orders as $order) {
                          $status = itanoh_order_status_meta($order, 'en');
                          $buyerName = trim($order->first_name . ' ' . $order->last_name);
                          $itemCount = count($order->items);
                          $qtyTotal = 0;
                          foreach ($order->items as $item) {
                              $qtyTotal += max(1, (int) $item->quantity);
                          }
                      ?>
                      <tr>
                        <td data-order="<?php echo (int) $order->id; ?>"><strong>#<?php echo (int) $order->id; ?></strong></td>
                        <td data-order="<?php echo esc(itanoh_order_datetime($order)); ?>"><?php echo esc(itanoh_format_order_date($order, 'en')); ?></td>
                        <td>
                          <div class="admin-order-customer">
                            <strong><?php echo esc($buyerName); ?></strong>
                            <span><?php echo esc($order->email); ?></span>
                          </div>
                        </td>
                        <td>
                          <div class="admin-order-thumbs">
                            <?php
                              $shown = 0;
                              foreach ($order->items as $item) {
                                  if ($shown >= 3) {
                                      break;
                                  }
                                  $ex = explode(',', (string) ($item->pro_img ?? ''));
                                  $img = !empty($ex[0]) ? base_url() . '/' . $ex[0] : base_url() . '/assets/images/img1.jpg';
                            ?>
                              <img src="<?php echo esc($img); ?>" alt="<?php echo esc($item->title); ?>" title="<?php echo esc($item->title); ?>">
                            <?php
                                  $shown++;
                              }
                              if ($itemCount > 3) {
                                  echo '<span class="admin-order-more">+' . ($itemCount - 3) . '</span>';
                              }
                            ?>
                            <span class="admin-order-count"><?php echo $itemCount; ?> product<?php echo $itemCount === 1 ? '' : 's'; ?> · <?php echo $qtyTotal; ?> qty</span>
                          </div>
                        </td>
                        <td>$<?php echo number_format((float) $order->shipping_cost, 2); ?></td>
                        <td><strong>$<?php echo number_format((float) $order->total_amount, 2); ?></strong></td>
                        <td>
                          <div class="admin-order-badges">
                            <span class="admin-order-badge <?php echo esc($status['payment_class']); ?>"><?php echo esc($status['payment_label']); ?></span>
                            <span class="admin-order-badge <?php echo esc($status['shipping_class']); ?>"><?php echo esc($status['shipping_label']); ?></span>
                          </div>
                        </td>
                        <td class="text-center">
                          <button type="button" class="btn btn-sm btn-gradient-primary view-order" data-order-id="<?php echo (int) $order->id; ?>">View</button>
                        </td>
                      </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
                <?php } ?>
              </div>
            </div>
          </div>

<div class="modal fade" id="adminOrderModal" tabindex="-1" aria-labelledby="adminOrderModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-scrollable">
    <div class="modal-content admin-order-modal">
      <div class="modal-header">
        <div>
          <h5 class="modal-title" id="adminOrderModalLabel">Order details</h5>
          <p class="admin-order-modal-date mb-0" id="adminOrderModalDate"></p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="admin-order-modal-top">
          <div class="admin-order-badges" id="adminOrderModalBadges"></div>
        </div>
        <div class="admin-order-modal-grid">
          <div>
            <h6>Customer</h6>
            <p id="adminOrderModalCustomer"></p>
          </div>
          <div>
            <h6>Delivery</h6>
            <p id="adminOrderModalDelivery"></p>
          </div>
        </div>
        <h6>Products</h6>
        <div class="table-responsive">
          <table class="table admin-order-items mb-3">
            <thead>
              <tr>
                <th>Product</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Price</th>
                <th class="text-end">Total</th>
              </tr>
            </thead>
            <tbody id="adminOrderModalItems"></tbody>
          </table>
        </div>
        <div class="admin-order-modal-pay">
          <div><span>Subtotal</span><strong id="adminOrderModalSubtotal"></strong></div>
          <div><span>Shipping cost</span><strong id="adminOrderModalShipping"></strong></div>
          <div class="is-total"><span>Total paid</span><strong id="adminOrderModalTotal"></strong></div>
          <div><span>Transaction</span><strong id="adminOrderModalTxn"></strong></div>
        </div>
        <div class="admin-order-status">
          <label for="adminOrderModalStatus">Shipping status</label>
          <select class="form-control shipping_status" id="adminOrderModalStatus">
            <option value="">Select</option>
            <option value="Shipped">Shipped</option>
            <option value="Delivered">Delivered</option>
          </select>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.datatables.net/1.13.2/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.2/js/dataTables.bootstrap5.min.js"></script>
<script>
  var adminOrders = <?php echo json_encode($orderPayload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

  function escapeHtml(value) {
      return String(value == null ? '' : value)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;');
  }

  function openAdminOrder(orderId) {
      var order = adminOrders[orderId];
      if (!order) {
          return;
      }
      $('#adminOrderModalLabel').text('Order #' + order.id);
      $('#adminOrderModalDate').text(order.date);
      $('#adminOrderModalBadges').html(
          '<span class="admin-order-badge ' + escapeHtml(order.payment_class) + '">' + escapeHtml(order.payment_label) + '</span>' +
          '<span class="admin-order-badge ' + escapeHtml(order.shipping_class) + '">' + escapeHtml(order.shipping_label) + '</span>'
      );
      var account = escapeHtml(order.account_name) + (order.account_username ? ' (@' + escapeHtml(order.account_username) + ')' : '');
      var customerHtml = '<strong>Account:</strong> ' + account + '<br>' +
          '<strong>Order name:</strong> ' + escapeHtml(order.order_name) + '<br>' +
          '<strong>Email:</strong> ' + escapeHtml(order.email) + '<br>';
      if (order.account_email && order.account_email.toLowerCase() !== String(order.email).toLowerCase()) {
          customerHtml += '<strong>Account email:</strong> ' + escapeHtml(order.account_email) + '<br>';
      }
      customerHtml += '<strong>Phone:</strong> ' + escapeHtml(order.phone) + '<br>' +
          '<strong>User ID:</strong> ' + escapeHtml(order.customer_id);
      $('#adminOrderModalCustomer').html(customerHtml);

      var place = [order.city, order.state, order.country].filter(Boolean).join(', ');
      $('#adminOrderModalDelivery').html(
          escapeHtml(order.address) + '<br>' +
          escapeHtml(place) + '<br>' +
          '<strong>Postal code:</strong> ' + escapeHtml(order.postal_code)
      );

      var rows = '';
      (order.items || []).forEach(function (item) {
          rows += '<tr>' +
              '<td><div class="admin-order-product"><img src="' + escapeHtml(item.img) + '" alt=""><span>' + escapeHtml(item.title) + '</span></div></td>' +
              '<td class="text-center">' + escapeHtml(item.qty) + '</td>' +
              '<td class="text-end">$' + escapeHtml(item.price) + '</td>' +
              '<td class="text-end">$' + escapeHtml(item.line) + '</td>' +
              '</tr>';
      });
      if (!rows) {
          rows = '<tr><td colspan="4" class="text-center text-muted">No products found.</td></tr>';
      }
      $('#adminOrderModalItems').html(rows);
      $('#adminOrderModalSubtotal').text('$' + order.subtotal);
      $('#adminOrderModalShipping').text('$' + order.shipping_cost);
      $('#adminOrderModalTotal').text('$' + order.total_amount);
      $('#adminOrderModalTxn').text(order.transaction_id || '—');
      $('#adminOrderModalStatus').val(order.shipping_value || '').data('order-id', order.id);

      var modalEl = document.getElementById('adminOrderModal');
      bootstrap.Modal.getOrCreateInstance(modalEl).show();
  }

  $(document).ready(function () {
      if ($('#adminOrdersTable').length) {
          $('#adminOrdersTable').DataTable({
              order: [[0, 'desc']],
              pageLength: 10
          });
      }

      $(document).on('click', '.view-order', function () {
          openAdminOrder($(this).data('order-id'));
      });

      $(document).on('change', '#adminOrderModalStatus', function () {
          var id = $(this).data('order-id');
          var shipping_status = $(this).val();
          var csrfName = $('.txt_csrfname').attr('name');
          var csrfHash = $('.txt_csrfname').val();
          if (!id || shipping_status === '') {
              return;
          }
          $.ajax({
              url: "<?php echo base_url(); ?>/admin/shipping-status",
              type: 'post',
              data: {shipping_status: shipping_status, o_id: id, [csrfName]: csrfHash},
              cache: false,
              success: function (response) {
                  if (response == '1') {
                      window.location.reload();
                  }
              }
          });
      });
  });
</script>
<?php include 'include/footer.php';?>
</body>
</html>
