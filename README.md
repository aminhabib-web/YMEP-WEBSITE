# YMEP Website (Young Minds Elevation Platform)
Plain PHP 8 + MySQL. No framework, no WordPress. BIT 2103 exam project.

## 1. Run it on WampServer (your computer)
1. Copy this folder to `C:\wamp64\www\ymep` (so `index.php` is directly inside it).
2. phpMyAdmin (http://localhost/phpmyadmin): create database `ymep_db` (utf8mb4_general_ci), then **Import** `database/ymep.sql`.
3. Open `includes/config.php` and change `BASE_URL` from `''` to `'/ymep'`. Save.
4. WAMP icon > Apache > Apache modules > make sure **rewrite_module** is ticked.
5. Open http://localhost/ymep/admin/setup.php, create the first admin (not "admin", 12+ character password), then **delete `admin/setup.php`**.
6. Website: http://localhost/ymep/  Admin: http://localhost/ymep/admin/

**Already imported the older database?** Do nothing. The site upgrades the database by itself on the first visit (your members and posts are kept).

## 2. What the client can change without any code (Admin area)
| Menu | What it does |
|---|---|
| Dashboard | Shortcuts and numbers at a glance |
| News & Blog | Write news, blog articles and events with a Word-like editor; add pictures; save as Draft or Published; set a future date |
| Programmes | Add/edit/hide programmes: name, summary, picture, full description |
| Team | People with photo, role, short bio (shown on About page) |
| Partners | Partner names, links and logos (shown on Partners page) |
| Gallery & Pictures | Upload many photos at once; captions; choose which appear on the public Gallery |
| Page Text & Pictures | Edit the wording and pictures of every page (Home, About, Join, Contact...), contact details, social links, WhatsApp, Google map. "Restore original text" undoes changes |
| Members & Volunteers | Approve/reject/edit/delete registrations, search, filter, **Download CSV** for Excel |
| Messages | Messages from the Contact page, with a Reply button |
| Admin Accounts | Add staff, change own password, delete accounts (e.g. the examiner account after marking) |

Pictures: every picture field has a **Choose or upload picture** button. Big phone photos are shrunk automatically in the browser (and again on the server), turned upright, and saved with a small thumbnail. JPG, PNG, GIF and WEBP are accepted.

## 3. Put it online (cPanel)
1. Create a MySQL database + user in cPanel, import `database/ymep.sql`, edit `includes/config.php` (DB name/user/password, `BASE_URL = ''`).
2. Upload everything to `public_html` (File Manager or FTP). Make sure the `uploads` folder is writable (permission 755; 775 if uploads fail).
3. Install SSL (AutoSSL). `.htaccess` then forces HTTPS.
4. Open `/admin/setup.php` on the live site, create the admin, delete the file.
5. In Admin > Page Text & Pictures > Contact & Social, set the real email, phone, address and social links.
6. `sitemap.xml` and `robots.txt` build themselves (they include new posts automatically). Submit `https://yourdomain/sitemap.xml` in Google Search Console.
7. Upload limits (12 MB per picture) are set in `.htaccess` (Apache) and `.user.ini` (most cPanel hosts). If uploads fail on the host, ask them to raise `upload_max_filesize`.

## 4. Where the exam requirements are met
- Multi-page site: Home, About, Programmes (+ each programme's own page), Partners, News & Blog (+ articles), Gallery, Join Us, Contact
- Branding: logo and yellow `#F8F70A`, black `#0A0A0A`, white
- Customisation layer: PHP templates (`includes/`), custom CSS and JS (`assets/`)
- Business feature: membership / volunteer / mentor registration (`join.php`) with an approval workflow
- MySQL CRUD with prepared statements and JOINs: `admin/members.php` + `admin/member.php` (INNER JOIN to programmes), `programmes.php` and the dashboard (LEFT JOIN + GROUP BY); also CRUD for posts, programmes, team, partners, pictures, admins
- Security: PDO prepared statements everywhere, `password_hash`, CSRF tokens on every form, login lock (5 tries / 15 min), session regeneration, sessions end if the account is deleted or its password changes, 1-hour idle logout, no default admin, HTML cleaner for articles (scripts/iframes/event handlers removed), output escaping, upload checks (real image only, random file names, scripts blocked in `uploads/`), CSV formula-injection guard, security headers, HTTPS redirect, spam trap field
- SEO: friendly URLs, unique titles/descriptions, share tags (Open Graph) with the post picture, automatic sitemap and robots, 575-word article

## 5. How this was tested
Run on PHP 8.3 + MariaDB 10.11 with a scripted browser and HTTP tests: about 190 checks covering first-time setup, login, every admin screen, editing every page, posts (including malicious input), picture uploads (including fake and oversized files and sideways phone photos), programmes/team/partners/gallery, accounts, public forms, CSV export, mobile layout, and upgrading from the original database. All passed.
**Not tested here** (needs a real Apache server): the `.htaccess` rules (HTTPS redirect, friendly URLs, the PHP upload limits) and the `uploads/.htaccess` script block. Check these on WAMP and again on cPanel.

## 6. Still yours to do (exam tasks)
Real client photos and permission, real contact details/registration number, domain + cPanel evidence, email accounts, backups + restore demo, speed tests, GitHub repo (8+ commits, merged feature branch), examiner admin account (delete after marking), documentation pack.
