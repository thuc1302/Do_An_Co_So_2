<header class="bg-info">
    <div class="container" style="padding: 10px">
        <div class="d-flex justify-content-between align-items-center">
            <div class="dropdown">
                <a
                    href="#"
                    class="dropdown-toggle"
                    id="userMenuLink"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                >
                    <i class="fas fa-user"></i>
                </a>
                <ul class="dropdown-menu" aria-labelledby="userMenuLink">
                    <li>
                        <a class="dropdown-item" href="/login.php">Đăng nhập</a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="/register.php">Đăng ký</a>
                    </li>
                    <li>
                        <button
                            id="logoutButton"
                            class="dropdown-item"
                            style="display: none"
                        >
                            Đăng xuất
                        </button>
                    </li>
                </ul>
                <span id="userLogin" style="color: black"></span>
            </div>

            <a
                href="#"
                class="text-dark text-decoration-none position-relative"
                id="cartIcon"
            >
                <i class="fas fa-shopping-cart"></i>
                <span
                    id="cartItemCount"
                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                    >0</span
                >
            </a>
        </div>
    </div>
</header>

<div class="container-fluid bg-light">
    <div class="container">
        <nav class="navbar navbar-expand-sm bg-light navbar-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="/index.php">
                    <img
                        src="./img/logo.webp"
                        alt="Logo"
                        style="width: 100px"
                        class="rounded-pill"
                    />
                </a>
                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavbar"
                >
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavbar">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="/index.php">Trang chủ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/introduce.php">Giới Thiệu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/menu.php">Thực đơn</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a
                                class="nav-link dropdown-toggle"
                                href="#"
                                role="button"
                                data-bs-toggle="dropdown"
                                >Sản phẩm</a
                            >
                            <ul class="dropdown-menu">
                                <li>
                                    <a class="dropdown-item" href="/hottea.php">Trà Nóng</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/cakepage.php">Bánh ngọt</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/Smoothies.html"
                                        >SMOOTHIES</a
                                    >
                                </li>
                                <li>
                                    <a class="dropdown-item" href="/fruittea.php"
                                        >Trà Hoa Quả</a
                                    >
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/news.php">Tin Tức</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/contact.php">Liên hệ</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
</div>