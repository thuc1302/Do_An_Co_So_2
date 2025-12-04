<?php
$pageTitle = "Liên hệ - Web bán hàng";
$customCss = "contact.css";
$includeCartScripts = false; // Không cần script giỏ hàng

include '../views/layouts/Head.php';
include '../views/layouts/Header.php';
?>

<hr style="height: 3px; margin-top: 20px" />
<div class="container">
    <p style="margin-bottom: 50px">
        Trang chủ / <span style="color: #4d8a54">Liên hệ</span>
    </p>
    <div class="row">
        <div class="col-xl-6 col-lg-6 col-sm-12 col-xs-12">
            <div class="left_contact">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3835.7101143804803!2d108.25004342459827!3d15.976507841914545!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x314219b7501de701%3A0xd8f61319afabaab2!2zVHLGsOG7nW5nIMSR4bqhaSBo4buNYyBDTlRULVRUIFZp4buHdCAtIEjDoG4!5e0!3m2!1svi!2s!4v1717684325677!5m2!1svi!2s"
                    width="600"
                    height="550"
                    style="border: 0"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>
        </div>
        <div class="col-xl-6 col-lg-6 col-sm-12 col-xs-12">
            <div class="right_contact">
                <div class="heading">
                    <h4><span>GỬI THÔNG TIN CHO CHÚNG TÔI</span></h4>
                </div>
                <p>
                    Hãy liên hệ ngay với chúng tôi để nhận được nhiều ưu đãi hấp dẫn
                    dành cho bạn!
                </p>
                <div class="time_work">
                    <div class="r">
                        <i class="fa-solid fa-location-dot"></i> <b>Địa chỉ:</b>
                        VKU
                    </div>
                    <div class="r">
                        <i class="fa-solid fa-envelope"></i>
                        <b>Email:</b>Vku@gmail.com
                    </div>
                    <div class="r">
                        <i class="fa-solid fa-phone"></i>
                        <b>Hotline:</b>1900 1800
                    </div>
                </div>
                <div class="form_contact">
                    <form id="contactForm" action="">
                        <input type="text" placeholder="Họ và tên" required />
                        <input type="email" placeholder="Email" required />
                        <input type="text" placeholder="Nội dung" required />
                        <button class="submit">Gửi Thông Tin</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../views/layouts/Footer.php';
?>