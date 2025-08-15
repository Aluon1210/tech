<?php
// ProductDetailController - Controller cho chi tiết sản phẩm
class ProductDetailController {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }

    // ✅ Lấy thông tin sản phẩm
    public function getProduct($productId) {
        try {
            $sql = "SELECT p.*, c.Category_Name, b.Brand_Name 
                    FROM Products p 
                    LEFT JOIN Categories c ON p.Category_Id = c.Category_Id 
                    LEFT JOIN Brands b ON p.Brand_Id = b.Brand_Id 
                    WHERE p.Product_Id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$productId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    // ✅ Lấy danh sách bình luận của sản phẩm
    public function getComments($productId) {
        try {
            $sql = "SELECT c.*, u.FullName as User_Name, u.UserName 
                    FROM Comments c 
                    LEFT JOIN Users u ON c.User_id = u.User_id 
                    WHERE c.Product_Id = ? 
                    ORDER BY c.Create_at DESC";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$productId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // ✅ Sinh Comment_ID tự động: CM001, CM002,...
    private function generateCommentId() {
        $stmt = $this->conn->query("SELECT TOP 1 Comment_Id FROM Comments ORDER BY Comment_Id DESC");
        
        $lastId = $stmt->fetchColumn();
        return  $lastId ? $lastId + 1 : 1;
    }

    // ✅ Thêm bình luận mới
    public function addComment($productId, $userId, $content) {
        try {
            $commentId = $this->generateCommentId();
            $sql = "INSERT INTO Comments (Comment_Id, Content, User_Id, Product_Id, Create_at) 
                    VALUES (?, ?, ?, ?, GETDATE())";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$commentId, $content, $userId, $productId]);
        } catch (PDOException $e) {
            error_log("Error adding comment: " . $e->getMessage());
            return false;
        }
    }

    // ✅ Xử lý hiển thị sản phẩm + bình luận
    public function render() {
        $message = '';
        $messageType = 'success';

        // Xử lý khi gửi bình luận
        if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
            isset($_POST['comment_content'], $_POST['product_id'], $_SESSION['user_id'])) {

            $product_id = $_POST['product_id'];
            $content = trim($_POST['comment_content']);
            $user_id = $_SESSION['user_id'];

            if ($content === '') {
                $message = 'Vui lòng nhập nội dung bình luận!';
                $messageType = 'danger';
            } else {
                if ($this->addComment($product_id, $user_id, $content)) {
                    $message = 'Bình luận thành công!';
                } else {
                    $message = 'Không thể lưu bình luận!';
                    $messageType = 'danger';
                }
            }
        }

        // Lấy thông tin sản phẩm + bình luận
        $product = null;
        $comments = [];
        if (isset($_GET['id'])) {
            $product_id = $_GET['id'];
            $product = $this->getProduct($product_id);
            $comments = $this->getComments($product_id);
        }

        // Gửi sang view
        include __DIR__ . '/../views/product-detail.php';
    }
}

// Khởi tạo controller và chạy
$productDetailController = new ProductDetailController($conn);
$productDetailController->render();
