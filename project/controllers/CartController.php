<?php
// CartController - Controller cho giỏ hàng
class CartController {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    // Thêm sản phẩm vào giỏ hàng
    public function addToCart($productId, $quantity = 1) {
        if (!isset($_SESSION['user_id'])) {
            return ['success' => false, 'message' => 'Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng!'];
        }
        
        try {
            // Kiểm tra sản phẩm tồn tại
            $sql = "SELECT * FROM Products WHERE Product_Id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$productId]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$product) {
                return ['success' => false, 'message' => 'Sản phẩm không tồn tại!'];
            }
            
            // Kiểm tra số lượng tồn kho
            if ($product['Quantity'] < $quantity) {
                return ['success' => false, 'message' => 'Số lượng sản phẩm trong kho không đủ!'];
            }
            
            // Lấy user_id
            $userId = $this->getOrCreateCart($_SESSION['user_id']);
            
            // Kiểm tra sản phẩm đã có trong giỏ hàng chưa
            $sql = "SELECT * FROM Carts WHERE User_Id = ? AND Product_Id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$userId, $productId]);
            $existingItem = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($existingItem) {
                // Cập nhật số lượng
                $newQuantity = $existingItem['Quantity'] + $quantity;
                if ($newQuantity > $product['Quantity']) {
                    return ['success' => false, 'message' => 'Số lượng vượt quá tồn kho!'];
                }
                
                $sql = "UPDATE Carts SET Quantity = ? WHERE User_Id = ? AND Product_Id = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$newQuantity, $userId, $productId]);
            } else {
                // Thêm mới vào giỏ hàng
                $sql = "INSERT INTO Carts (User_Id, Product_Id, Quantity) VALUES (?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$userId, $productId, $quantity]);
            }
            
            return ['success' => true, 'message' => 'Đã thêm sản phẩm vào giỏ hàng!'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()];
        }
    }
    
    // Lấy hoặc tạo giỏ hàng cho user
    private function getOrCreateCart($userId) {
        // Trong bảng Carts, không cần tạo Cart_Id vì sử dụng User_Id và Product_Id làm khóa
        // Phương thức này chỉ trả về User_Id để sử dụng trong các phương thức khác
        return $userId;
    }
    
    // Các phương thức generateCartId và generateCartItemId đã được loại bỏ
    // vì không còn cần thiết khi sử dụng bảng Carts với User_Id và Product_Id làm khóa
    
    // Lấy thông tin giỏ hàng
    public function getCart() {
        if (!isset($_SESSION['user_id'])) {
            return ['success' => false, 'message' => 'Vui lòng đăng nhập!', 'items' => []];
        }
        
        try {
            // Lấy thông tin người dùng
            $userSql = "SELECT * FROM Users WHERE User_Id = ?";
            $userStmt = $this->conn->prepare($userSql);
            $userStmt->execute([$_SESSION['user_id']]);
            $user = $userStmt->fetch(PDO::FETCH_ASSOC);
            
            // Lấy thông tin giỏ hàng của người dùng đang đăng nhập
            $sql = "SELECT c.*, p.Name, p.Price, p.Image, p.Quantity as StockQuantity, p.Product_Id 
                    FROM Carts c 
                    JOIN Products p ON c.Product_Id = p.Product_Id 
                    WHERE c.User_Id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$_SESSION['user_id']]);
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $total = 0;
            foreach ($items as &$item) {
                // Tạo Cart_Item_Id giả để tương thích với giao diện hiện tại
                $item['Cart_Item_Id'] = $item['User_Id'] . '_' . $item['Product_Id'];
                $item['Subtotal'] = $item['Price'] * $item['Quantity'];
                $total += $item['Subtotal'];
            }
            
            return [
                'success' => true, 
                'items' => $items, 
                'total' => $total,
                'count' => count($items),
                'user' => $user // Thêm thông tin người dùng vào kết quả
            ];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage(), 'items' => []];
        }
    }
    
    // Cập nhật số lượng sản phẩm
    public function updateQuantity($cartItemId, $quantity) {
        if (!isset($_SESSION['user_id'])) {
            return ['success' => false, 'message' => 'Vui lòng đăng nhập!'];
        }
        
        try {
            if ($quantity <= 0) {
                return $this->removeFromCart($cartItemId);
            }
            
            // Phân tích Cart_Item_Id để lấy User_Id và Product_Id
            // Format của Cart_Item_Id là: User_Id_Product_Id
            $parts = explode('_', $cartItemId);
            if (count($parts) < 2) {
                return ['success' => false, 'message' => 'ID giỏ hàng không hợp lệ!'];
            }
            
            // Phần tử cuối cùng là Product_Id
            $productId = end($parts);
            
            // Kiểm tra quyền sở hữu và số lượng tồn kho
            $sql = "SELECT c.*, p.Quantity as StockQuantity 
                    FROM Carts c 
                    JOIN Products p ON c.Product_Id = p.Product_Id 
                    WHERE c.Product_Id = ? AND c.User_Id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$productId, $_SESSION['user_id']]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$item) {
                return ['success' => false, 'message' => 'Sản phẩm không tồn tại trong giỏ hàng!'];
            }
            
            if ($quantity > $item['StockQuantity']) {
                return ['success' => false, 'message' => 'Số lượng vượt quá tồn kho!'];
            }
            
            $sql = "UPDATE Carts SET Quantity = ? WHERE User_Id = ? AND Product_Id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$quantity, $_SESSION['user_id'], $productId]);
            
            return ['success' => true, 'message' => 'Đã cập nhật số lượng!'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()];
        }
    }
    
    // Xóa sản phẩm khỏi giỏ hàng
    public function removeFromCart($cartItemId) {
        if (!isset($_SESSION['user_id'])) {
            return ['success' => false, 'message' => 'Vui lòng đăng nhập!'];
        }
        
        try {
            // Phân tích Cart_Item_Id để lấy User_Id và Product_Id
            // Format của Cart_Item_Id là: User_Id_Product_Id
            $parts = explode('_', $cartItemId);
            if (count($parts) < 2) {
                return ['success' => false, 'message' => 'ID giỏ hàng không hợp lệ!'];
            }
            
            // Phần tử cuối cùng là Product_Id
            $productId = end($parts);
            
            // Kiểm tra quyền sở hữu
            $sql = "SELECT * FROM Carts WHERE User_Id = ? AND Product_Id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$_SESSION['user_id'], $productId]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$item) {
                return ['success' => false, 'message' => 'Sản phẩm không tồn tại trong giỏ hàng!'];
            }
            
            $sql = "DELETE FROM Carts WHERE User_Id = ? AND Product_Id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$_SESSION['user_id'], $productId]);
            
            return ['success' => true, 'message' => 'Đã xóa sản phẩm khỏi giỏ hàng!'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()];
        }
    }
    
    // Thanh toán
    public function checkout($shippingAddress, $phone) {
        if (!isset($_SESSION['user_id'])) {
            return ['success' => false, 'message' => 'Vui lòng đăng nhập!'];
        }
        
        try {
            $cartData = $this->getCart();
            if (!$cartData['success'] || empty($cartData['items'])) {
                return ['success' => false, 'message' => 'Giỏ hàng trống!'];
            }
            
            // Tạo đơn hàng với thông tin địa chỉ và số điện thoại
            $orderId = $this->generateOrderId();
            $sql = "INSERT INTO Orders (Order_Id, User_id, Order_date, Status, Shipping_Address, Phone) VALUES (?, ?, GETDATE(), 1, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$orderId, $_SESSION['user_id'], $shippingAddress, $phone]);
            
            // Thêm chi tiết đơn hàng
            foreach ($cartData['items'] as $item) {
                $sql = "INSERT INTO Order_detail (Order_Id, Product_Id, Quantity, Price) VALUES (?, ?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$orderId, $item['Product_Id'], $item['Quantity'], $item['Price']]);
                
                // Cập nhật số lượng tồn kho
                $newStock = $item['StockQuantity'] - $item['Quantity'];
                $sql = "UPDATE Products SET Quantity = ? WHERE Product_Id = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$newStock, $item['Product_Id']]);
            }
            
            // Xóa giỏ hàng
            $sql = "DELETE FROM Carts WHERE User_Id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$_SESSION['user_id']]);
            
            return ['success' => true, 'message' => 'Đặt hàng thành công! Mã đơn hàng: ' . $orderId];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Lỗi hệ thống: ' . $e->getMessage()];
        }
    }
    
    // Tạo ID đơn hàng
    private function generateOrderId() {
        $sql = "SELECT TOP 1 Order_Id FROM Orders ORDER BY Order_Id DESC";
        $stmt = $this->conn->query($sql);
        $lastId = $stmt->fetchColumn();
        
        if ($lastId) {
            return $lastId + 1;
        }
        return 1;
    }
    
    // Lấy số lượng sản phẩm trong giỏ hàng (cho header)
    public function getCartCount() {
        if (!isset($_SESSION['user_id'])) {
            return 0;
        }
        
        try {
            $sql = "SELECT COUNT(*) FROM Carts WHERE User_Id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$_SESSION['user_id']]);
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }
    
    public function render() {
        $message = '';
        $cartData = ['items' => [], 'total' => 0, 'count' => 0];
        
        // Xử lý các action
        if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['action'])) {
                switch ($_POST['action']) {
                    case 'add':
                        if (isset($_POST['product_id'])) {
                            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
                            $result = $this->addToCart($_POST['product_id'], $quantity);
                            $message = $result['message'];
                        }
                        break;
                        
                    case 'update':
                        if (isset($_POST['cart_item_id']) && isset($_POST['quantity'])) {
                            $result = $this->updateQuantity($_POST['cart_item_id'], (int)$_POST['quantity']);
                            $message = $result['message'];
                        }
                        break;
                        
                    case 'remove':
                        if (isset($_POST['cart_item_id'])) {
                            $result = $this->removeFromCart($_POST['cart_item_id']);
                            $message = $result['message'];
                        }
                        break;
                        
                    case 'checkout':
                        if (isset($_POST['shipping_address']) && isset($_POST['phone'])) {
                            $result = $this->checkout($_POST['shipping_address'], $_POST['phone']);
                            $message = $result['message'];
                            if ($result['success']) {
                                // Lấy order ID từ message
                                preg_match('/Mã đơn hàng: (\d+)/', $result['message'], $matches);
                                $orderId = $matches[1] ?? '';
                                // Không thể dùng header() vì đã có output từ header/navigation
                                echo "<script>window.location.href='?page=success&order_id=" . htmlspecialchars($orderId, ENT_QUOTES) . "';</script>";
                                exit;
                            }
                        }
                        break;
                }
            }
        }
        
        // Lấy thông tin giỏ hàng
        $cartData = $this->getCart();
        
        include './views/cart.php';
    }
}

// Khởi tạo và render
$cartController = new CartController($conn);
$cartController->render();
?>