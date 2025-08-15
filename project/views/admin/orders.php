<div class="main-content">
    <div class="container">
        <div class="admin-orders">
            <div class="admin-header">
                <h1>Quản lý đơn hàng</h1>
                <a href="?page=admin-dashboard" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Quay lại Dashboard
                </a>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <div class="orders-section">
                <h2>Danh sách đơn hàng (<?php echo count($orders); ?> đơn hàng)</h2>

                <div class="orders-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Mã đơn</th>
                                <th>Người mua</th>
                                <th>Ngày đặt</th>
                                <th>Địa chỉ</th>
                                <th>Điện thoại</th>
                                <th>Trạng thái</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($orders)): ?>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo htmlspecialchars($order['Order_Id']); ?></td>
                                        <td>
                                            <a class="user-info" href="?page=admin-orders&user_id=<?php echo urlencode($order['User_id']); ?>" style="text-decoration:none; color:#111827;">
                                                <strong><?php echo htmlspecialchars($order['FullName'] ?? 'N/A'); ?></strong>
                                                <small>(<?php echo htmlspecialchars($order['UserName'] ?? 'N/A'); ?>)</small>
                                            </a>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($order['Order_date'])); ?></td>
                                        <td><?php echo htmlspecialchars($order['Shipping_Address']); ?></td>
                                        <td><?php echo htmlspecialchars($order['Phone']); ?></td>
                                        <td><?php echo htmlspecialchars(ucfirst($order['Status'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="?page=order-detail&id=<?php echo $order['Order_Id']; ?>" 
                                                   class="btn-view" title="Xem chi tiết đơn hàng">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <form method="POST" style="display:inline;" onsubmit="return confirm('Xóa đơn hàng?')">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="order_id" value="<?php echo $order['Order_Id']; ?>">
                                                    <button type="submit" class="btn-delete" title="Xóa đơn hàng">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align:center; padding:20px;">Chưa có đơn hàng nào.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bạn có thể dùng lại style từ file comments.php hoặc mình sẽ thêm nếu bạn cần -->
