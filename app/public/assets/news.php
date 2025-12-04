<?php
$pageTitle = "Tin Tức - Web bán hàng";
$customCss = "news.css";
$includeCartScripts = false;

include '../views/layouts/Head.php';
include '../views/layouts/Header.php';
?>

<hr style="height: 3px; margin-top: 20px" />
<div class="container">
    <p style="margin-bottom: 50px">
        Trang chủ / <span style="color: #4d8a54">Tin Tức</span>
    </p>
    <div class="row">
        <div class="left-blog col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12">
            <div class="row row_blog_responsive">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12 itembb">
                    <div class="itemblog_big">
                        <div class="thumb">
                            <img src="./img/Tintuc/tt1.webp" alt="" />
                        </div>
                        <div class="content_blog">
                            <h3>
                                Nhâm nhi cà phê bao lâu nhưng bạn tận mắt nhìn kỹ xem hạt cà
                                phê chưa?
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12 itembb">
                    <div class="itemblog_big">
                        <div class="thumb">
                            <img src="./img/Tintuc/tt4.webp" alt="" />
                        </div>
                        <div class="content_blog">
                            <h3>
                                Nhâm nhi cà phê bao lâu nhưng bạn tận mắt nhìn kỹ xem hạt cà
                                phê chưa?
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12 itembb mt-4">
                    <div class="itemblog_big">
                        <div class="thumb">
                            <img src="./img/Tintuc/tt3.webp" alt="" />
                        </div>
                        <div class="content_blog">
                            <h3>
                                Nhâm nhi cà phê bao lâu nhưng bạn tận mắt nhìn kỹ xem hạt cà
                                phê chưa?
                            </h3>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 col-12 itembb mt-4">
                    <div class="itemblog_big">
                        <div class="thumb">
                            <img src="./img/Tintuc/tt2.webp" alt="" />
                        </div>
                        <div class="content_blog">
                            <h3>
                                Uống 1-4 tách cà phê mỗi ngày giúp bệnh nhân ung thư kéo dài
                                sự sống
                            </h3>
                        </div>
                    </div>
                </div>
                </div>
        </div>

        <div class="right_blog col-xl-3 col-lg-3 col-md-12 col-sm-12 col-xs-12">
            <div class="sidebar-category">
                <div class="aside-title">
                    <h2>DANH MỤC TIN TỨC</h2>
                    <hr style="height: 5px;background-color: #4d8a54;width: 100%;">
                </div>
                <div class="aside-content">
                    <nav class="nav-category navbar-toggleable-md">
                        <ul class="nav navbar-pills">
                            <li class="nav-item">
                                <a class="nav-link" href="/index.php">Trang chủ</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/introduce.php">Giới thiệu</a>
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
                                        <a class="dropdown-item" href="/hottea.php"
                                            >Trà Nóng</a
                                        >
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="/cakepage.php"
                                            >Bánh ngọt</a
                                        >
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
                                <a class="nav-link" href="/news.php">Tin tức</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/menu.php">Thực đơn</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/contact.php">Liên hệ</a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
            <div class="about_slidebar" style="margin-top: 40px;">
                <div class="aside-title">
                    <h2>VỀ CHÚNG TÔI</h2>
                    <hr style="height: 5px;background-color: #4d8a54;width: 80%;">
                </div>
                <div class="aside-content"></div>
                <a href="/introduce.php"><img src="./img/Tintuc/tt7.webp" class="asi" alt=""></a>
                <div class="about_sum" style="margin-top: 10px;">
                    <p >
                        Tea House được sinh ra từ niềm đam mê bất tận với lá trà Việt Nam. Chúng tôi đã không ngừng mang đến những sản phẩm trà thơm ngon, sánh đượm trong không gian thoải mái và lịch sự với mức giá hợp lý. 
                    </p>
                    <a href="/introduce.php" class="btn-primary btn">Đọc tiếp</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../views/layouts/Footer.php';
?>