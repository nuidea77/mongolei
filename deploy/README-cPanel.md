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

## Хувилбар Б — zip багцаар (Terminal байхгүй бол)

`deploy/build-cpanel.sh` скриптээр үүсгэсэн `mongolei-cpanel.zip`-ийг доорх алхмаар байршуулна.

## Багцад юу байгаа вэ

| Файл / хавтас | Хаана тавих |
|---|---|
| `mongolei/` | Нүүр хавтас: `/home/ТАНЫ_НЭР/mongolei` (`public_html`-ийн **хажууд**) |
| `public_html/` | Агуулгыг нь `/home/ТАНЫ_НЭР/public_html/` дотор |
| `database.sql` | phpMyAdmin-аар импортлоно |
| `ADMIN-LOGIN.txt` | Admin-д нэвтрэх имэйл, нууц үг |

Програмын код (`mongolei/`) нь вэбээс шууд харагддаггүй хавтаст байрлах тул `.env` болон бусад нууц файл гадагш ил гарахгүй.

> **File Manager `public_html`-ээс гадна хавтас үүсгэж чадахгүй бол:** `mongolei/` хавтсыг `public_html/mongolei/` болгон дотор нь тавьж болно. `index.php` үүнийг өөрөө олдог. `mongolei/.htaccess` (`Require all denied`) нь тэр хавтсыг вэбээс бүрэн хаадаг тул энэ файлыг заавал үлдээнэ. `public_html` дотор зөвхөн `index.php`, `.htaccess`, `build/`, `assets/`, `storage/`, `favicon.ico`, `mongolei/` байна. `database.sql`, `ADMIN-LOGIN.txt`, `README-cPanel.md` болон zip-ийг **хэзээ ч `public_html`-д бүү үлдээ**.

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

1. cPanel → **File Manager** → нүүр хавтас (`/home/ТАНЫ_НЭР`) руу орно.
2. `mongolei-cpanel.zip`-ийг **Upload** хийгээд → баруун товч → **Extract** дарна.
3. `mongolei/` хавтас нүүр хавтсанд үлдэнэ.
4. `public_html/` хавтасны **агуулгыг** одоогийн `public_html` руу зөөнө. Хуучин сайтын файлууд байгаа бол эхлээд нөөцлөөд устгана.
   - **Show Hidden Files** асаалттай байх ёстой, `.htaccess` файл зайлшгүй хэрэгтэй.
5. `database.sql`, `ADMIN-LOGIN.txt`, `README-cPanel.md` файлуудыг серверээс устгана.

> **Addon domain / subdomain бол:** түүний Document Root нь `public_html/...` биш өөр хавтас байж болно. Тэр тохиолдолд `public_html/` агуулгыг тэр хавтас руу хуулаад, `index.php` доторх `__DIR__.'/../mongolei'` замыг тохируулна. Эсвэл Document Root-ийг шууд зөв хавтас руу заана.

## Алхам 3 — `.env` тохируулах

File Manager → `mongolei/.env` → **Edit** → дараах мөрүүдийг бөглөнө:

```
DB_DATABASE=cpuser_mongolei
DB_USERNAME=cpuser_mongoleiuser
DB_PASSWORD=таны_нууц_үг
```

`APP_URL` нь домэйнтойгоо яг таарч байх ёстой (`https://mongoleitour.com`). SEO-ийн canonical болон sitemap-ын хаягууд эндээс авна.

## Алхам 4 — Эрх (permissions)

`mongolei/storage`, `mongolei/bootstrap/cache` болон `public_html/storage` хавтсууд бичигдэх боломжтой байх ёстой. Ихэнх cPanel дээр анхнаасаа зөв байдаг (хавтас **755**, файл **644**). Алдаа гарвал эдгээр хавтсанд 775 өгөөд үзнэ.

## Алхам 5 — Шалгах

- `https://mongoleitour.com` → нүүр хуудас
- `https://mongoleitour.com/de`, `/ko` → Герман, Солонгос хувилбар
- `https://mongoleitour.com/admin` → `ADMIN-LOGIN.txt` доторх имэйл, нууц үгээр нэвтэрнэ → **My account** хэсгээс нууц үгээ **заавал солино**
- `https://mongoleitour.com/sitemap.xml` → Google Search Console-д бүртгүүлнэ
- **SSL:** cPanel → **SSL/TLS Status** → AutoSSL асаалттай байх ёстой. `.env` дотор `SESSION_SECURE_COOKIE=true` тохируулсан тул admin зөвхөн https дээр ажиллана.

## Асуудал гарвал

| Шинж | Шалтгаан / шийдэл |
|---|---|
| **500 Server Error** | `.env` дотор түр `APP_DEBUG=true` болгоод алдааг уншина. Засаад **буцааж `false` болгоно**. Лог: `mongolei/storage/logs/laravel.log` |
| `SQLSTATE[HY000] [1045]` | `.env`-ийн DB нэр, хэрэглэгч, нууц үг буруу, эсвэл хэрэглэгчийг санд нэмээгүй |
| `Your Composer dependencies require a PHP version >= 8.3` | MultiPHP Manager-аас PHP 8.3+ сонгоно |
| Нүүр хуудас ажиллаж, бусад нь 404 | `public_html/.htaccess` файл байхгүй (Show Hidden Files) эсвэл `mod_rewrite` унтраастай |
| CSS ачаалагдахгүй | `public_html/build/` хавтас бүрэн хуулагдаагүй |
| Admin-д нэвтэрч чадахгүй, хуудас дахин ачаалагдаад байна | Сайтыг `http://`-ээр нээсэн. `https://` ашиглана уу (`SESSION_SECURE_COOKIE`) |
| Зураг upload хийхэд алдаа | `public_html/storage/uploads` хавтас бичигдэх эрхгүй (775) |

## Дараа нь шинэчлэх

Кодыг шинэчлэхдээ шинэ багцаас `mongolei/` болон `public_html/` хавтсыг дахин хуулна. Гэхдээ дараах зүйлсийг **битгий дарж бичээрэй**:

- `mongolei/.env`
- `public_html/storage/` (admin-аар оруулсан зургууд)
- өгөгдлийн сан (`database.sql`-ийг дахин импортлох шаардлагагүй)

Хэрэв шинэ хувилбарт өгөгдлийн сангийн бүтэц өөрчлөгдсөн бол тухайн шинэчлэлтэй хамт тусдаа SQL файл өгнө.
