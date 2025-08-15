<div class="main-content">
    <!-- All Products -->
    <section class="container">
        <h2 class="home-title">Tất cả sản phẩm</h2>
        <div class="product-grid">
            <?php if (!empty($allProducts)): ?>
                <?php foreach ($allProducts as $product): ?>
                    <div class="product-card">
                        <img 
                            src="<?php echo htmlspecialchars($product['Image'] ?? 'assets/images/default-product.jpg'); ?>" 
                            alt="<?php echo htmlspecialchars($product['Name']); ?>" 
                            class="product-image"
                        >
                        <div class="product-info">
                            <h3 class="product-title"><?php echo htmlspecialchars($product['Name']); ?></h3>
                            <p class="product-price"><?php echo number_format($product['Price']); ?> VNĐ</p>

                            <div class="product-meta">
                                <div class="meta-row"><span class="meta-label">Thương hiệu:</span><span class="meta-value"><?php echo htmlspecialchars($product['Brand_Name'] ?? 'N/A'); ?></span></div>
                                <div class="meta-row"><span class="meta-label">Danh mục:</span><span class="meta-value"><?php echo htmlspecialchars($product['Category_Name'] ?? 'N/A'); ?></span></div>
                                <div class="meta-row"><span class="meta-label">Còn lại:</span><span class="meta-value"><?php echo (int)($product['Quantity'] ?? 0); ?> sản phẩm</span></div>
                            </div>

                            <div class="product-actions">
                                <?php if (isset($_SESSION['user_id'])): ?>
                                    <form method="post" action="?" class="action-form">
                                        <input type="hidden" name="product_id" value="<?php echo $product['Product_Id']; ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-shopping-cart"></i>
                                            Thêm vào giỏ
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <a href="?page=login" class="btn btn-primary">
                                        <i class="fas fa-sign-in-alt"></i>
                                        Đăng nhập để mua
                                    </a>
                                <?php endif; ?>

                                <a href="?page=product-detail&id=<?php echo $product['Product_Id']; ?>" class="btn btn-success-outline">
                                    <i class="fas fa-eye"></i>
                                    Chi tiết
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>Chưa có sản phẩm nào.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>

<!-- Toast notification -->
<div id="toast" style="position: fixed; top: 20px; right: 20px; background: #333; color: white; padding: 15px 20px; border-radius: 5px; z-index: 1000; display: none; max-width: 300px;">
    <span id="toast-message"></span>
    </div>


<style>
/* Page title */
.home-title {
    text-align: center;
    margin: 30px 0 10px;
    color: #333;
    font-size: 28px;
}

/* Card refresh */
.product-card {
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
    transition: transform .25s ease, box-shadow .25s ease;
    display: flex;
    flex-direction: column;
}

.product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.12);
}

.product-image {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-radius: 12px;
    margin-bottom: 16px;
}

.product-title {
    color: #1e293b;
    margin: 0 0 6px 0;
    font-size: 18px;
    font-weight: 700;
}

.product-price {
    color: #6c63ff;
    font-size: 18px;
    font-weight: 700;
    margin: 6px 0 12px;
}

