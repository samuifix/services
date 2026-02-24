# Koh Samui Services

เว็บบริการซ่อมบำรุงบ้านและวิลล่า เกาะสมุย — Frontend (Next.js) + Backend (Laravel).

---

## โครงสร้างโปรเจกต์

| โฟลเดอร์ | เทคโนโลยี | ใช้ทำอะไร |
|----------|-----------|------------|
| **frontend/** | Next.js 14 | หน้าเว็บหลัก (EN), ฝั่งลูกค้า |
| **@core/** | Laravel 9 | API, Admin, ฐานข้อมูล |

- รายละเอียดโครงสร้างและ route: [ARCHITECTURE.md](ARCHITECTURE.md)
- การรันและ API: [NEXTJS_README.md](NEXTJS_README.md)

---

## Deploy Frontend ขึ้น Vercel

1. ส่งโปรเจกต์ขึ้น **GitHub** (push จาก root โฟลเดอร์นี้)
2. ไปที่ [vercel.com](https://vercel.com) → **Add New** → **Project** → เลือก repo
3. ตั้ง **Root Directory** เป็น **`frontend`**
4. ใส่ **Environment Variable:**  
   `NEXT_PUBLIC_API_URL` = URL ของ Laravel API (เช่น `https://your-api.com/api/v1`)
5. กด **Deploy**

คู่มือทีละขั้น: **[frontend/DEPLOY_VERCEL.md](frontend/DEPLOY_VERCEL.md)**

---

## รันในเครื่อง (Local)

- **Laravel:** ใช้ Laragon, เปิด `http://services.test` และให้ API อยู่ที่ `/api/v1`
- **Next.js:**  
  `cd frontend` → คัดลอก `.env.local.example` เป็น `.env.local` → ใส่ `NEXT_PUBLIC_API_URL` → `npm install` → `npm run dev`  
  เปิด `http://localhost:3000`
