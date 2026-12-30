# โครงสร้างและเส้นทางข้อมูล

[กลับหน้าคู่มือ](README.md)

## คำขอหนึ่งครั้งทำงานอย่างไร

```mermaid
flowchart TD
    A["เบราว์เซอร์"] --> B["routes/web.php"]
    B -->|"/"| C["welcome.blade.php"]
    B -->|"/2026"| D["webaru_2026/home.blade.php"]
    D --> E["layouts/app.blade.php"]
    E --> F["Header และ Navigation"]
    E --> G["เนื้อหา 8 ส่วนจาก home"]
    E --> H["Footer"]
    F --> I["HTML พร้อม CSS และ JavaScript ผ่าน Vite"]
    G --> I
    H --> I
    I --> J["Alpine.js จัดการสถานะบนเบราว์เซอร์"]
```

[เส้นทางเว็บ](../routes/web.php) กำหนด `GET /` ให้คืน view `welcome` และใช้ `Route::view` สำหรับ `GET /2026` ชื่อ `2026.home` จึงไม่มี Controller ขั้นกลางสำหรับหน้า WebARU ส่วน `/up` กำหนดแยกใน [bootstrap/app.php](../bootstrap/app.php) สำหรับตรวจสุขภาพแอป

## หน้าเกี่ยวกับมหาวิทยาลัย

ตรวจสอบจาก `routes/web.php` วันที่ 30 ธันวาคม 2569: Route ทั้งสี่อยู่ในกลุ่ม prefix `2026` และ name prefix `2026.` ใช้ `Route::view` แสดง Blade โดยตรง

| URL (GET) | ชื่อ Route | Blade |
|---|---|---|
| `/2026/about/history` | `2026.about.history` | [history.blade.php](../resources/views/webaru_2026/about/history.blade.php) |
| `/2026/about/videointro` | `2026.about.videointro` | [videointro.blade.php](../resources/views/webaru_2026/about/videointro.blade.php) |
| `/2026/about/symbol` | `2026.about.symbol` | [symbol.blade.php](../resources/views/webaru_2026/about/symbol.blade.php) |
| `/2026/about/strategic` | `2026.about.strategic` | [strategic.blade.php](../resources/views/webaru_2026/about/strategic.blade.php) |

ใช้ Layout `webaru_2026.layouts.app` ร่วมกับหน้าแรก แต่เนื้อหามาจาก Blade ของแต่ละหน้า ไม่ผ่าน 8 sections ของหน้าแรก ภาพและไฟล์ดาวน์โหลดอยู่ใน [public/images/webaru_2026/about/](../public/images/webaru_2026/about/) และเรียกด้วย `asset()` ไม่ต้องมีตารางฐานข้อมูลใหม่สำหรับทั้งสี่หน้านี้ ดูวิธีดูแลและบันทึกการพัฒนาใน [operation.md](operation.md#การดูแลหน้าเกี่ยวกับมหาวิทยาลัย)

## แผนที่ไฟล์

| จุดแก้ไข | หน้าที่ |
|---|---|
| [home.blade.php](../resources/views/webaru_2026/home.blade.php) | เตรียมอาร์เรย์ข้อมูล กำหนดลำดับส่วน และส่งค่าเข้า Blade ด้วย `@include` |
| [layouts/app.blade.php](../resources/views/webaru_2026/layouts/app.blade.php) | ภาษาไทย ชื่อหน้า ฟอนต์ Vite ส่วนหัว `@yield('content')` และส่วนท้าย |
| [partials](../resources/views/webaru_2026/partials/) | Header เรียก Navigation ซึ่งเรียก `navigation_tree` ซ้ำตามระดับ ส่วน Footer รับจำนวนผู้เข้าชม |
| [sections](../resources/views/webaru_2026/sections/) | ส่วนเนื้อหาแต่ละชุดและการเตรียมค่าที่ใช้เฉพาะส่วนนั้น |
| [CSS](../resources/css/webaru_2026.css) และ [JavaScript](../resources/js/webaru_2026.js) | ชุดสี ฟอนต์ คลาสกลาง การลงทะเบียนส่วนประกอบ Alpine และการเริ่มทำงาน |
| [ภาพ](../public/images/webaru_2026/) | ไฟล์ที่เผยแพร่โดยตรง เรียกผ่าน `asset()` เช่น `hero/`, `logo/` และ `admission/` |
| [vite.config.js](../vite.config.js) | แยก `app.css` และ `app.js` ของหน้า Welcome ออกจาก `webaru_2026.css` และ `webaru_2026.js` |
| [ชุดทดสอบ WebARU](../tests/Feature/WebaruPageTest.php) | ตรวจ HTML ลิงก์ ไฟล์ Vite ภาพ และเงื่อนไขบางส่วนใน JavaScript |

หน้าใช้งานจริงเรียก `quick_link.blade.php` ชื่อที่มีขีดล่าง ส่วน `quick-link.blade.php`, `header_original.blade.php`, `navigation_original.blade.php` และ `footer_040969.blade.php` ไม่อยู่ในสายการเรียกของหน้าแรกปัจจุบัน

## ขอบเขตข้อมูลและเครื่องมือ

- เครื่องที่สำรวจใช้ PHP 8.5.9, Laravel 13.48.0, Pest 5.0.3, Tailwind CSS 4.3.3, Alpine.js 3.15.12 และ Vite 8.2.0 ตรวจรุ่นอีกครั้งด้วย `composer show --direct` และ `npm ls --depth=0` เมื่อติดตั้งใหม่
- [Migration](../database/migrations/) ที่พบรองรับผู้ใช้ แคช และงานคิว มี [User](../app/Models/User.php) เป็นโมเดลพื้นฐาน ยังไม่พบตารางเฉพาะสำหรับข่าว เมนู หรือสไลด์ในชุด migration นี้
- [Compose](../compose.yaml) ระบุบริการพัฒนา เช่น MySQL, Redis, Mailpit และ phpMyAdmin การมีบริการเหล่านี้ไม่ได้ยืนยันว่าแอปอ่านเนื้อหาหน้าแรกจากบริการดังกล่าว
- เบราว์เซอร์โหลดฟอนต์จาก Google Fonts และสามารถเล่นวิดีโอผ่าน YouTube ได้ ควรตรวจหน้านี้ในเครือข่ายที่จำกัดการเข้าถึงแหล่งภายนอกด้วย
