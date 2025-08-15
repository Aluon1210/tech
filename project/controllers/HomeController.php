<?php
// HomeController - Controller cho trang chủ
class HomeController {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
        
    }
    
    public function index() {
        // Gọi view, nhưng trước đó xử lý nếu có form POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_SESSION['user_id'])) {
            $productId = (string) $_POST['product_id'];
            $quantity = (int) ($_POST['quantity'] ?? 1);
            $userId = (string) $_SESSION['user_id'];

            $this->addToCart($productId, $userId, $quantity);
        }
        
        // Lấy danh sách tất cả sản phẩm
        $allProducts = $this->getAllProducts();
        
        include './views/home.php';
    }

    private function addToCart($productId, $userId, $quantity = 1) {
        try {
            // Kiểm tra sản phẩm đã có trong giỏ hàng chưa
            $sql = "SELECT * FROM Carts WHERE User_Id = ? AND Product_Id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$userId, $productId]);
            $existingItem = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($existingItem) {
                // Cập nhật số lượng
                $newQuantity = $existingItem['Quantity'] + $quantity;
                $sql = "UPDATE Carts SET Quantity = ? WHERE User_Id = ? AND Product_Id = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$newQuantity, $userId, $productId]);
            } else {
                // Thêm mới vào giỏ hàng
                $sql = "INSERT INTO Carts (User_Id, Product_Id, Quantity) VALUES (?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$userId, $productId, $quantity]);
            }

            $_SESSION['cart_success'] = '✅ Đã thêm vào giỏ hàng!';
            echo "<script> window.location.href = 'index.php?page=home';</script>";
            exit;

        } catch (PDOException $e) {
            die("Lỗi thêm vào giỏ: " . $e->getMessage());
        }
    }
    

    

    
    // Lấy danh sách tất cả sản phẩm
    private function getAllProducts() {
        try {
            $sql = "SELECT p.*, b.Brand_Name, c.Category_Name 
                   FROM Products p 
                   LEFT JOIN Brands b ON p.Brand_Id = b.Brand_Id 
                   LEFT JOIN Categories c ON p.Category_Id = c.Category_Id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
            error_log("Số lượng sản phẩm lấy được: " . count($products));
            return $products;
        } catch (PDOException $e) {
            error_log("Lỗi lấy danh sách sản phẩm: " . $e->getMessage());
            return [];
        }
    }
}