
<div class="main-content">
    <div class="container">
        <!-- Thông báo -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?>" style="margin: 20px 0; padding: 15px; border-radius: 5px; background-color: <?php echo $messageType === 'success' ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $messageType === 'success' ? '#155724' : '#721c24'; ?>; border: 1px solid <?php echo $messageType === 'success' ? '#c3e6cb' : '#f5c6cb'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <div style="background: white; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); overflow: hidden; margin: 20px 0;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; padding: 30px;">
                <!-- Product Image -->
                <div>
                    <img src="<?php echo htmlspecialchars($product['Image'] ?? 'assets/images/default-product.jpg'); ?>" 
                         alt="<?php echo htmlspecialchars($product['Name']); ?>" 
                         style="width: 100%; height: 400px; object-fit: cover; border-radius: 10px;">
                </div>
                
                <!-- Product Info -->
                <div>
                    <h1 style="color: #333; margin-bottom: 15px;"><?php echo htmlspecialchars($product['Name']); ?></h1>
                    
                    <div style="font-size: 28px; color: #667eea; font-weight: bold; margin-bottom: 20px;">
                        <?php echo number_format($product['Price']); ?> VNĐ
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <p><strong>Thương hiệu:</strong> <?php echo htmlspecialchars($product['Brand_Name'] ?? 'N/A'); ?></p>
                        <p><strong>Danh mục:</strong> <?php echo htmlspecialchars($product['Category_Name'] ?? 'N/A'); ?></p>
                        <p><strong>Số lượng còn lại:</strong> <?php echo $product['Quantity']; ?> sản phẩm</p>
                    </div>
                    
                    <div style="margin-bottom: 30px;">
                        <h3>Mô tả sản phẩm:</h3>
                        <p style="color: #666; line-height: 1.6;"><?php echo htmlspecialchars($product['Description'] ?? 'Chưa có mô tả.'); ?></p>
                    </div>
                    
                    <div style="display: flex; gap: 15px;">
                        <?php if (isset($_SESSION['user_id'])): ?>
                                <form method="post" style="margin:0;" action="?">
                                    <input type="hidden" name="product_id" value="<?php echo $product['Product_Id']; ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="add-to-cart">
                                        <i class="fas fa-shopping-cart"></i> Thêm vào giỏ
                                    </button>
                                </form>
                            <?php else: ?>
                                <a href="?page=login" class="add-to-cart" style="text-decoration: none; display: inline-block;">
                                    <i class="fas fa-sign-in-alt"></i> Đăng nhập để mua
                                </a>
                            <?php endif; ?>
                        <button style="flex: 1; background: #28a745; color: white; padding: 15px; border: none; border-radius: 25px; cursor: pointer; font-weight: bold;">
                            <i class="fas fa-heart"></i> Yêu thích
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Comments Section -->
        <div style="background: white; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); overflow: hidden; margin: 20px 0; padding: 30px;">
            <h2 style="color: #333; margin-bottom: 20px;">Bình luận về sản phẩm</h2>
            
            <!-- Add Comment Form -->
            <div style="margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 20px;">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <form id="comment-form" method="post" action="?page=product-detail&id=<?php echo $product['Product_Id']; ?>">
                        <input type="hidden" name="product_id" value="<?php echo $product['Product_Id']; ?>">
                        <div style="margin-bottom: 15px;">
                            <label for="comment_content" style="display: block; margin-bottom: 5px; font-weight: bold;">Viết bình luận của bạn:</label>
                            <textarea id="comment_content" name="comment_content" rows="4" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; resize: vertical;"></textarea>
                        </div>
                        <button type="submit" id="submit-comment" style="background: #667eea; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">
                            <i class="fas fa-paper-plane"></i> Gửi bình luận
                        </button>
                    </form>
                <?php else: ?>
                    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; text-align: center;">
                        <p>Vui lòng <a href="?page=login" style="color: #667eea; text-decoration: none; font-weight: bold;">đăng nhập</a> để bình luận về sản phẩm này.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Comments List -->
            <div class="comments-list">
                <?php if (!empty($comments)): ?>
                    <?php foreach ($comments as $comment): ?>
                        <div style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #eee;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                                <div style="font-weight: bold; color: #333;">
                                    <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($comment['User_Name'] ?? $comment['UserName']); ?>
                                </div>
                                <div style="color: #6c757d; font-size: 0.9em;">
                                    <i class="fas fa-clock"></i> <?php echo date('d/m/Y H:i', strtotime($comment['Create_at'])); ?>
                                </div>
                            </div>
                            <div style="color: #333; line-height: 1.5;">
                                <?php echo htmlspecialchars($comment['Content']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="no-comments-message" style="text-align: center; padding: 20px; color: #6c757d;">
                        <p>Chưa có bình luận nào cho sản phẩm này. Hãy là người đầu tiên bình luận!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Back to Products -->
        <div style="text-align: center; margin: 30px 0;">
            <a href="?page=products" style="background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
                <i class="fas fa-arrow-left"></i> Quay lại danh sách sản phẩm
            </a>
        </div>
    </div>
</div>

<!-- Toast notification -->
<div id="toast" style="position: fixed; top: 20px; right: 20px; background: #333; color: white; padding: 15px 20px; border-radius: 5px; z-index: 1000; display: none; max-width: 300px;">
    <span id="toast-message"></span>
</div>

<script>
function addComment(event) {
    event.preventDefault();
    
    // Lấy dữ liệu từ form
    const form = document.getElementById('comment-form');
    const productId = form.querySelector('input[name="product_id"]').value;
    const commentContent = document.getElementById('comment_content').value;
    
    // Kiểm tra nội dung bình luận
    if (!commentContent.trim()) {
        showToast('Vui lòng nhập nội dung bình luận!', 'error');
        return;
    }
    
    // Hiển thị loading
    const button = document.getElementById('submit-comment');
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang gửi...';
    button.disabled = true;
    
    // Gửi AJAX request
    fetch('index.php?page=comment-ajax&action=add_comment', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + encodeURIComponent(productId) + '&comment_content=' + encodeURIComponent(commentContent)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Hiển thị thông báo thành công
            showToast(data.message, 'success');
            
            // Thêm bình luận mới vào danh sách
            addCommentToList(data.comment);
            
            // Xóa nội dung bình luận
            document.getElementById('comment_content').value = '';
            
            // Reset button
            button.innerHTML = '<i class="fas fa-check"></i> Đã gửi';
            setTimeout(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            }, 2000);
        } else {
            // Hiển thị thông báo lỗi
            showToast(data.message || 'Có lỗi xảy ra!', 'error');
            
            // Reset button
            button.innerHTML = originalText;
            button.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Có lỗi xảy ra, vui lòng thử lại!', 'error');
        
        // Reset button
        button.innerHTML = originalText;
        button.disabled = false;
    });
}

