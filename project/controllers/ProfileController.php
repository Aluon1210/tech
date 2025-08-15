<?php
// ProfileController - Controller cho thông tin cá nhân
class ProfileController {
    private $conn;
    
    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    public function getUserInfo($userId) {
        try {
            $sql = "SELECT * FROM Users WHERE User_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$userId]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }
    
    public function updateUserInfo($userId, $userData) {
        try {
            $sql = "UPDATE Users SET FullName = ?, Email = ?, Phone = ?, Adress = ? WHERE User_id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $userData['FullName'],
                $userData['Email'],
                $userData['Phone'],
                $userData['Adress'],
                $userId
            ]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
    
    public function render() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ?page=login');
            exit;
        }
        
        $message = '';
        $messageType = '';
        $user = $this->getUserInfo($_SESSION['user_id']);
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userData = [
                'FullName' => $_POST['FullName'] ?? '',
                'Email' => $_POST['Email'] ?? '',
                'Phone' => $_POST['Phone'] ?? '',
                'Adress' => $_POST['Adress'] ?? ''
            ];
            
            if ($this->updateUserInfo($_SESSION['user_id'], $userData)) {
                $message = 'Cập nhật thông tin thành công!';
                $messageType = 'success';
                $_SESSION['fullname'] = $userData['FullName'];
                $user = $this->getUserInfo($_SESSION['user_id']);
            } else {
                $message = 'Có lỗi xảy ra khi cập nhật thông tin!';
                $messageType = 'error';
            }
        }
        
        include './views/profile.php';
    }
}

// Khởi tạo và render
$profileController = new ProfileController($conn);
$profileController->render();
?> 