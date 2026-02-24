# โครงสร้างและเทคโนโลยีของโปรเจกต์ Services

เอกสารนี้อธิบายภาพรวมโครงสร้างเว็บ โฟลเดอร์ และการทำงานของแต่ละส่วน (อัปเดตล่าสุด)

---

## 1. โครงสร้างโฟลเดอร์ระดับบน

```
c:\laragon\www\services\
├── index.php                 ← จุดเข้า Laravel (DocumentRoot ชี้มาที่นี่)
├── @core/                    ← Laravel (Backend + หน้าเว็บ Blade)
│   ├── app/
│   │   ├── Http/Controllers/
│   │   │   └── Api/          ← API: Service, Category, User, Payment, ฯลฯ
│   │   └── ...
│   ├── config/
│   ├── public/
│   ├── resources/views/      ← Blade (หน้าเว็บเดิม + admin)
│   ├── routes/
│   │   ├── web.php           ← หน้าเว็บ, user
│   │   ├── admin.php         ← /login/admin, /admin-home/*
│   │   ├── api.php           ← /api/v1/* (สำหรับ Next.js / แอป)
│   │   ├── buyer.php, seller.php
│   │   └── ...
│   ├── .env
│   └── ...
├── frontend/                 ← Next.js (Frontend แยก, เน้นลูกค้าต่างชาติ / EN)
│   ├── app/
│   │   ├── layout.tsx        ← Root layout (Header, Footer, metadata)
│   │   ├── page.tsx          ← หน้าหลัก (Hero, Categories, Top/Latest Services)
│   │   ├── globals.css
│   │   ├── api/[[...path]]/route.ts   ← Proxy ไป Laravel API
│   │   ├── services/
│   │   │   ├── page.tsx      ← รายการบริการ (filter หมวดหมู่, pagination)
│   │   │   └── [id]/page.tsx ← รายละเอียดบริการ (single product)
│   │   └── contact/page.tsx
│   ├── components/
│   │   ├── layout/           ← Header, Footer
│   │   ├── home/             ← HeroSection, CategoriesSection, TopServicesSection,
│   │   │                     ← LatestServicesSection, ServiceCard
│   │   └── reviews/          ← ReviewStars, ReviewBadge, ServiceReviewsSection (mock EN)
│   ├── lib/
│   │   ├── api.ts            ← api(), apiWithToken() เรียก Laravel
│   │   └── reviewMockData.ts  ← รีวิว mock + จำนวน bookings Koh Samui
│   ├── types/
│   │   └── api.ts            ← TypeScript types ตรงกับ API
│   ├── package.json
│   └── tailwind.config.js
├── ARCHITECTURE.md           ← ไฟล์นี้
├── NEXTJS_README.md
└── services.test.conf        ← ตัวอย่าง Virtual Host (Laragon)
```

**การเข้าใช้งาน 2 แบบ**

| แบบ | URL | สแต็ก |
|-----|-----|--------|
| 1 | `http://services.test` | Laravel + Blade (เว็บเดิม, Admin, ล็อกอิน user/seller) |
| 2 | `http://localhost:3000` | Next.js เรียก Laravel ผ่าน API (proxy) — เน้น EN / ลูกค้าต่างชาติ |

---

## 2. Backend — Laravel (@core)

| รายการ | เทคโนโลยี |
|--------|------------|
| ภาษา / Framework | PHP 8.x, **Laravel 9.x** |
| Database | **MySQL** (`@core/.env`: `DB_*`) |
| Auth หน้าเว็บ | Session (guard: `web`, `admin`) |
| Auth API | **Laravel Sanctum** (Bearer token) |
| หน้าเว็บเดิม | **Blade** + Bootstrap / Tailwind |
| อื่นๆ | Livewire, Spatie Permission, DomPDF, Socialite ฯลฯ |

**จุดเข้า Laravel**

- DocumentRoot ของ `services.test` ชี้ที่โฟลเดอร์ `services/` (ที่มี `index.php`)
- `index.php` โหลด Laravel จาก `@core/`

**Routes หลัก**

