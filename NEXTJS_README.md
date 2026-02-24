# Next.js Frontend + Laravel API

โปรเจกต์นี้ใช้ **Next.js** เป็นฝั่ง frontend และ **Laravel (@core)** เป็น API backend

---

## โครงสร้าง

- **Backend (API):** `@core/` — Laravel, API อยู่ที่ `/api/v1/`
- **Frontend:** `frontend/` — Next.js 14 (App Router)

---

## วิธีรันและทดสอบ

Frontend เรียก Laravel ผ่าน **proxy** (`/api/*` → Laravel) ดังนั้นเบราว์เซอร์ไม่ต้องเรียกข้ามโดเมน จึงไม่ติด CORS (ยังคงต้องมี Laravel รันและ `NEXT_PUBLIC_API_URL` ถูกต้องใน `.env.local`)

### 1. รัน Laravel (Backend)

- เปิด **Laragon** → Start All
- เปิดเบราว์เซอร์ไปที่ `http://services.test` (หรือโดเมนที่ตั้งไว้)
- ตรวจสอบว่า API ใช้ได้: เปิด `http://services.test/api/v1/currency` ควรได้ JSON

### 2. ตั้งค่า CORS ใน Laravel (ให้ Next.js เรียก API ได้)

สร้างไฟล์ `@core/config/cors.php` (ถ้ายังไม่มี) ด้วยเนื้อหาดังนี้:

```php
<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],
    'allowed_origins' => [
        'http://localhost:3000',
        'http://127.0.0.1:3000',
        'http://services.test',
    ],
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => true,
];
```

จากนั้นรัน:

```bash
cd @core
php artisan config:clear
```

### 3. รัน Next.js (Frontend)

```bash
cd frontend
copy .env.local.example .env.local
# แก้ .env.local ให้ NEXT_PUBLIC_API_URL ชี้ไปที่ Laravel เช่น
# NEXT_PUBLIC_API_URL=http://services.test/api/v1

npm install
npm run dev
```

เปิดเบราว์เซอร์ที่ **http://localhost:3000** — หน้าหลักจะลองเรียก API `currency` ให้อัตโนมัติ

---

## ตัวแปรสภาพแวดล้อม (Frontend)

| ตัวแปร | ความหมาย |
|--------|-----------|
| `NEXT_PUBLIC_API_URL` | URL ฐานของ Laravel API (ต้องลงท้ายด้วย `/api/v1`) เช่น `http://services.test/api/v1` |

---

## API หลักของ Laravel (สำหรับ Next.js)

Base URL: `http://services.test/api/v1` (หรือตามที่ตั้งใน `.env.local`)

### ไม่ต้องล็อกอิน

| Method | Endpoint | ความหมาย |
|--------|----------|-----------|
| GET | `/currency` | ข้อมูลสกุลเงิน |
| GET | `/language` | ภาษาที่รองรับ |
| GET | `/amount-settings` | ตั้งค่าจำนวนเงิน |
| GET | `/slider` | สไลด์ |
| GET | `/category` | หมวดหมู่ |
| GET | `/category/sub-category/{id}` | หมวดหมู่ย่อย |
| GET | `/top-services` | บริการยอดนิยม |
| GET | `/latest-services` | บริการล่าสุด |
| GET | `/service-details/{id}` | รายละเอียดบริการ |
| GET | `/service-list/all-services` | รายการบริการทั้งหมด (มี paginate) |
| GET | `/service-list/search-by-category/{category_id}` | รายการบริการตามหมวดหมู่ |
| POST | `/register` | สมัครสมาชิก |
| POST | `/login` | ล็อกอิน (ได้ token สำหรับ Sanctum) |

### ต้องส่ง Bearer Token (หลังล็อกอิน)

| Method | Endpoint | ความหมาย |
|--------|----------|-----------|
| GET | `/user/profile` | โปรไฟล์ผู้ใช้ |
| POST | `/user/my-orders` | คำสั่งซื้อของฉัน |
| POST | `/user/logout` | ออกจากระบบ |
| ... | ดูเพิ่มใน `@core/routes/api.php` | |

การเรียก API ที่ต้องล็อกอิน: ส่ง header `Authorization: Bearer <token>` (ใช้ฟังก์ชัน `apiWithToken(token)` ใน `frontend/lib/api.ts` ได้)

---

## โฟลเดอร์ Frontend และโครงหน้า (คัดลอกจาก Laravel Blade)

- `app/` — หน้าและ Layout (App Router)
- `app/layout.tsx` — ใช้ `Header` + `Footer` (สอดคล้องกับ navbar-modern / footer-modern)
- `app/page.tsx` — หน้าหลัก: Hero, หมวดหมู่ (จาก API `/category`), Top Services, Latest Services
- `app/services/page.tsx` — รายการบริการ (จาก `/service-list/all-services` หรือ `/service-list/search-by-category/{id}`)
- `app/services/[id]/page.tsx` — รายละเอียดบริการ (จาก `/service-details/{id}`)
- `app/contact/page.tsx` — หน้า Contact (placeholder)
- `components/layout/` — Header, Footer
- `components/home/` — HeroSection, CategoriesSection, TopServicesSection, LatestServicesSection, ServiceCard
- `types/api.ts` — โครงสร้างข้อมูลจาก Laravel API (category, service, slider, currency ฯลฯ)
- `lib/api.ts` — ฟังก์ชันเรียก Laravel API และรองรับ token
- `.env.local` — เก็บ `NEXT_PUBLIC_API_URL` (ไม่ commit)

---

## Build สำหรับ Production

```bash
cd frontend
npm run build
npm run start
```

จากนั้นตั้งค่า reverse proxy หรือรัน Next.js บนพอร์ตที่เว็บเซิร์ฟเวอร์ชี้มา (เช่น 3000)

---

## Deploy ขึ้น Vercel

1. ส่งโค้ดขึ้น **GitHub** (ใช้ root repo ที่มีโฟลเดอร์ `frontend/` และ `@core/`)
2. ไปที่ [vercel.com](https://vercel.com) → Add New → Project → เลือก repo
3. **Root Directory:** ตั้งเป็น **`frontend`** (กด Edit แล้วเลือกโฟลเดอร์ `frontend`)
4. **Environment Variables:** เพิ่ม `NEXT_PUBLIC_API_URL` = URL ของ Laravel API (เช่น `https://your-api.com/api/v1`)
5. กด Deploy

รายละเอียดเต็ม (รวม CORS, checklist): ดูใน **[frontend/DEPLOY_VERCEL.md](frontend/DEPLOY_VERCEL.md)**
