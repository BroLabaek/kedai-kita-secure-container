# Image dasar: PHP 8.2 dengan web server Apache
FROM php:8.2-apache

# Memperbarui paket sistem agar celah keamanan yang sudah punya perbaikan tertutup
RUN apt-get update && apt-get upgrade -y && rm -rf /var/lib/apt/lists/*

# Memasang ekstensi mysqli agar PHP bisa terhubung ke MySQL
RUN docker-php-ext-install mysqli

# Folder kerja di dalam container (tempat Apache membaca file web)
WORKDIR /var/www/html

# Mengaktifkan output buffering (sama seperti pengaturan XAMPP)
COPY php-custom.ini /usr/local/etc/php/conf.d/custom.ini

# Menyalin seluruh source code ke dalam image
COPY . /var/www/html

# Menyiapkan folder yang ditulis Apache agar bisa dipakai user non-root
RUN mkdir -p /var/run/apache2 /var/lock/apache2 \
    && chown -R www-data:www-data /var/run/apache2 /var/lock/apache2 /var/log/apache2 /var/www/html

# Menjalankan aplikasi sebagai user non-root (bukan root)
USER www-data

# Port yang dipakai Apache di dalam container
EXPOSE 80