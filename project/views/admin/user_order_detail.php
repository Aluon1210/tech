<?php $total = 0; ?>
<div class="main-content">
	<div class="container">
        <a href="?page=admin-orders&user_id=<?php echo urlencode($_GET['user_id'] ?? ''); ?>" class="back-btn" style="display:inline-flex;align-items:center;gap:8px;text-decoration:none;color:#667eea;margin-bottom:16px;">
			<i class="fas fa-arrow-left"></i> Quay lại đơn của người dùng
		</a>
        <h1 style="margin-bottom:12px;">Chi tiết đơn hàng #<?php echo htmlspecialchars($_GET['order_id'] ?? ''); ?></h1>
        <div style="overflow:auto; background:#fff; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,.06);">
			<table style="width:100%; border-collapse:collapse;">
				<thead style="background:#f7f7fb;">
					<tr>
						<th style="text-align:left; padding:12px 16px;">Sản phẩm</th>
						<th style="text-align:center; padding:12px 16px;">Số lượng</th>
						<th style="text-align:right; padding:12px 16px;">Giá</th>
						<th style="text-align:right; padding:12px 16px;">Thành tiền</th>
					</tr>
				</thead>
				<tbody>
                    <?php foreach ($items as $item): $subtotal = $item['Quantity'] * $item['Price']; $total += $subtotal; ?>
                    <tr style="border-top:1px solid #eef2f7;">
						<td style="padding:12px 16px; display:flex; align-items:center; gap:12px;">
							<img src="<?php echo htmlspecialchars($item['Image'] ?: 'assets/images/default-product.jpg'); ?>" alt="" style="width:60px; height:60px; object-fit:cover; border-radius:8px;">
							<span><?php echo htmlspecialchars($item['Name']); ?></span>
						</td>
						<td style="padding:12px 16px; text-align:center;"><?php echo (int)$item['Quantity']; ?></td>
						<td style="padding:12px 16px; text-align:right;"><?php echo number_format($item['Price']); ?> VNĐ</td>
						<td style="padding:12px 16px; text-align:right; font-weight:600; color:#64748b;"><?php echo number_format($subtotal); ?> VNĐ</td>
					</tr>
					<?php endforeach; ?>
					<tr>
                        <td colspan="3" style="text-align:right; padding:14px 16px; font-weight:800;">Tổng cộng</td>
                        <td style="text-align:right; padding:14px 16px; font-weight:800; color:#667eea;"><?php echo number_format($total); ?> VNĐ</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
</div>
