<?php
// AdminOrderController - Controller cho quản lý đơn hàng admin
class AdminOrderController {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Kiểm tra quyền admin
    public function checkAdminAccess() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
            header('Location: ?page=login');
            exit;
        }
    }

    // Lấy tất cả đơn hàng
    public function getAllOrders() {
        try {
            $sql = "SELECT o.*, u.FullName, u.UserName
                    FROM Orders o
                    LEFT JOIN Users u ON o.User_id = u.User_id
                    ORDER BY o.Order_date DESC";
            $stmt = $this->conn->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // Lấy thông tin người dùng
    private function getUserById($userId) {
        try {
            $stmt = $this->conn->prepare("SELECT User_id, FullName, UserName, Email, Phone FROM Users WHERE User_id = ?");
            $stmt->execute([$userId]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            return [];
        }
    }

    // Lấy danh sách đơn hàng theo user (kèm tổng tiền)
    private function getOrdersByUser($userId) {
        try {
            $sql = "SELECT 
                        o.Order_Id,
                        o.User_id,
                        o.Order_date,
                        o.Status,
                        o.Shipping_Address,
                        o.Phone,
                        ISNULL(SUM(od.Quantity * od.Price), 0) AS TotalAmount
                    FROM Orders o
                    LEFT JOIN Order_detail od ON o.Order_Id = od.Order_Id
                    WHERE o.User_id = ?
                    GROUP BY o.Order_Id, o.User_id, o.Order_date, o.Status, o.Shipping_Address, o.Phone
                    ORDER BY o.Order_date DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // Lấy chi tiết sản phẩm của 1 đơn
    private function getOrderItems($orderId) {
        try {
            $sql = "SELECT od.*, p.Name, p.Image FROM Order_detail od JOIN Products p ON od.Product_Id = p.Product_Id WHERE od.Order_Id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$orderId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // Xóa đơn hàng (nếu cần - không khuyến nghị thực tế)
    public function deleteOrder($orderId) {
        try {
            $sql = "DELETE FROM Orders WHERE Order_Id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$orderId]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function render() {
        $this->checkAdminAccess();

        $message = '';
        $messageType = '';

        // Nếu admin bấm vào tên người dùng: hiển thị danh sách đơn hàng của người đó
        if (isset($_GET['user_id'])) {
            $userId = $_GET['user_id'];
            $user = $this->getUserById($userId);

            if (isset($_GET['order_id'])) {
                // Trang chi tiết 1 hóa đơn của user
                $orderId = $_GET['order_id'];
                $items = $this->getOrderItems($orderId);
                include './views/admin/user_order_detail.php';
                return;
            }

            $orders = $this->getOrdersByUser($userId);
            include './views/admin/user_orders.php';
            return;
        }

        $orders = $this->getAllOrders();

        // Xử lý xóa đơn hàng
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            if ($_POST['action'] === 'delete' && isset($_POST['order_id'])) {
                if ($this->deleteOrder($_POST['order_id'])) {
                    $message = 'Xóa đơn hàng thành công!';
                    $messageType = 'success';
                    $orders = $this->getAllOrders(); // Refresh danh sách
                } else {
                    $message = 'Có lỗi xảy ra khi xóa đơn hàng!';
                    $messageType = 'error';
                }
            }
        }

        include './views/admin/orders.php';
    }
}

// Khởi tạo và render
$adminOrderController = new AdminOrderController($conn);
$adminOrderController->render();
?>
