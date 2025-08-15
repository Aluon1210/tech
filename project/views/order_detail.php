<h2>Chi tiết đơn hàng</h2>
<a href="?page=purchase-history">← Quay lại</a>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Hình ảnh</th>
        <th>Tên sản phẩm</th>
        <th>Số lượng</th>
        <th>Giá</th>
        <th>Thành tiền</th>
    </tr>
    <?php $total = 0; foreach ($items as $item): $subtotal = $item['Quantity'] * $item['Price']; $total += $subtotal; ?>
    <tr>
        <td><img src="<?= $item['Image'] ?: 'assets/images/default-product.jpg' ?>" width="50"></td>
        <td><?= htmlspecialchars($item['Name']) ?></td>
        <td><?= (int)$item['Quantity'] ?></td>
        <td><?= number_format($item['Price'], 0, ',', '.') ?>đ</td>
        <td><?= number_format($subtotal, 0, ',', '.') ?>đ</td>
    </tr>
    <?php endforeach; ?>
    <tr>
        <td colspan="4" style="text-align:right; font-weight:bold;">Tổng cộng</td>
        <td style="font-weight:bold;"><?= number_format($total, 0, ',', '.') ?>đ</td>
    </tr>
</table>
