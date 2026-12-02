<?php
function formatPrice($price, $currency = 'đ', $decimals = 0) {
    return number_format((float)$price, (int)$decimals, ',', '.') . ' ' . $currency;
}

function getTotalQuantity($products) {
    $total = 0;
    foreach ($products as $item) {
        if (isset($item['quantity'])) {
            $total += (int)$item['quantity'];
        }
    }
    return $total;
}

function getTotalPrice($products) {
    $totalPrice = 0;
    foreach ($products as $item) {
        if (isset($item['quantity']) && isset($item['price'])) {
            $totalPrice += (int)$item['quantity'] * (float)$item['price'];
        }
    }
    return $totalPrice;
}

function showProductTable($products, $currency = 'đ', $decimals = 0) {
    if (empty($products)) {
        echo '<p class="text-muted mb-0">Không có sản phẩm nào.</p>';
        return;
    }

    $totalQuantity = getTotalQuantity($products);
    $totalPrice = getTotalPrice($products);

    echo '<div class="table-responsive">';
    echo '<table class="table table-bordered table-striped table-hover align-middle mb-0 bg-white">';
    echo '<thead class="table-dark">';
    echo '<tr>';
    echo '<th class="text-center" style="width: 60px;">STT</th>';
    echo '<th>Mã SP (ID)</th>';
    echo '<th>Tên sản phẩm</th>';
    echo '<th class="text-end">Số lượng</th>';
    echo '<th class="text-end">Giá nhập</th>';
    echo '<th class="text-end">Thành tiền</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';

    $stt = 1;
    foreach ($products as $product) {
        $subTotal = (int)$product['quantity'] * (float)$product['price'];
        echo '<tr>';
echo '<td class="text-center">' . $stt++ . '</td>';
        echo '<td>' . htmlspecialchars($product['id']) . '</td>';
        echo '<td>' . htmlspecialchars($product['proname']) . '</td>';
        echo '<td class="text-end">' . (int)$product['quantity'] . '</td>';
        echo '<td class="text-end">' . formatPrice($product['price'], $currency, $decimals) . '</td>';
        echo '<td class="text-end">' . formatPrice($subTotal, $currency, $decimals) . '</td>';
        echo '</tr>';
    }

    echo '</tbody>';
    echo '<tfoot class="table-secondary fw-bold">';
    echo '<tr>';
    echo '<td colspan="3" class="text-end">Tổng cộng:</td>';
    echo '<td class="text-end">' . $totalQuantity . '</td>';
    echo '<td></td>';
    echo '<td class="text-end text-danger">' . formatPrice($totalPrice, $currency, $decimals) . '</td>';
    echo '</tr>';
    echo '</tfoot>';
    echo '</table>';
    echo '</div>';
}
