# 勤怠管理アプリ

## 環境構築

Docker ビルド

1.docker-compose up -d --build

\*MySQL は、OS によって起動しない場合があるのでそれぞれの PC に合わせて
docker-compose.yml ファイルを編集してください。

Laravel 環境構築

1.docker-compose exec php bash
2.composer install
3..env.example ファイルから.env を作成し、環境変数を変更
4.php artisan key:generate
5.php artisan migrate
6.php artisan db:seed

## 使用技術

- Laravel 8.83.29
- PHP 7.4.9
- MySQL 8.0.26
- Nginx 1.21.1
- jQuery 3.7.1

## ER 図

![ER図](src/docs/images/er_diagram.attendance_app.png)

## URL

・開発環境：http://localhost/

・phpMyAdmin：http://localhost:8080/
