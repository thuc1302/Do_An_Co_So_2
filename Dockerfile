# Sử dụng base image là PHP 8.2 với Apache
FROM php:8.2-apache

# Cài đặt các extension PHP cần thiết cho MySQL (pdo_mysql) và các tiện ích khác
# Cần cài thêm mysqli nếu bạn muốn sử dụng cả hai extension
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Kích hoạt module rewrite của Apache (cần thiết cho MVC Routing trong .htaccess)
RUN a2enmod rewrite

# Cấu hình Apache DocumentRoot:
# Trỏ DocumentRoot của Apache sang thư mục public trong cấu trúc dự án.
RUN sed -i 's!/var/www/html!/var/www/html/app/public!g' /etc/apache2/sites-available/000-default.conf

# Thiết lập Work Directory mặc định (đặt là thư mục gốc của dự án)
WORKDIR /var/www/html

# Sao chép toàn bộ source code vào container
# Code được mount thông qua docker-compose, nhưng việc copy này đảm bảo cấu trúc thư mục được thiết lập
COPY . /var/www/html

# Sao chép file .htaccess vào thư mục public để xử lý routing MVC
# Dòng này giả định file .htaccess nằm ở thư mục gốc của dự án (./.htaccess)
# và cần được đặt vào DocumentRoot mới là /var/www/html/app/public
COPY .htaccess /var/www/html/app/public/.htaccess

# Cấu hình Apache để sử dụng index.php làm file mặc định trong DocumentRoot
# (Cấu hình này đã có sẵn, nhưng có thể ghi đè/bổ sung để chắc chắn)
RUN echo "DirectoryIndex index.php" > /etc/apache2/conf-available/dir.conf
RUN a2enconf dir

# Mở cổng 80 (đã được map sang 1019 trong compose.yaml)
EXPOSE 80