| ประเภท | เส้นทาง | หมายเหตุ |
|--------|---------|----------|
| หน้าเว็บ (Blade) | `/` | หน้าหลัก, บริการ, บล็อก, ล็อกอิน/สมัคร |
| Admin | `/login/admin`, `/admin-home/*` | แดชบอร์ดและจัดการระบบ |
| API (Next.js) | `/api/v1/*` | ดูรายการด้านล่าง |

**API ที่ Next.js ใช้บ่อย**

| Method | Path | ใช้ทำอะไร |
|--------|------|------------|
| GET | `/api/v1/currency` | สกุลเงิน (สัญลักษณ์ ฿) |
| GET | `/api/v1/category` | รายการหมวดหมู่ |
| GET | `/api/v1/top-services` | บริการยอดนิยม (หน้าหลัก) |
| GET | `/api/v1/latest-services` | บริการล่าสุด (หน้าหลัก) |
| GET | `/api/v1/service-list/all-services?page=` | รายการบริการทั้งหมด (แบ่งหน้า) |
| GET | `/api/v1/service-list/search-by-category/{id}?page=` | กรองตามหมวดหมู่ |
| GET | `/api/v1/service-details/{id}` | รายละเอียดบริการเดียว (มี `meta` สำหรับ SEO) |
| GET | `/api/v1/seo/page/{key}` | SEO ต่อหน้า (key: default, home, services, contact) |
| GET | `/api/v1/seo/pages` | SEO ทุกหน้า (สำหรับ cache) |

- ไฟล์ route: `@core/routes/api.php` (group `prefix => v1`)

---

## 3. Frontend — Next.js (frontend/)

| รายการ | เทคโนโลยี |
|--------|------------|
| Framework | **Next.js 14** (App Router) |
| ภาษา | **TypeScript** |
| UI | **Tailwind CSS 3.x**, `app/globals.css` |
| การเรียก Backend | `lib/api.ts` → Laravel (proxy ในเบราว์เซอร์, ตรงใน SSR) |

**การทำงานกับ Laravel API**

- **ในเบราว์เซอร์:** base URL = `/api` → request ไปที่ Next.js แล้ว **proxy** ไป `NEXT_PUBLIC_API_URL` (เช่น `http://services.test/api/v1`)
- **Proxy:** `app/api/[[...path]]/route.ts` รับ GET/POST/PUT/PATCH/DELETE ส่งต่อไป Laravel
- **ในเซิร์ฟเวอร์ (SSR/build):** ใช้ `process.env.NEXT_PUBLIC_API_URL` เรียก Laravel โดยตรง
- **ผล:** ไม่ติด CORS ตอนพัฒนา

**โครงหน้าและคอมโพเนนต์ (สรุป)**

|  path / โฟลเดอร์ | หน้าที่ |
|-------------------|--------|
| `app/layout.tsx` | Root layout, metadata (EN), Header, Footer, skip link |
| `app/page.tsx` | หน้าหลัก — ดึง category, top-services, latest-services, currency จาก API |
| `app/services/page.tsx` | รายการบริการ — dropdown หมวดหมู่, ปุ่ม quick category, pagination |
| `app/services/[id]/page.tsx` | รายละเอียดบริการ — รูป, คำอธิบาย, What's included, Benefits, รีวิว mock, sidebar ราคา + LINE/WhatsApp |
| `app/contact/page.tsx` | ติดต่อเรา (ที่อยู่, วิธีติดต่อ) |
| `components/layout/Header.tsx` | Nav (Home, All Services, Contact), Log in, Sign up |
| `components/layout/Footer.tsx` | เมนู, ที่อยู่, Contact, Follow us (EN) |
| `components/home/HeroSection.tsx` | Hero หน้าหลัก (EN, trust badges) |
| `components/home/CategoriesSection.tsx` | หมวดหมู่การ์ด + ลิงก์ View services (EN) |
| `components/home/TopServicesSection.tsx` | บริการยอดนิยม (การ์ด) |
| `components/home/LatestServicesSection.tsx` | บริการล่าสุด (การ์ด) |
| `components/home/ServiceCard.tsx` | การ์ดบริการ — รูป, ชื่อ, ReviewBadge, ราคา, View details (รูปมี filter ชัดขึ้น, placeholder เมื่อไม่มีรูป) |
| `components/reviews/ReviewStars.tsx` | ดาว (ขนาด sm/md/lg, แสดงตัวเลขได้) |
| `components/reviews/ReviewBadge.tsx` | ดาว + จำนวนรีวิว + "X bookings in Koh Samui" (การ์ด) |
| `components/reviews/ServiceReviewsSection.tsx` | บล็อกรีวิว + trust stats (หน้า single product, mock EN) |
| `lib/api.ts` | `api(path)`, `apiWithToken(token)` |
| `lib/reviewMockData.ts` | รีวิว mock (EN), getBookingsInKohSamui(id), getReviewStats(id), getReviewsForService(id) |
| `types/api.ts` | Type ตรงกับ API (CategoryItem, ServiceItem, AllServicesResponse, ServiceDetailsResponse ฯลฯ) |

