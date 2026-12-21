# Mongolei Tour — cPanel дээр байршуулах заавар

Энэ багцыг SSH, Composer, Node-гүйгээр cPanel-ийн **File Manager** болон **phpMyAdmin**-аар бүрэн байршуулж болно.

## Хувилбар А — cPanel Git Version Control (repo-г шууд `public_html` руу clone хийсэн бол)

Repo-ийн үндсэн хавтаст `.htaccess` байгаа. Тэр нь бүх хүсэлтийг `public/` рүү чиглүүлж, эх код, `storage/`, `.env` зэргийг вэбээс харагдахгүй болгодог. CSS/JS аль хэдийн build хийгдсэн (`public/build`) тул серверт Node хэрэггүй.

1. **Repo-г шинэчлэх:** cPanel → **Git™ Version Control** → repo → **Manage** → **Pull or Deploy** → **Update from Remote**.
2. **Өгөгдлийн сан үүсгэх:** cPanel → **MySQL® Databases** → сан + хэрэглэгч үүсгээд **ALL PRIVILEGES** өгнө.
3. **Terminal-аар суулгах:** cPanel → **Terminal** нээгээд:

```bash
cd ~/public_html
composer install --no-dev --optimize-autoloader
cp .env.example .env
nano .env     # доорх мөрүүдийг бөглөөд Ctrl+O, Enter, Ctrl+X
php artisan key:generate --force
php artisan migrate --seed --force
mkdir -p public/storage/uploads
```

`.env` дотор бөглөх зүйлс:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://mongoleitour.com
DB_DATABASE=cpuser_mongolei
DB_USERNAME=cpuser_mongoleiuser
DB_PASSWORD=...
ADMIN_EMAIL=admin@mongoleitour.com
ADMIN_PASSWORD=хүчтэй-нууц-үг     # migrate --seed-ээс ӨМНӨ заавал бөглөнө
SESSION_SECURE_COOKIE=true
QUEUE_CONNECTION=sync
```

> `composer` олдохгүй бол: `php /opt/cpanel/composer/bin/composer install --no-dev --optimize-autoloader` гэж ажиллуулна. MultiPHP Manager-аас PHP 8.3+ сонгосон байх ёстой. Terminal дээр `php -v` 8.3-аас доош гарвал `ea-php83` эсвэл `/opt/cpanel/ea-php83/root/usr/bin/php` ашиглана.

4. **Дараагийн шинэчлэлтүүд:** **Update from Remote** дарсны дараа Terminal-д:

```bash
cd ~/public_html && composer install --no-dev --optimize-autoloader && php artisan migrate --force && php artisan optimize:clear
```

`.env`, `vendor/`, `public/storage/` нь git-д ордоггүй тул шинэчлэлт тэдгээрийг дарж бичихгүй.

## Хувилбар Б — zip багцаар (Terminal байхгүй бол, ЗӨВЛӨМЖ)

`deploy/build-cpanel.sh` скрипт 3 файл үүсгэнэ:

| Файл | Юу хийх |
|---|---|
| `mongolei-cpanel.zip` | `public_html` дотор шууд **Extract** хийнэ (хавтас үүсгэх шаардлагагүй) |
| `database.sql` | phpMyAdmin → **Import**. Серверт upload хийх **шаардлагагүй** |
| `ADMIN-LOGIN.txt` | Admin-ы имэйл, нууц үг. Серверт **бүү** upload хий |

Zip-ийг задлахад `public_html` дотор `.env`, `.htaccess`, `index.php`, `app/`, `vendor/`, `storage/`, `build/`, `assets/` гэх мэт шууд гарч ирнэ. Энэ нь зөв. `.htaccess` нь `app/`, `vendor/`, `config/`, `storage/` (зөвхөн `storage/uploads/` нээлттэй), `.env`, `artisan`, `composer.*`-ийг вэбээс бүрэн хаадаг (403). Хавтас бүрд мөн тусдаа `.htaccess` (`Require all denied`) байгаа.

## Шаардлага

- PHP **8.3 эсвэл түүнээс дээш**: cPanel → **MultiPHP Manager** хэсгээс домэйндоо 8.3 (эсвэл 8.4) сонгоно.
- PHP өргөтгөлүүд: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, `bcmath`, `curl`. Эдгээрийг cPanel → **Select PHP Version** → Extensions хэсгээс асаана. Ихэнх хостинг дээр анхнаасаа асаалттай байдаг.
- MySQL 5.7+ / 8.x эсвэл MariaDB 10.3+.

## Алхам 1 — Өгөгдлийн сан үүсгэх

1. cPanel → **MySQL® Databases** руу орно.
2. Шинэ өгөгдлийн сан үүсгэнэ, жишээ нь `mongolei`. Нэр нь `cpuser_mongolei` гэж харагдана.
3. Шинэ хэрэглэгч үүсгэж, хүчтэй нууц үг өгнө.
4. **Add User To Database** → хэрэглэгчээ санд нэмээд **ALL PRIVILEGES** өгнө.
5. cPanel → **phpMyAdmin** → зүүн талаас шинэ сангаа сонгоод **Import** → `database.sql` → **Go** дарна.

## Алхам 2 — Файлуудыг байршуулах

1. cPanel → **File Manager** → **Settings** → **Show Hidden Files** асаана.
2. `public_html` руу орж, доторх **бүх** хуучин файлыг устгана (хуучин сайт, git clone-ийн үлдэгдэл, хуучин zip, `ADMIN-LOGIN.txt` гэх мэт). `cgi-bin`, `.well-known` байвал үлдээж болно.
3. `mongolei-cpanel.zip`-ийг `public_html` руу **Upload** хийнэ → баруун товч → **Extract** → зам нь `/public_html` байх ёстой.
4. Задалсны дараа **zip файлыг устгана**.

> **Addon domain / subdomain бол:** тухайн домэйны Document Root хавтас дотор задална.

## Алхам 3 — `.env` тохируулах

File Manager → `public_html/.env` → **Edit** → дараах мөрүүдийг бөглөнө:

```
DB_DATABASE=cpuser_mongolei
DB_USERNAME=cpuser_mongoleiuser
DB_PASSWORD=таны_нууц_үг
```

`APP_URL` нь домэйнтойгоо яг таарч байх ёстой (`https://mongoleitour.com`). SEO-ийн canonical болон sitemap-ын хаягууд эндээс авна.

