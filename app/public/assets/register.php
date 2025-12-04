<?php
$pageTitle = "Đăng ký - Web bán hàng";
$customCss = "loginandregister.css";
$includeCartScripts = false;
$customJs = ['register.js'];

include '../views/layouts/Head.php';
// Không include Header/Footer để giữ nguyên bố cục độc lập của trang register

?>
<div
    class="container d-flex justify-content-center align-items-center"
    style="height: 100vh"
>
    <form id="formRegister">
        <h3 class="text-center">ĐĂNG KÝ TÀI KHOẢN</h3>
        <div class="mb-3 mt-3">
            <label for="userName" class="form-label">Họ và tên:</label>
            <div class="input-group">
                <input
                    type="text"
                    class="form-control"
                    id="userName"
                    placeholder=" Nhập họ và tên"
                />
                <span class="input-group-text"><i class="far fa-user"></i></span>
            </div>
            <div id="userNameEroll" style="color: red; display: none">
                Tên không được để trống
            </div>
        </div>

        <div class="mb-3 mt-3">
            <label for="email" class="form-label">Email:</label>
            <div class="input-group">
                <input
                    type="email"
                    class="form-control"
                    id="email"
                    placeholder="Nhập email"
                />
                <span class="input-group-text"
                    ><i class="far fa-envelope"></i
                ></span>
            </div>
            <div id="emailEroll" style="color: red; display: none">
                Email không được để trống
            </div>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Mật khẩu:</label>
            <div class="input-group">
                <input
                    type="password"
                    class="form-control"
                    id="password"
                    placeholder="Nhập mật khẩu"
                />
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
            </div>
            <div id="passwordEroll" style="color: red; display: none">
                Vui lòng nhập mật khẩu
            </div>
        </div>

        <div class="mb-3">
            <label for="rePassword" class="form-label">Nhập lại mật khẩu:</label>
            <div class="input-group">
                <input
                    type="password"
                    class="form-control"
                    id="rePassword"
                    placeholder="Nhập lại mật khẩu"
                />
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
            </div>
            <div id="rePasswordEroll" style="color: red; display: none">
                Vui lòng nhập mật khẩu
            </div>
        </div>

        <button type="submit" style="width: 100%" class="btn btn-primary">
            Đăng ký
        </button>
        <p class="text-center">
            Bạn đã có tài khoản ? <a href="/login.php">Đăng nhập</a>
        </p>
    </form>
</div>

<script src="https://unpkg.com/uuid@9.0.0/dist/index.js"></script>
<?php
if (!empty($customJs) && is_array($customJs)) {
    foreach ($customJs as $script) {
        echo "<script src=\"/assets/Js/{$script}\"></script>";
    }
}
?>
</body>
</html>