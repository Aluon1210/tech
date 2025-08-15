<?php
// Controller hiển thị lịch sử mua hàng từ bảng Orders và Order_detail (SQL Server)
class PurchaseHistoryController
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    private function fetchOrdersOfUser($userId)
    {
        // Tính tổng tiền mỗi đơn = SUM(Quantity * Price) từ Order_detail
        $sql = "
            SELECT 
                o.Order_Id,
                o.Order_date,
                o.Status,
                o.Shipping_Address,
                o.Phone,
                ISNULL(SUM(od.Quantity * od.Price), 0) AS TotalAmount
            FROM Orders o
            LEFT JOIN Order_detail od ON o.Order_Id = od.Order_Id
            WHERE o.User_id = ?
            GROUP BY o.Order_Id, o.Order_date, o.Status, o.Shipping_Address, o.Phone
            ORDER BY o.Order_date DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function fetchOrderItems($orderId)
    {
        $sql = "
            SELECT 
                od.Order_Id,
                od.Product_Id,
                od.Quantity,
                od.Price,
                p.Name,
                p.Image
            FROM Order_detail od
            JOIN Products p ON od.Product_Id = p.Product_Id
            WHERE od.Order_Id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function render()
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ?page=login');
            exit;
        }

        // Nếu có tham số order_id => hiển thị chi tiết
        if (isset($_GET['order_id'])) {
            $orderId = $_GET['order_id'];
            $items = $this->fetchOrderItems($orderId);
            include './views/order_detail.php';
            return;
        }

        // Ngược lại hiển thị danh sách đơn hàng của user
        $orders = $this->fetchOrdersOfUser($_SESSION['user_id']);
        include './views/purchase_history.php';
    }
}

// Khởi tạo và render để tương tự các controller khác trong dự án
$purchaseHistoryController = new PurchaseHistoryController($conn);
$purchaseHistoryController->render();
