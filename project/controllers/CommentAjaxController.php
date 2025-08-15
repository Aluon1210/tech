<?php


// CommentAjaxController - Controller cho các request AJAX liên quan đến bình luận
class CommentAjaxController {
    private $conn;
    private $logger;
    
    public function __construct() {
        $db =  require '../config/connection.php';
        $this->conn = $db->getConnection();
        $this->logger = new Logger();
     }
    
    // Thêm bình luận qua AJAX
    public function addComment() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    header('Content-Type: application/json');
    
    // Kiểm tra đăng nhập
    if (!isset($_SESSION['user_id'])) {
        $this->logger->error("Comment AJAX Error - User not logged in");
        echo json_encode(['success' => false, 'message' => 'Vui lòng đăng nhập để bình luận!']);
        return;
    }
    
    // Kiểm tra phương thức request
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $this->logger->error("Comment AJAX Error - Invalid method: " . $_SERVER['REQUEST_METHOD']);
        echo json_encode(['success' => false, 'message' => 'Phương thức không hợp lệ!']);
        return;
    }
    
    // Lấy và kiểm tra dữ liệu đầu vào
    $productId = filter_input(INPUT_POST, 'product_id', FILTER_SANITIZE_STRING);
    $content = trim(filter_input(INPUT_POST, 'comment_content', FILTER_SANITIZE_STRING));
    
    $this->logger->log("Comment AJAX Debug - Product ID: $productId, Content: $content, User ID: {$_SESSION['user_id']}");
    
    if (empty($productId)) {
        $this->logger->error("Comment AJAX Error - Empty product ID");
        echo json_encode(['success' => false, 'message' => 'Thiếu thông tin sản phẩm!']);
        return;
    }
    
    if (empty($content)) {
        $this->logger->error("Comment AJAX Error - Empty comment content");
        echo json_encode(['success' => false, 'message' => 'Nội dung bình luận không được để trống!']);
        return;
    }
    
    try {
        // Bắt đầu transaction
        $this->conn->beginTransaction();
        
        // Kiểm tra sản phẩm tồn tại
        $sql = "SELECT Product_Id, Name FROM Products WHERE Product_Id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$product) {
            $this->logger->error("Comment AJAX Error - Product not found: $productId");
            echo json_encode(['success' => false, 'message' => 'Sản phẩm không tồn tại!']);
            $this->conn->rollBack();
            return;
        }
        
        $this->logger->log("Comment AJAX Debug - Product found: {$product['Name']}");
        
        // Tạo Comment_Id
        $commentId = $this->generateCommentId();
        
        // Thêm bình luận
        $sql = "INSERT INTO Comments (Comment_Id, Product_Id, User_id, Content, Create_at) VALUES (?, ?, ?, ?, GETDATE())";
        $stmt = $this->conn->prepare($sql);
        $result = $stmt->execute([$commentId, $productId, $_SESSION['user_id'], $content]);
        
        if (!$result) {
            $errorInfo = $stmt->errorInfo();
            $this->logger->error("Comment AJAX SQL Error: " . json_encode($errorInfo));
            echo json_encode(['success' => false, 'message' => 'Lỗi khi thêm bình luận: ' . $errorInfo[2]]);
            $this->conn->rollBack();
            return;
        }
        
        // Lấy thông tin người dùng
        $sql = "SELECT User_Name FROM Users WHERE User_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            $this->logger->error("Comment AJAX Error - User not found: {$_SESSION['user_id']}");
            echo json_encode(['success' => false, 'message' => 'Không tìm thấy thông tin người dùng!']);
            $this->conn->rollBack();
            return;
        }
        
        // Lấy thời gian hiện tại
        $sql = "SELECT GETDATE() AS current_time";
        $stmt = $this->conn->query($sql);
        $timeResult = $stmt->fetch(PDO::FETCH_ASSOC);
        $currentTime = $timeResult['current_time'];
        
        // Commit transaction
        $this->conn->commit();
        
        // Trả về dữ liệu bình luận
        echo json_encode([
            'success' => true,
            'message' => 'Bình luận đã được thêm thành công!',
            'comment' => [
                'Comment_Id' => $commentId,
                'Product_Id' => $productId,
                'User_Id' => $_SESSION['user_id'],
                'User_Name' => $user['User_Name'],
                'Content' => $content,
                'Create_at' => $currentTime,
            ]
        ]);
        
        $this->logger->log("User {$_SESSION['user_id']} added comment to product {$productId}");
        
    } catch (PDOException $e) {
        $this->conn->rollBack();
        $this->logger->error("Comment AJAX PDO Error: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'Lỗi kết nối cơ sở dữ liệu: ' . $e->getMessage(),
            'error_code' => 'DB_ERROR'
        ]);
    } catch (Exception $e) {
        $this->conn->rollBack();
        $this->logger->error("Comment AJAX General Error: " . $e->getMessage());
        echo json_encode([
            'success' => false,
            'message' => 'Có lỗi xảy ra: ' . $e->getMessage(),
            'error_code' => 'GENERAL_ERROR'
        ]);
    }
}
    
    /**
     * Tạo ID bình luận mới
     * @return string ID bình luận mới
     */
    private function generateCommentId() {
        try {
            // Lấy ID bình luận cuối cùng
            $sql = "SELECT TOP 1 Comment_Id FROM Comments ORDER BY Comment_Id DESC";
            $stmt = $this->conn->query($sql);
            $lastComment = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($lastComment) {
                // Nếu đã có bình luận, tăng ID lên 1
                $lastId = (int)substr($lastComment['Comment_Id'], 2); // Bỏ 'CM' ở đầu
                $newId = $lastId + 1;
                return 'CM' . str_pad($newId, 6, '0', STR_PAD_LEFT);
            } else {
                // Nếu chưa có bình luận nào, bắt đầu từ CM000001
                return 'CM000001';
            }
        } catch (Exception $e) {
            // Nếu có lỗi, tạo ID ngẫu nhiên
            $this->logger->error("Error generating comment ID: " . $e->getMessage());
            return 'CM' . str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
        }
    }
    
    public function render() {
        try {
            // Lấy action từ request và lọc dữ liệu đầu vào
            $action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING) ?? '';
            
            // Xử lý các action khác nhau
            switch ($action) {
                case 'add_comment':
                    $this->addComment();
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
            $this->logger->error("Comment AJAX Controller Error: " . $e->getMessage());
            header('HTTP/1.1 500 Internal Server Error');
            echo json_encode([
                'success' => false, 
                'message' => 'Có lỗi xảy ra trong quá trình xử lý yêu cầu!',
                'error_code' => 'GENERAL_ERROR'
            ]);
        }
    }
}

?>