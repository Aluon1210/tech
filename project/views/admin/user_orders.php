<?php if (!isset($user)) { $user = []; } ?>
<div class="main-content">
	<div class="container">
		<div class="admin-orders">
            <a href="?page=admin-orders" class="back-btn" style="display:inline-flex;align-items:center;gap:8px;text-decoration:none;color:#667eea;margin-bottom:16px;">
                <i class="fas fa-arrow-left"></i> Quay lại danh sách đơn hàng
            </a>
            <h1 style="margin-bottom:8px;">Đơn hàng của người dùng</h1>
            <div style="margin-bottom:20px;padding:12px 14px;border:1px dashed #e2e8f0;border-radius:10px;background:#f8fafc;color:#334155;">
                <div style="display:flex;gap:16px;flex-wrap:wrap;">
                    <div><strong>Họ tên:</strong> <?php echo htmlspecialchars($user['FullName'] ?? ''); ?></div>
                    <div><strong>Tài khoản:</strong> <?php echo htmlspecialchars($user['UserName'] ?? ''); ?></div>
                    <?php if (!empty($user['Email'])): ?>
                        <div><strong>Email:</strong> <?php echo htmlspecialchars($user['Email']); ?></div>
                    <?php endif; ?>
                </div>
            </div>

			<div class="orders-table">
				<table>
					<thead>
						<tr>
							<th>Mã đơn</th>
							<th>Ngày đặt</th>
							<th>Tổng tiền</th>
							<th>Trạng thái</th>
							<th>Thao tác</th>
						</tr>
					</thead>
					<tbody>
						<?php if (!empty($orders)): ?>
							<?php foreach ($orders as $order): ?>
                                <tr style="border-top:1px solid #eef2f7;">
									<td>#<?php echo htmlspecialchars($order['Order_Id']); ?></td>
									<td><?php echo date('d/m/Y H:i', strtotime($order['Order_date'])); ?></td>
                                    <td style="color:#667eea; font-weight:700;">
										<?php echo number_format($order['TotalAmount']); ?> VNĐ
									</td>
									<td><?php echo htmlspecialchars(ucfirst($order['Status'])); ?></td>
									<td>
                                        <a href="?page=admin-orders&user_id=<?php echo urlencode($order['User_id']); ?>&order_id=<?php echo urlencode($order['Order_Id']); ?>" class="btn-view" title="Xem chi tiết" style="display:inline-flex;align-items:center;justify-content:center;width:34px;height:34px;border-radius:8px;background:#eef2ff;color:#4f46e5;">
                                            <i class="fas fa-eye"></i>
                                        </a>
									</td>
								</tr>
							<?php endforeach; ?>
						<?php else: ?>
							<tr><td colspan="5" style="text-align:center; padding:20px;">Người dùng này chưa có đơn hàng.</td></tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
