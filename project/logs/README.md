# Thư mục Logs

Thư mục này chứa các file log của ứng dụng, bao gồm:

## Các file log

- `cart_activity.log`: Ghi lại tất cả hoạt động liên quan đến giỏ hàng (thêm, cập nhật, xóa sản phẩm)
- `app.log`: Log chung của ứng dụng

## Định dạng log

Các file log có định dạng:

```
[TIMESTAMP] [LEVEL] JSON_DATA
```

Trong đó:
- `TIMESTAMP`: Thời gian ghi log (định dạng Y-m-d H:i:s)
- `LEVEL`: Mức độ log (INFO, ERROR, WARNING, DEBUG, CART, etc.)
- `JSON_DATA`: Dữ liệu log dạng JSON

## Quản lý log

Các file log có thể được xem qua trang quản trị:
- Nhật ký giỏ hàng: `index.php?page=admin-cart-logs`

## Lưu ý

- Các file log có thể trở nên rất lớn theo thời gian, nên cần có kế hoạch xoay vòng log
- Thông tin nhạy cảm như mật khẩu không nên được ghi vào log
- Đảm bảo thư mục logs có quyền ghi cho web server