---

## 4. Flow การทำงาน (สรุป)

```
[ ผู้ใช้เปิด http://localhost:3000 ]

  Next.js (frontend)
       │
       │  GET /api/currency  (เบราว์เซอร์: base = '/api')
       ▼
  app/api/[[...path]]/route.ts  (proxy)
       │
       │  GET http://services.test/api/v1/currency
       ▼
  Laravel (@core) — api.php (prefix v1)
       │
       ▼
  JSON → Next.js → แสดงบนหน้า
```

- Laravel ต้องรันอยู่ (เช่น Laragon เปิด, เข้า `http://services.test` ได้)
- Frontend: `frontend/.env.local` ตั้ง `NEXT_PUBLIC_API_URL=http://services.test/api/v1`

---

## 5. Authentication (สรุป)

| ประเภท | ใช้ที่ | วิธี |
|--------|--------|------|
| แอดมิน | `http://services.test/login/admin`, `/admin-home` | Session (guard `admin`) |
| User (ลูกค้า/seller) | หน้า Blade ที่ `services.test` | Session (guard `web`) |
| API (Next.js/แอป) | `/api/v1/*` | Sanctum — `Authorization: Bearer <token>` หลังล็อกอิน API |

- Next.js ยังไม่มีหน้าล็อกอิน/สมัครเอง — ใช้ `apiWithToken(token)` เมื่อมี token จาก API

---

## 6. Database และ Config

- **Database:** MySQL ใน `@core/.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` ฯลฯ)
- **Laravel env:** `APP_URL`, `APP_DEBUG` ฯลฯ
- **Next.js env:** ใน `frontend/` ใช้หลักๆ `NEXT_PUBLIC_API_URL`

---

## 7. สรุปเทคโนโลยีแบบย่อ

| ส่วน | สแต็กหลัก |
|-----|------------|
| Backend | PHP 8, Laravel 9, MySQL, Sanctum, Blade |
| หน้าเว็บเดิม + Admin | Laravel + Blade, Bootstrap/Tailwind |
| Frontend (ทางเลือก) | Next.js 14, React 18, TypeScript, Tailwind 3 |
| การเชื่อม | Laravel API `/api/v1/*`, Next.js proxy ที่ `/api/*` |

---

## 8. SEO (แก้ไขได้จาก Admin)

- **หน้าทั่วไป (default, home, services, contact):** ตั้งค่าได้ที่ **Admin → General Settings → SEO by Page** (`/admin-home/general-settings/seo-pages`) แก้ Meta Title, Description, OG Image, Noindex ต่อหน้า
- **บริการ (แต่ละรายการ):** แก้ได้ที่หน้าแก้ไขบริการ (Edit Service) ในส่วน Meta — ข้อมูลไปใน `meta_data` (polymorphic) และ API `service-details` ส่ง `meta` (meta_title, meta_description, og_image) กลับมา
- **Frontend (Next.js):** ทุกหน้ามี `generateMetadata()` ดึง SEO จาก API แล้วใช้ `buildMetadata()` สร้าง title, description, openGraph, twitter card ให้ตรงมาตรฐาน

รายละเอียดการรันและ CORS/env เพิ่มเติมใน **NEXTJS_README.md**
