<?php
$pageTitle = "Đặt bàn - Tea House";
$customCss = "booknow.css";
$includeCartScripts = true; // Cần thiết cho Cart Modal
$customJs = ['booknow.js']; // Cần script riêng cho tính năng đặt bàn

include '../views/layouts/Head.php';
include '../views/layouts/Header.php';
?>

<p style="margin-left: 10%; margin-top: 2%">Trang chủ / Đặt bàn</p>
<section class="booknow1">
    <div class="container text-center">
        <div class="head">
            <div class="title">
                <h2>BẠN MUỐN ĐẶT BÀN</h2>
            </div>
            <div class="content">
                <p>Vui lòng nhập vào các form bên dưới để đặt bàn!</p>
            </div>
        </div>
        <form id="bookingForm">
            <div class="row">
                <div class="col-12 col-sm-6 col-md-6">
                    <input
                        type="text"
                        name="name"
                        class="form-group"
                        placeholder="Họ và tên"
                        required
                    />
                </div>
                <div class="col-12 col-sm-6 col-md-6">
                    <input
                        type="text"
                        name="phone"
                        placeholder="Số điện thoại"
                        class="form-group"
                        required
                    />
                </div>
                <div class="col-12 col-sm-6 col-md-6">
                    <select name="occasion" required>
                        <option value="" disabled selected>
                            Có dịp đặc biệt gì không?
                        </option>
                        <option value="Kỷ niệm">Kỷ niệm</option>
                        <option value="Sinh nhật">Sinh nhật</option>
                        <option value="Gặp gỡ bạn bè">Gặp gỡ bạn bè</option>
                        <option value="Khác">Khác</option>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-6">
                    <select name="store" required>
                        <option value="" disabled selected>Cửa Hàng</option>
                        <option value="VKU">VKU</option>
                        <option value="DUE">DUE</option>
                        <option value="DUT">DUT</option>
                        <option value="UED">UED</option>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-6">
                    <label for="date">Ngày</label>
                    <input type="date" name="date" id="date" required />
                </div>
                <div class="col-12 col-sm-6 col-md-6">
                    <label for="time">Thời gian</label>
                    <input type="time" name="time" id="time" required />
                </div>
                <div class="col-xl-12 col-12 mt-4">
                    <input type="text" name="note" placeholder="Nội dung" required />
                </div>

                <button class="btn" type="submit">Đặt bàn ngay</button>
            </div>
        </form>
    </div>
</section>

<div
    class="modal fade"
    id="bookingHistoryModal"
    tabindex="-1"
    aria-labelledby="bookingHistoryModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bookingHistoryModalLabel">
                    Lịch sử đặt bàn
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>
            </div>
            <div class="modal-body" id="bookingHistoryBody">
                </div>
            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Đóng
                </button>
            </div>
        </div>
    </div>
</div>

<?php
include '../views/components/CartModal.php';
include '../views/layouts/Footer.php';
?>