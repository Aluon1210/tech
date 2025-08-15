<?php
/**
 * Logger - Lớp xử lý ghi log cho ứng dụng
 */
class Logger {
    private $logDir;
    private $defaultLogFile;
    
    /**
     * Khởi tạo Logger
     * 
     * @param string $logDir Thư mục chứa file log
     * @param string $defaultLogFile Tên file log mặc định
     */
    public function __construct($logDir = null, $defaultLogFile = null) {
        // Thiết lập thư mục log mặc định nếu không được cung cấp
        $this->logDir = $logDir ?: dirname(__DIR__) . '/logs';
        
        // Tạo thư mục log nếu chưa tồn tại
        if (!is_dir($this->logDir)) {
            mkdir($this->logDir, 0755, true);
        }
        
        // Thiết lập file log mặc định
        $this->defaultLogFile = $defaultLogFile ?: 'app.log';
    }
    
    /**
     * Ghi log vào file
     * 
     * @param string $message Nội dung log
     * @param string $level Mức độ log (INFO, ERROR, WARNING, DEBUG)
     * @param string $logFile Tên file log (nếu khác mặc định)
     * @return bool Trạng thái ghi log
     */
    public function log($message, $level = 'INFO', $logFile = null) {
        // Sử dụng file log mặc định nếu không được chỉ định
        $logFile = $logFile ?: $this->defaultLogFile;
        $logPath = $this->logDir . '/' . $logFile;
        
        // Định dạng thông điệp log
        $timestamp = date('Y-m-d H:i:s');
        $formattedMessage = "[$timestamp] [$level] $message" . PHP_EOL;
        
        // Ghi log vào file
        return file_put_contents($logPath, $formattedMessage, FILE_APPEND);
    }
    
    /**
     * Ghi log thông tin
     * 
     * @param string $message Nội dung log
     * @param string $logFile Tên file log (nếu khác mặc định)
     */
    public function info($message, $logFile = null) {
        return $this->log($message, 'INFO', $logFile);
    }
    
    /**
     * Ghi log lỗi
     * 
     * @param string $message Nội dung log
     * @param string $logFile Tên file log (nếu khác mặc định)
     */
    public function error($message, $logFile = null) {
        return $this->log($message, 'ERROR', $logFile);
    }
    
    /**
     * Ghi log cảnh báo
     * 
     * @param string $message Nội dung log
     * @param string $logFile Tên file log (nếu khác mặc định)
     */
    public function warning($message, $logFile = null) {
        return $this->log($message, 'WARNING', $logFile);
    }
    
    /**
     * Ghi log debug
     * 
     * @param string $message Nội dung log
     * @param string $logFile Tên file log (nếu khác mặc định)
     */
    public function debug($message, $logFile = null) {
        return $this->log($message, 'DEBUG', $logFile);
    }
    
    /**
     * Ghi log hoạt động giỏ hàng
     * 
     * @param int $userId ID người dùng
     * @param int $productId ID sản phẩm
     * @param string $action Hành động (add, update, remove)
     * @param int $quantity Số lượng
     * @param string $status Trạng thái (success, error)
     * @param string $message Thông điệp bổ sung
     */
    public function cartActivity($userId, $productId, $action, $quantity = 1, $status = 'success', $message = '') {
        $logData = [
            'user_id' => $userId,
            'product_id' => $productId,
            'action' => $action,
            'quantity' => $quantity,
            'status' => $status,
            'message' => $message,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
        ];
        
        $logMessage = json_encode($logData);
        return $this->log($logMessage, 'CART', 'cart_activity.log');
    }
}