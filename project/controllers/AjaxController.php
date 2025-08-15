<?php
// AjaxController - Controller cho các request AJAX
class AjaxController {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    // Thêm sản phẩm vào giỏ hàng qua AJAX
    public function addToCart() {
        // Đảm bảo session được start
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Khởi tạo logger
        require_once dirname(__DIR__) . '/config/logger.php';
        $logger = new Logger();
        
        // Debug logging
        error_log("AJAX Cart Debug - Session status: " . session_status());
        error_log("AJAX Cart Debug - User ID: " . ($_SESSION['user_id'] ?? 'NOT SET'));
        
        header('Content-Type: application/json');
        
        // Kiểm tra đăng nhập
        if (!isset($_SESSION['user_id'])) {
            error_log("AJAX Cart Error - User not logged in");
            echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập!']);
            return;
        }
        
        // Kiểm tra phương thức request
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            error_log("AJAX Cart Error - Invalid method: " . $_SERVER['REQUEST_METHOD']);
            echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ!']);
            return;
        }
        
        // Lấy và kiểm tra dữ liệu đầu vào
        $productId = filter_input(INPUT_POST, 'product_id', FILTER_SANITIZE_STRING);
        $quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT) ?: 1;
        
        // Đảm bảo số lượng luôn dương
        $quantity = max(1, $quantity);
        
        error_log("AJAX Cart Debug - Product ID: $productId, Quantity: $quantity");
        
        if (empty($productId)) {
            error_log("AJAX Cart Error - Empty product ID");
            $logger->cartActivity($_SESSION['user_id'], $productId, 'add', $quantity, 'error', 'Thiếu thông tin sản phẩm');
            echo json_encode(['success' => false, 'message' => 'Thiếu thông tin sản phẩm!']);
            return;
        }
        
        try {
            // Kiểm tra sản phẩm tồn tại
            $sql = "SELECT * FROM Products WHERE Product_Id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$productId]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$product) {
                error_log("AJAX Cart Error - Product not found: $productId");
                $logger->cartActivity($_SESSION['user_id'], $productId, 'add', $quantity, 'error', 'Sản phẩm không tồn tại');
                echo json_encode(['success' => false, 'message' => 'Sản phẩm không tồn tại!']);
                return;
            }
            
            error_log("AJAX Cart Debug - Product found: " . $product['Name']);
            
            // Kiểm tra số lượng tồn kho
            if ($product['Quantity'] < $quantity) {
                error_log("AJAX Cart Error - Insufficient stock");
                $logger->cartActivity($_SESSION['user_id'], $productId, 'add', $quantity, 'error', 'Số lượng sản phẩm trong kho không đủ');
                echo json_encode(['success' => false, 'message' => 'Số lượng sản phẩm trong kho không đủ!']);
                return;
            }
            
            // Tìm hoặc tạo giỏ hàng cho user
            $cartId = $this->getOrCreateCart($_SESSION['user_id']);
            error_log("AJAX Cart Debug - Cart ID: $cartId");
            
            // Kiểm tra sản phẩm đã có trong giỏ hàng chưa
            $sql = "SELECT * FROM Cart_detail WHERE Cart_Id = ? AND Product_Id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$cartId, $productId]);
            $existingItem = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($existingItem) {
                // Cập nhật số lượng
                $newQuantity = $existingItem['Quantity'] + $quantity;
                if ($newQuantity > $product['Quantity']) {
                    error_log("AJAX Cart Error - Quantity exceeds stock");
                    $logger->cartActivity($_SESSION['user_id'], $productId, 'update', $quantity, 'error', 'Số lượng vượt quá tồn kho');
                    echo json_encode(['success' => false, 'message' => 'Số lượng vượt quá tồn kho!']);
                    return;
                }
                
                $sql = "UPDATE Cart_detail SET Quantity = ? WHERE Cart_Item_Id = ?";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$newQuantity, $existingItem['Cart_Item_Id']]);
                error_log("AJAX Cart Debug - Updated quantity to: $newQuantity");
                $logger->cartActivity($_SESSION['user_id'], $productId, 'update', $quantity, 'success', "Cập nhật số lượng thành {$newQuantity}");
            } else {
                // Thêm mới vào giỏ hàng
                $cartItemId = $this->generateCartItemId();
                $sql = "INSERT INTO Cart_detail (Cart_Item_Id, Cart_Id, Product_Id, Quantity) VALUES (?, ?, ?, ?)";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([$cartItemId, $cartId, $productId, $quantity]);
                error_log("AJAX Cart Debug - Added new item to cart with ID: $cartItemId");
            }
            
            // Lấy số lượng sản phẩm trong giỏ hàng
            $cartCount = $this->getCartCount($_SESSION['user_id']);
            error_log("AJAX Cart Debug - Total cart count: $cartCount");
            
            // Lấy thông tin sản phẩm để hiển thị thông báo chi tiết hơn
            $productName = htmlspecialchars($product['Name']);
            
            // Ghi log thành công
            $logger->cartActivity(
                $_SESSION['user_id'], 
                $productId, 
                'add', 
                $quantity, 
                'success', 
                "Đã thêm sản phẩm '$productName' vào giỏ hàng thành công. Tổng số sản phẩm: $cartCount"
            );
            
            echo json_encode([
                'success' => true, 
                'message' => "Đã thêm sản phẩm '$productName' vào giỏ hàng!",
                'cartCount' => $cartCount,
                'productName' => $productName
            ]);
            
        } catch (PDOException $e) {
            error_log("AJAX Cart PDO Error: " . $e->getMessage());
            $logger->cartActivity($_SESSION['user_id'], $productId, 'add', $quantity, 'error', 'DB_ERROR: ' . $e->getMessage());
            echo json_encode([
                'success' => false, 
                'message' => 'Lỗi kết nối cơ sở dữ liệu, vui lòng thử lại sau!',
                'error_code' => 'DB_ERROR'
            ]);
        } catch (Exception $e) {
            error_log("AJAX Cart General Error: " . $e->getMessage());
            $logger->cartActivity($_SESSION['user_id'], $productId, 'add', $quantity, 'error', 'GENERAL_ERROR: ' . $e->getMessage());
            echo json_encode([
                'success' => false, 
                'message' => 'Có lỗi xảy ra, vui lòng thử lại!',
                'error_code' => 'GENERAL_ERROR'
            ]);
        }
    }
    
    // Lấy hoặc tạo giỏ hàng cho user
    private function getOrCreateCart($userId) {
        try {
            // Tìm giỏ hàng hiện tại
            $sql = "SELECT Cart_Id FROM Cart WHERE User_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$userId]);
            $cart = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($cart) {
                error_log("AJAX Cart Debug - Found existing cart: " . $cart['Cart_Id']);
                return $cart['Cart_Id'];
            }
            
            // Tạo giỏ hàng mới
            $cartId = $this->generateCartId();
            
            // Sử dụng transaction để đảm bảo tính toàn vẹn dữ liệu
            $this->conn->beginTransaction();
            
            $sql = "INSERT INTO Cart (Cart_Id, User_id, Create_at, Update_at) VALUES (?, ?, GETDATE(), GETDATE())";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$cartId, $userId]);
            
            $this->conn->commit();
            
            error_log("AJAX Cart Debug - Created new cart: $cartId");
            return $cartId;
        } catch (PDOException $e) {
            // Rollback transaction nếu có lỗi
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            error_log("AJAX Cart Error - Failed to create cart: " . $e->getMessage());
            throw $e; // Ném lại ngoại lệ để xử lý ở cấp cao hơn
        }
    }
    
    // Tạo ID giỏ hàng an toàn
    private function generateCartId() {
        try {
            // Sử dụng prepared statement để tránh SQL injection
            $sql = "SELECT TOP 1 Cart_Id FROM Cart ORDER BY Cart_Id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $lastId = $stmt->fetchColumn();
            
            // Nếu có ID cuối cùng, tăng lên 1
            if ($lastId) {
                return (int)$lastId + 1;
            }
            
            // Nếu không có giỏ hàng nào, bắt đầu từ 1
            return 1;
        } catch (PDOException $e) {
            error_log("AJAX Cart Error - Failed to generate cart ID: " . $e->getMessage());
            // Trong trường hợp lỗi, tạo ID ngẫu nhiên để tránh xung đột
            return time() . rand(1000, 9999);
        }
    }
    
    /**
     * Tạo ID mới cho Cart_Item_Id
     * @return string ID mới cho Cart_Item_Id
     */
    private function generateCartItemId() {
        try {
            // Lấy ID cuối cùng từ bảng Cart_detail
            $sql = "SELECT TOP 1 Cart_Item_Id FROM Cart_detail ORDER BY Cart_Item_Id DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $lastId = $stmt->fetch(PDO::FETCH_COLUMN);
            
            if ($lastId) {
                // Nếu có ID cuối cùng, tăng lên 1
                $numericPart = (int)substr($lastId, 2);
                $newNumericPart = $numericPart + 1;
                $newId = 'CI' . str_pad($newNumericPart, 10, '0', STR_PAD_LEFT);
                return $newId;
            } else {
                // Nếu không có ID nào, bắt đầu từ 1
                return 'CI0000000001';
            }
        } catch (PDOException $e) {
            error_log("AJAX Cart Error - Failed to generate cart item ID: " . $e->getMessage());
            // Nếu có lỗi, tạo ID ngẫu nhiên
            return 'CI' . str_pad(mt_rand(1, 9999999999), 10, '0', STR_PAD_LEFT);
        }
    }
    
    // Lấy số lượng sản phẩm trong giỏ hàng
    private function getCartCount($userId) {
        try {
            // Sử dụng truy vấn tối ưu hơn để đếm số lượng sản phẩm
            $sql = "SELECT COUNT(*) FROM Cart_detail cd 
                    JOIN Cart c ON cd.Cart_Id = c.Cart_Id 
                    WHERE c.User_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$userId]);
            $count = $stmt->fetchColumn();
            
            // Đảm bảo trả về số nguyên
            return (int)$count;
        } catch (PDOException $e) {
            error_log("AJAX Cart Count Error: " . $e->getMessage());
            // Trong trường hợp lỗi, trả về 0 để tránh lỗi hiển thị
            return 0;
        } catch (Exception $e) {
            error_log("AJAX Cart Count General Error: " . $e->getMessage());
            return 0;
        }
    }
    
    // Cập nhật số lượng giỏ hàng trong header
    public function updateCartCount() {
        try {
            // Đảm bảo session được start
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            
            header('Content-Type: application/json');
            
            // Kiểm tra nếu có yêu cầu kiểm tra kết nối cơ sở dữ liệu
            if (isset($_GET['check_db']) && $_GET['check_db'] == 1) {
                // Thực hiện truy vấn đơn giản để kiểm tra kết nối
                try {
                    $stmt = $this->conn->query("SELECT 1");
                    $stmt->fetch();
                    
                    echo json_encode([
                        'success' => true,
                        'message' => 'Kết nối cơ sở dữ liệu thành công',
                        'db_status' => 'connected'
                    ]);
                    return;
                } catch (PDOException $e) {
                    error_log("Database Connection Error: " . $e->getMessage());
                    echo json_encode([
                        'success' => false,
                        'message' => 'Không thể kết nối đến cơ sở dữ liệu: ' . $e->getMessage(),
                        'error_code' => 'DB_ERROR',
                        'db_status' => 'disconnected'
                    ]);
                    return;
                }
            }
            
            // Kiểm tra đăng nhập
            if (!isset($_SESSION['user_id'])) {
                echo json_encode([
                    'success' => true,
                    'cartCount' => 0,
                    'message' => 'Người dùng chưa đăng nhập'
                ]);
                return;
            }
            
            // Lấy số lượng sản phẩm trong giỏ hàng
            $cartCount = $this->getCartCount($_SESSION['user_id']);
            
            echo json_encode([
                'success' => true,
                'cartCount' => $cartCount,
                'message' => 'Đã cập nhật số lượng giỏ hàng'
            ]);
        } catch (PDOException $e) {
            error_log("AJAX Update Cart Count Database Error: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'cartCount' => 0,
                'message' => 'Có lỗi xảy ra khi kết nối đến cơ sở dữ liệu',
                'error_code' => 'DB_ERROR'
            ]);
        } catch (Exception $e) {
            error_log("AJAX Update Cart Count Error: " . $e->getMessage());
            echo json_encode([
                'success' => false,
                'cartCount' => 0,
                'message' => 'Có lỗi xảy ra khi cập nhật giỏ hàng',
                'error_code' => 'UPDATE_CART_ERROR'
            ]);
        }
    }
    
    public function render() {
        try {
            // Lấy action từ request và lọc dữ liệu đầu vào
            $action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING) ?? '';
            
            // Xử lý các action khác nhau
            switch ($action) {
                case 'add_to_cart':
                    $this->addToCart();
                    break;
                case 'update_cart_count':
                    $this->updateCartCount();
                    break;
                case 'remove_from_cart':
                    // Chuẩn bị cho tính năng xóa sản phẩm khỏi giỏ hàng trong tương lai
                    header('HTTP/1.1 501 Not Implemented');
                    echo json_encode([
                        'success' => false, 
                        'message' => 'Tính năng đang được phát triển!',
                        'error_code' => 'NOT_IMPLEMENTED'
                    ]);
                    break;
                default:
                    header('HTTP/1.1 404 Not Found');
                    echo json_encode([
                        'success' => false, 
                        'message' => 'Action không tồn tại!',
                        'error_code' => 'INVALID_ACTION'
                    ]);
                    break;
            }
        } catch (Exception $e) {
            // Xử lý lỗi chung
            error_log("AJAX Controller Error: " . $e->getMessage());
            header('HTTP/1.1 500 Internal Server Error');
            echo json_encode([
                'success' => false, 
                'message' => 'Có lỗi xảy ra trong quá trình xử lý yêu cầu!',
                'error_code' => 'GENERAL_ERROR'
            ]);
        }
    }
}

// Khởi tạo và render
$ajaxController = new AjaxController($conn);
$ajaxController->render();
?>