<?php
$pageTitle = "Đăng nhập - Web bán hàng";
$customCss = "loginandregister.css";
$includeCartScripts = false; // Không cần scripts giỏ hàng
$customJs = ['login.js'];

include '../views/layouts/Head.php';
// Không include Header/Footer để giữ nguyên bố cục độc lập của trang login

?>
<div
    class="container d-flex justify-content-center align-items-center"
    style="height: 100vh"
>
    <form id="formLogin" style="width: 400px">
        <h3 class="text-center">ĐĂNG NHẬP TÀI KHOẢN</h3>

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
        </div>
        <div
            id="alertEroll"
            style="display: none"
            class="alert alert-danger"
            role="alert"
        >
            Email và mật khẩu không đúng
        </div>
        <button type="submit" style="width: 100%" class="btn btn-primary">
            Đăng nhập
        </button>
        <p class="text-center">
            Bạn chưa có tài khoản ? <a href="/register.php">Đăng ký</a>
        </p>
    </form>
</div>
<?php
// Scripts riêng
if (!empty($customJs) && is_array($customJs)) {
    foreach ($customJs as $script) {
        echo "<script src=\"/assets/Js/{$script}\"></script>";
    }
}
?>
</body>
</html>