.product-meta { margin: 8px 0 14px; }
.meta-row { display: flex; gap: 6px; margin: 6px 0; font-size: 14px; color: #475569; }
.meta-label { font-weight: 600; color: #334155; }
.meta-value { color: #111827; }

.product-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
.action-form { margin: 0; }

.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: 0;
    border-radius: 28px;
    padding: 10px 18px;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
}

.btn:active { transform: translateY(0); }

.btn-primary {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: #fff;
    box-shadow: 0 6px 18px rgba(102, 126, 234, .3);
}

.btn-primary:hover {
    box-shadow: 0 8px 26px rgba(102, 126, 234, .45);
    transform: translateY(-2px);
}

.btn-success-outline {
    background: #e6f6ec;
    color: #198754;
}

.btn-success-outline:hover {
    background: #d9f2e5;
    transform: translateY(-2px);
}

.empty-state { text-align: center; grid-column: 1 / -1; padding: 50px; color: #475569; }

#toast { animation: slideIn .3s ease; }
@keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }

/* Mobile tweaks */
@media (max-width: 576px) {
    .home-title { font-size: 22px; margin: 20px 0 10px; }
    .product-card { padding: 14px; border-radius: 14px; }
    .product-image { height: 180px; border-radius: 10px; }
    .meta-row { font-size: 13px; }
    .product-actions { flex-direction: column; }
    .btn { width: 100%; justify-content: center; padding: 12px 16px; }
}
</style>
<?php

// Xử lý thêm sản phẩm vào giỏ hàng
function addToCart($conn, $product_Id, $user_id, $quantity = 1) {
    try {
        // Tìm hoặc tạo giỏ hàng cho user
        $cartId = getOrCreateCart($conn, $user_id);
        
        // Kiểm tra sản phẩm đã có trong giỏ hàng chưa
        $sql = "SELECT * FROM Cart WHERE Cart_Id = ? AND Product_Id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$cartId, $product_Id]);
        $existingItem = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($existingItem) {
            // Cập nhật số lượng nếu đã có
            $newQuantity = $existingItem['Quantity'] + $quantity;
            $sql = "UPDATE Cart SET Quantity = ? WHERE Cart_Item_Id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$newQuantity, $existingItem['Cart_Item_Id']]);
        } else {
            // Thêm mới vào giỏ hàng
            $cartItemId = generateCartItemId($conn);
            $sql = "INSERT INTO Cart (Cart_Item_Id, Cart_Id, Product_Id, Quantity) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$cartItemId, $cartId, $product_Id, $quantity]);
        }

        // Thông báo toast
        echo "<script>
            document.getElementById('toast-message').innerText = 'Đã thêm vào giỏ hàng!';
            document.getElementById('toast').style.display = 'block';
            setTimeout(() => { document.getElementById('toast').style.display = 'none'; }, 3000);
        </script>";
    } catch (Exception $e) {
        echo "Lỗi khi thêm sản phẩm vào giỏ hàng: " . $e->getMessage();
    }
}

// Tìm hoặc tạo giỏ hàng cho user
function getOrCreateCart($conn, $userId) {
    try {
        // Tìm giỏ hàng hiện tại
        $sql = "SELECT Cart_Id FROM Carts WHERE User_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$userId]);
        $cart = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($cart) {
            return $cart['Cart_Id'];
        }
        
        // Tạo giỏ hàng mới
        $cartId = generateCartId($conn);
        
        // Sử dụng transaction để đảm bảo tính toàn vẹn dữ liệu
        $conn->beginTransaction();
        
        $sql = "INSERT INTO Carts (Cart_Id, User_id, Create_at, Update_at) VALUES (?, ?, GETDATE(), GETDATE())";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$cartId, $userId]);
        
        $conn->commit();
        
        return $cartId;
    } catch (PDOException $e) {
        // Rollback transaction nếu có lỗi
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        throw $e;
    }
}

// Tạo ID mới cho Cart
function generateCartId($conn) {
    try {
        // Lấy ID cuối cùng từ bảng Cart
        $sql = "SELECT TOP 1 Cart_Id FROM Carts ORDER BY Cart_Id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $lastId = $stmt->fetch(PDO::FETCH_COLUMN);
        
        if ($lastId) {
            // Nếu có ID cuối cùng, tăng lên 1
            $numericPart = (int)substr($lastId, 2);
            $newNumericPart = $numericPart + 1;
            $newId = 'GH' . str_pad($newNumericPart, 10, '0', STR_PAD_LEFT);
            return $newId;
        } else {
            // Nếu không có ID nào, bắt đầu từ 1
            return 'GH0000000001';
        }
    } catch (PDOException $e) {
        // Nếu có lỗi, tạo ID ngẫu nhiên
        return 'GH' . str_pad(mt_rand(1, 9999999999), 10, '0', STR_PAD_LEFT);
    }
}

// Tạo ID mới cho Cart_Item_Id
function generateCartItemId($conn) {
    try {
        // Lấy ID cuối cùng từ bảng Cart_detail
        $sql = "SELECT TOP 1 Cart_Item_Id FROM Cart_detail ORDER BY Cart_Item_Id DESC";

        $stmt = $conn->prepare($sql);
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
        // Nếu có lỗi, tạo ID ngẫu nhiên
        return 'CI' . str_pad(mt_rand(1, 9999999999), 10, '0', STR_PAD_LEFT);
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'], $_SESSION['user_id'])) {
    $productId = (int) $_POST['product_id'];
    $quantity = (int) ($_POST['quantity'] ?? 1);
    $userId = (int) $_SESSION['user_id'];

    addToCart($conn, $productId, $userId, $quantity);
}



?>

<?php if (!empty($_SESSION['cart_success'])): ?>
    <script>
        alert('<?php echo $_SESSION['cart_success']; ?>');
    </script>
    <?php unset($_SESSION['cart_success']); ?>
<?php endif; ?>

