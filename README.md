環境構築

Dockerビルド
・https://github.com/taka-boo/test.git
・docker-compose up -d --build

Laravel環境構築
・docker-compose exec php bash
・composer install
・cp .env.example .env , 環境変数を適宜変更
・php artisan key:generate
・php artisan migrate
・php artisan db:seed

環境開発
・お問い合わせ画面：http://localhost/
・ユーザー登録：http://localhost/register/

使用技術
・PHP 8.1.34
・Laravel 8.83.8
・MySQL 8.0.26
・nginx 1.21.1

ER図
![ER図](\wsl.localhost\Ubuntu\home\ayataka\coachtech\laravel\test\er.png)
