<div class="main-content">
    <div class="container">
        <div style="max-width: 1000px; margin: 0 auto; padding: 20px;">
            <h1 style="text-align: center; color: #333; margin-bottom: 30px;">
                <i class="fas fa-clock-rotate-left"></i> Lịch sử mua hàng
            </h1>

            <?php if (empty($orders)): ?>
                <div style="text-align:center; background:#fff; padding:40px; border-radius:10px; box-shadow:0 2px 10px rgba(0,0,0,.08)">
                    <p>Bạn chưa có đơn hàng nào.</p>
                    <a href="?page=home" style="color:#667eea">Mua sắm ngay</a>
                </div>
            <?php else: ?>
                <table style="width:100%; background:#fff; border-collapse:collapse; border-radius:10px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,.08)">
                    <thead style="background:#f7f7fb;">
                        <tr>
                            <th style="text-align:left; padding:12px 16px;">Mã đơn</th>
                            <th style="text-align:left; padding:12px 16px;">Ngày đặt</th>
                            <th style="text-align:right; padding:12px 16px;">Tổng tiền</th>
                            <th style="text-align:center; padding:12px 16px;">Trạng thái</th>
                            <th style="padding:12px 16px; text-align:center;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                        <tr style="border-top:1px solid #eee;">
                            <td style="padding:12px 16px; font-weight:600;">#<?= htmlspecialchars($order['Order_Id']) ?></td>
                            <td style="padding:12px 16px;"><?= htmlspecialchars(date('d/m/Y H:i', strtotime($order['Order_date']))) ?></td>
                            <td style="padding:12px 16px; text-align:right; color:#667eea; font-weight:600;">
                                <?= number_format($order['TotalAmount']) ?> VNĐ
                            </td>
                            <td style="padding:12px 16px; text-align:center;">
                                <?= htmlspecialchars($order['Status']) ?>
                            </td>
                            <td style="padding:12px 16px; text-align:center;">
                                <a href="?page=purchase-history&order_id=<?= urlencode($order['Order_Id']) ?>" style="color:#667eea; text-decoration:none; font-weight:600;">Xem chi tiết</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>
