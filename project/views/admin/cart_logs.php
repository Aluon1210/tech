<?php

// Khởi tạo logger
require_once dirname(dirname(__DIR__)) . '/config/logger.php';
$logger = new Logger();

// Đường dẫn đến file log
$logFile = dirname(dirname(__DIR__)) . '/logs/cart_activity.log';
$logs = [];

// Đọc file log nếu tồn tại
if (file_exists($logFile)) {
    $logContent = file_get_contents($logFile);
    $logLines = explode(PHP_EOL, $logContent);
    
    // Xử lý từng dòng log
    foreach ($logLines as $line) {
        if (empty(trim($line))) continue;
        
        // Tách thời gian và nội dung JSON
        if (preg_match('/\[(.*?)\] \[(.*?)\] (.*)/', $line, $matches)) {
            $timestamp = $matches[1];
            $level = $matches[2];
            $jsonData = $matches[3];
            
            // Parse JSON data
            $data = json_decode($jsonData, true);
            if ($data) {
                $data['timestamp'] = $timestamp;
                $data['level'] = $level;
                $logs[] = $data;
            }
        }
    }
    
    // Sắp xếp log theo thời gian giảm dần (mới nhất lên đầu)
    usort($logs, function($a, $b) {
        return strtotime($b['timestamp']) - strtotime($a['timestamp']);
    });
}

// Lọc log theo điều kiện nếu có
$filteredLogs = $logs;
if (isset($_GET['filter'])) {
    $filter = $_GET['filter'];
    $filteredLogs = array_filter($logs, function($log) use ($filter) {
        // Lọc theo trạng thái
        if ($filter === 'success' && $log['status'] === 'success') return true;
        if ($filter === 'error' && $log['status'] === 'error') return true;
        // Lọc theo hành động
        if ($filter === 'add' && $log['action'] === 'add') return true;
        if ($filter === 'update' && $log['action'] === 'update') return true;
        if ($filter === 'remove' && $log['action'] === 'remove') return true;
        
        return false;
    });
}

// Phân trang
$logsPerPage = 20;
$totalLogs = count($filteredLogs);
$totalPages = ceil($totalLogs / $logsPerPage);
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($currentPage - 1) * $logsPerPage;

// Lấy logs cho trang hiện tại
$currentLogs = array_slice($filteredLogs, $offset, $logsPerPage);

// Tiêu đề trang
$pageTitle = 'Nhật ký hoạt động giỏ hàng';

// Bao gồm header

?>

<div class="container mt-4">
    <h1 class="mb-4">Nhật ký hoạt động giỏ hàng</h1>
    
    <!-- Bộ lọc -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Bộ lọc</h5>
        </div>
        <div class="card-body">
            <form method="get" class="row g-3">
                <div class="col-md-4">
                    <label for="filter" class="form-label">Lọc theo:</label>
                    <select name="filter" id="filter" class="form-select">
                        <option value="">Tất cả</option>
                        <option value="success" <?= isset($_GET['filter']) && $_GET['filter'] === 'success' ? 'selected' : '' ?>>Thành công</option>
                        <option value="error" <?= isset($_GET['filter']) && $_GET['filter'] === 'error' ? 'selected' : '' ?>>Lỗi</option>
                        <option value="add" <?= isset($_GET['filter']) && $_GET['filter'] === 'add' ? 'selected' : '' ?>>Thêm mới</option>
                        <option value="update" <?= isset($_GET['filter']) && $_GET['filter'] === 'update' ? 'selected' : '' ?>>Cập nhật</option>
                        <option value="remove" <?= isset($_GET['filter']) && $_GET['filter'] === 'remove' ? 'selected' : '' ?>>Xóa</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Lọc</button>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <a href="cart_logs.php" class="btn btn-secondary w-100">Đặt lại</a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Bảng log -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Danh sách log (<?= $totalLogs ?> bản ghi)</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Thời gian</th>
                            <th>User ID</th>
                            <th>Sản phẩm ID</th>
                            <th>Hành động</th>
                            <th>Số lượng</th>
                            <th>Trạng thái</th>
                            <th>Thông điệp</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($currentLogs)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4">Không có dữ liệu log</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($currentLogs as $log): ?>
                                <tr class="<?= $log['status'] === 'error' ? 'table-danger' : '' ?>">
                                    <td><?= htmlspecialchars($log['timestamp']) ?></td>
                                    <td><?= htmlspecialchars($log['user_id']) ?></td>
                                    <td><?= htmlspecialchars($log['product_id']) ?></td>
                                    <td>
                                        <span class="badge <?= 
                                            $log['action'] === 'add' ? 'bg-success' : 
                                            ($log['action'] === 'update' ? 'bg-primary' : 
                                            ($log['action'] === 'remove' ? 'bg-danger' : 'bg-secondary')) 
                                        ?>">
                                            <?= htmlspecialchars($log['action']) ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($log['quantity']) ?></td>
                                    <td>
                                        <span class="badge <?= $log['status'] === 'success' ? 'bg-success' : 'bg-danger' ?>">
                                            <?= htmlspecialchars($log['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($log['message']) ?></td>
                                    <td><?= htmlspecialchars($log['ip']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Phân trang -->
        <?php if ($totalPages > 1): ?>
            <div class="card-footer">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center mb-0">
                        <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $currentPage - 1 ?><?= isset($_GET['filter']) ? '&filter=' . htmlspecialchars($_GET['filter']) : '' ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>
                        
                        <?php for ($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++): ?>
                            <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?><?= isset($_GET['filter']) ? '&filter=' . htmlspecialchars($_GET['filter']) : '' ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                            <a class="page-link" href="?page=<?= $currentPage + 1 ?><?= isset($_GET['filter']) ? '&filter=' . htmlspecialchars($_GET['filter']) : '' ?>" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
// Bao gồm footer

?>