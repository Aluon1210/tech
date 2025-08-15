<div class="main-content">
    <div class="container">
        <h2 class="page-title">Tất cả sản phẩm</h2>

        <!-- Filters Bar -->
        <div class="filter-section">
            <form method="GET" action="?page=products">
                <input type="hidden" name="page" value="products">
                
                <div class="filter-field">
                    <label for="search">Tìm kiếm</label>
                    <input type="text" id="search" name="search" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>" 
                           placeholder="Tên sản phẩm...">
                </div>
                
                <div class="filter-field">
                    <label for="category">Danh mục</label>
                    <select id="category" name="category">
                        <option value="">Tất cả danh mục</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat['Category_Name']); ?>" 
                                    <?php echo ($_GET['category'] ?? '') === $cat['Category_Name'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['Category_Name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-field">
                    <label for="brand">Thương hiệu</label>
                    <select id="brand" name="brand">
                        <option value="">Tất cả thương hiệu</option>
                        <?php foreach ($brands as $brand): ?>
                            <option value="<?php echo htmlspecialchars($brand['Brand_Name']); ?>" 
                                    <?php echo ($_GET['brand'] ?? '') === $brand['Brand_Name'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($brand['Brand_Name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-actions">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Lọc</button>
                    <a href="?page=products" class="btn btn-secondary"><i class="fas fa-times"></i> Xóa bộ lọc</a>
                </div>
            </form>
        </div>

        <!-- Products Grid -->
        <div class="product-grid">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <img src="<?php echo htmlspecialchars($product['Image'] ?? 'assets/images/default-product.jpg'); ?>" 
                             alt="<?php echo htmlspecialchars($product['Name']); ?>" 
                             class="product-image">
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
                                    <form method="post" class="action-form" action="?">
                                        <input type="hidden" name="product_id" value="<?php echo $product['Product_Id']; ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-primary"><i class="fas fa-shopping-cart"></i> Thêm vào giỏ</button>
                                    </form>
                                <?php else: ?>
                                    <a href="?page=login" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Đăng nhập để mua</a>
                                <?php endif; ?>
                                <a href="?page=product-detail&id=<?php echo $product['Product_Id']; ?>" class="btn btn-success-outline"><i class="fas fa-eye"></i> Chi tiết</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <p>Không tìm thấy sản phẩm nào phù hợp.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>