function addCommentToList(comment) {
    // Tạo phần tử bình luận mới
    const commentElement = document.createElement('div');
    commentElement.style.marginBottom = '20px';
    commentElement.style.paddingBottom = '20px';
    commentElement.style.borderBottom = '1px solid #eee';
    
    // Định dạng thời gian
    const commentDate = new Date(comment.Create_at);
    const formattedDate = commentDate.toLocaleDateString('vi-VN') + ' ' + commentDate.toLocaleTimeString('vi-VN', {hour: '2-digit', minute:'2-digit'});
    
    // Thêm nội dung HTML
    commentElement.innerHTML = `
        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
            <div style="font-weight: bold; color: #333;">
                <i class="fas fa-user-circle"></i> ${comment.User_Name || comment.UserName}
            </div>
            <div style="color: #6c757d; font-size: 0.9em;">
                <i class="fas fa-clock"></i> ${formattedDate}
            </div>
        </div>
        <div style="color: #333; line-height: 1.5;">
            ${comment.Content}
        </div>
    `;
    
    // Thêm vào đầu danh sách bình luận
    const commentsList = document.querySelector('.comments-list');
    
    // Kiểm tra nếu có thông báo "Chưa có bình luận nào"
    const noCommentsMessage = document.querySelector('.no-comments-message');
    if (noCommentsMessage) {
        noCommentsMessage.remove();
    }
    
    // Thêm bình luận mới vào đầu danh sách
    commentsList.insertBefore(commentElement, commentsList.firstChild);
}

function addToCart(productId, productName, event) {
    // Hiển thị loading
    const button = event.currentTarget;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang thêm...';
    button.disabled = true;
    
    // Gửi AJAX request
    fetch('?page=ajax&action=add_to_cart', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + encodeURIComponent(productId) + '&quantity=1'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Hiển thị thông báo thành công
            showToast(data.message, 'success');
            
            // Cập nhật số lượng giỏ hàng trong header
            updateCartCount(data.cartCount);
            
            // Reset button
            button.innerHTML = '<i class="fas fa-check"></i> Đã thêm';
            setTimeout(() => {
                button.innerHTML = originalText;
                button.disabled = false;
            }, 2000);
        } else {
            // Hiển thị thông báo lỗi
            showToast(data.message || 'Có lỗi xảy ra!', 'error');
            
            // Reset button
            button.innerHTML = originalText;
            button.disabled = false;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Có lỗi xảy ra, vui lòng thử lại!', 'error');
        
        // Reset button
        button.innerHTML = originalText;
        button.disabled = false;
    });
}

function showToast(message, type = 'info') {
    const toast = document.getElementById('toast');
    const toastMessage = document.getElementById('toast-message');
    
    // Set message và style
    toastMessage.textContent = message;
    
    if (type === 'success') {
        toast.style.background = '#28a745';
    } else if (type === 'error') {
        toast.style.background = '#dc3545';
    } else {
        toast.style.background = '#333';
    }
    
    // Hiển thị toast
    toast.style.display = 'block';
    
    // Tự động ẩn sau 3 giây
    setTimeout(() => {
        toast.style.display = 'none';
    }, 3000);
}

function updateCartCount(count) {
    // Cập nhật số lượng trong header
    const cartCountElements = document.querySelectorAll('.cart-count');
    cartCountElements.forEach(element)
        element.textContent = count;
    // Cập nhật số lượng trong dropdown menu
    const dropdownCartCount = document.querySelector('.user-dropdown .dropdown-item span');
    if (dropdownCartCount) {
        if (count > 0) {unt = document.querySelector('.user-dropdown .dropdown-item span');
            dropdownCartCount.textContent = count;
            dropdownCartCount.style.display = 'inline';
        } else {downCartCount.textContent = count;
            dropdownCartCount.style.display = 'none';
    
          dropdownCartCount.style.display = 'none';
          } 
       }
    }
</script>

<style>
.add-to-cart {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 25px;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.3s ease;
}
.add-to-cart:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}
.add-to-cart:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none !important;
    box-shadow: none !important;
}
</style>