<?php
$pageTitle = "Thanh toán - Tea House";
$customCss = "style.css"; // CSS chung
$includeCartScripts = true;
$customJs = ['checkout.js'];

include '../views/layouts/Head.php';
include '../views/layouts/Header.php';
?>

<div class="container my-5">
    <h2 class="text-center mb-4">Thanh toán</h2>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Đơn hàng của bạn</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th>Số lượng</th>
                                <th>Đơn giá</th>
                                <th>Thành tiền</th>
                            </tr>
                        </thead>
                        <tbody id="checkoutItems">
                            </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end">
                                    <strong>Tổng cộng:</strong>
                                </td>
                                <td><strong id="totalAmount">0đ</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Thông tin thanh toán</h5>
                </div>
                <div class="card-body">
                    <form id="checkoutForm">
                        <div class="mb-3">
                            <label for="fullName" class="form-label">Họ và tên</label>
                            <input
                                type="text"
                                class="form-control"
                                id="fullName"
                                name="fullName"
                                required
                            />
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                required
                            />
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Số điện thoại</label>
                            <input
                                type="tel"
                                class="form-control"
                                id="phone"
                                name="phone"
                                required
                            />
                        </div>
                        <div class="mb-3">
                            <label for="address" class="form-label"
                                >Địa chỉ giao hàng</label
                            >
                            <textarea
                                class="form-control"
                                id="address"
                                name="address"
                                rows="3"
                                required
                            ></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phương thức thanh toán</label>
                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="radio"
                                    name="paymentMethod"
                                    id="cod"
                                    value="cod"
                                    checked
                                />
                                <label class="form-check-label" for="cod">
                                    Thanh toán khi nhận hàng (COD)
                                </label>
                            </div>
                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="radio"
                                    name="paymentMethod"
                                    id="banking"
                                    value="banking"
                                />
                                <label class="form-check-label" for="banking">
                                    Chuyển khoản ngân hàng
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            Đặt hàng
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../views/layouts/Footer.php';
?>