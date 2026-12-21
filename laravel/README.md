# Mongolei Tour — Laravel

mongoleitour.com-ийн динамик хувилбар: Laravel 13 + MySQL, Blade, нийтийн сайт нь одоогийн дизайнаараа (resources/css/site.css, resources/js/site.js), админ нь Tailwind CSS + Alpine.js дээр өөрсдөө бичсэн (ямар ч admin багц ашиглаагүй).

## Хэлүүд

| Хэл | Хаяг |
| --- | --- |
| English | `/`, `/tours/...` |
| Deutsch | `/de`, `/de/tours/...` |
| 한국어 | `/ko`, `/ko/tours/...` |

Аялал, хуудас, FAQ, тохиргоонууд мэдээллийн санд `{"en","de","ko"}` хэлбэрээр хадгалагдана. Цэс, товч зэрэг жижиг текстүүд `lang/de.json`, `lang/ko.json`-д байх ба админы **UI текст** хэсгээс өөрчилж болно.

## Суулгах

```sh
composer install
cp .env.example .env        # DB_*, ADMIN_EMAIL, ADMIN_PASSWORD-оо бөглөнө
php artisan key:generate
php artisan migrate --seed  # одоогийн сайтын бүх аялал, хуудсыг оруулна
php artisan storage:link    # админаас оруулсан зургууд
npm install && npm run build
```

Админ: `/admin` (анхны нэвтрэх нэр, нууц үг `.env`-ийн `ADMIN_EMAIL` / `ADMIN_PASSWORD`). Нэвтэрсний дараа **Бүртгэл** хэсгээс нууц үгээ заавал солино.

## Тест

```sh
php artisan test            # phpunit.xml: mongolei_test мэдээллийн сан
```

## Байршуулах

Vercel нь PHP + MySQL ажиллуулдаггүй тул PHP 8.3+, MySQL/MariaDB-тэй хостинг (VPS, shared hosting, Laravel Forge г.м.) хэрэгтэй. Web серверийн root-ыг `public/` хавтас руу заана.

Статик сайтыг (`/` repo-ийн үндэс) Vercel дээр хэвээр үлдээж болно: `.vercelignore` нь `laravel/` хавтсыг тэнд оруулахгүй.

## cPanel (shared hosting) дээр байршуулах

SSH-гүй cPanel-д зориулсан бэлэн багц:

```bash
deploy/build-cpanel.sh https://mongoleitour.com admin@mongoleitour.com
# → dist/mongolei-cpanel.zip
```

Багц дотор `vendor/`, build хийгдсэн asset-ууд, `database.sql` (phpMyAdmin-д импортлох), `.env` (шинэ APP_KEY-тэй), admin-ий нууц үг болон алхам алхмаар заавар (`deploy/README-cPanel.md`) орсон байна. Зурагнууд `public/storage` руу шууд хадгалагдах тул `storage:link` хэрэггүй.