## Алхам 4 — Эрх (permissions)

`public_html/storage` болон `public_html/bootstrap/cache` хавтсууд бичигдэх боломжтой байх ёстой. Ихэнх cPanel дээр анхнаасаа зөв байдаг (хавтас **755**, файл **644**). Алдаа гарвал эдгээр хавтсанд 775 өгөөд үзнэ.

## Алхам 5 — Шалгах

- `https://mongoleitour.com` → нүүр хуудас
- `https://mongoleitour.com/de`, `/ko` → Герман, Солонгос хувилбар
- `https://mongoleitour.com/admin` → `ADMIN-LOGIN.txt` доторх имэйл, нууц үгээр нэвтэрнэ → **My account** хэсгээс нууц үгээ **заавал солино**
- `https://mongoleitour.com/sitemap.xml` → Google Search Console-д бүртгүүлнэ
- **SSL:** cPanel → **SSL/TLS Status** → AutoSSL асаалттай байх ёстой. `.env` дотор `SESSION_SECURE_COOKIE=true` тохируулсан тул admin зөвхөн https дээр ажиллана.

## Асуудал гарвал

| Шинж | Шалтгаан / шийдэл |
|---|---|
| **500 Server Error** | `.env` дотор түр `APP_DEBUG=true` болгоод алдааг уншина. Засаад **буцааж `false` болгоно**. Лог: `public_html/storage/logs/laravel.log` |
| `SQLSTATE[HY000] [1045]` | `.env`-ийн DB нэр, хэрэглэгч, нууц үг буруу, эсвэл хэрэглэгчийг санд нэмээгүй |
| `Your Composer dependencies require a PHP version >= 8.3` | MultiPHP Manager-аас PHP 8.3+ сонгоно |
| Нүүр хуудас ажиллаж, бусад нь 404 | `public_html/.htaccess` файл байхгүй (Show Hidden Files) эсвэл `mod_rewrite` унтраастай |
| CSS ачаалагдахгүй | `public_html/build/` хавтас бүрэн хуулагдаагүй |
| Admin-д нэвтэрч чадахгүй, хуудас дахин ачаалагдаад байна | Сайтыг `http://`-ээр нээсэн. `https://` ашиглана уу (`SESSION_SECURE_COOKIE`) |
| Зураг upload хийхэд алдаа | `public_html/storage/uploads` хавтас бичигдэх эрхгүй (775) |

## Дараа нь шинэчлэх

Шинэчлэлтийг `mongolei-update.zip` хэлбэрээр өгнө (`deploy/build-update.sh` үүсгэнэ). Үүнд зөвхөн код байна: `.env`, `vendor/`, `storage/` (зураг, лог) болон өгөгдлийн санд хүрэхгүй.

1. `mongolei-update.zip`-ийг `public_html` руу **Upload** хийгээд **Extract** дарна. Файлуудыг дарж бичихийг (overwrite) зөвшөөрнө.
2. Zip-ийг устгана.
3. Admin руу нэвтэрнэ. Дээд хэсэгт шар **“Database update needed”** гарвал **Update database** товчийг дарна. Өгөгдлийн санг Terminal, phpMyAdmin-гүйгээр шинэчилнэ. Энэ мөр гарахгүй бол өгөгдлийн санд өөрчлөлт ороогүй гэсэн үг.

## Захиалга, мессежийн имэйл мэдэгдэл

Шинэ захиалга (booking) болон холбоо барих мессеж ирэх бүрт **host@mongoleitour.com**-оос
**info@mongoleitour.com** руу имэйл очно. Имэйлийн "Reply" дарахад шууд харилцагч руу хариулна.

- cPanel-ийн `sendmail`-ээр илгээдэг тул нууц үг шаардлагагүй, `.env` засах шаардлагагүй.
- cPanel → Email Accounts дээр `info@mongoleitour.com` хайрцаг (эсвэл forwarder) байх ёстой.
- Хаягийг солих бол `public_html/.env`-д нэмнэ:
  `NOTIFY_TO=other@mongoleitour.com`, `NOTIFY_FROM=host@mongoleitour.com`
- Имэйл ирэхгүй бол `public_html/storage/logs/laravel.log` дотор `notification mail failed` гэж хайна.
  Хостинг sendmail-ийг хаасан бол SMTP ашиглана: `.env`-д
  `NOTIFY_MAILER=smtp`, `MAIL_HOST=mail.mongoleitour.com`, `MAIL_PORT=465`, `MAIL_SCHEME=smtps`,
  `MAIL_USERNAME=host@mongoleitour.com`, `MAIL_PASSWORD=…` (host@ хайрцагны нууц үг).
