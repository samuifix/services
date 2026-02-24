# Quick Start Guide - เริ่มใช้งานทันที

## ขั้นตอนการติดตั้ง (3 ขั้นตอน)

### 1. ติดตั้ง Dependencies
```bash
cd @core
npm install
```
⏱️ ใช้เวลาประมาณ 2-5 นาที

### 2. Build Assets
```bash
npm run production
```
⏱️ ใช้เวลาประมาณ 1-2 นาที

### 3. Clear Cache
```bash
php artisan cache:clear
php artisan view:clear
php artisan config:clear
```
⏱️ ใช้เวลาประมาณ 10 วินาที

## ✅ เสร็จแล้ว!

เปิดเว็บไซต์ในเบราว์เซอร์เพื่อดูการเปลี่ยนแปลง

---

## 🎨 สิ่งที่ได้

### ✅ Design
- ✅ ดีไซน์ทันสมัยด้วย Tailwind CSS
- ✅ Responsive ใช้งานได้ทุกอุปกรณ์
- ✅ Navigation แบบใหม่พร้อม mobile menu
- ✅ Footer แบบใหม่

### ✅ Performance
- ✅ โหลดเร็วขึ้น
- ✅ Lazy loading สำหรับรูปภาพ
- ✅ CSS ที่ optimize แล้ว

### ✅ SEO
- ✅ Structured data สำหรับ Google
- ✅ Open Graph สำหรับ Facebook/Twitter
- ✅ Meta tags ที่ครบถ้วน

---

## 🔧 ปัญหาที่พบบ่อย

### Styles ไม่แสดง?
```bash
cd @core
npm run production
php artisan view:clear
```

### JavaScript ไม่ทำงาน?
- ตรวจสอบ browser console
- ตรวจสอบว่า Alpine.js โหลดแล้วหรือยัง

### Build Error?
```bash
cd @core
rm -rf node_modules package-lock.json
npm install
npm run production
```

---

## 📝 หมายเหตุ

- เว็บไซต์จะใช้ modern theme โดยอัตโนมัติ
- Theme เก่า (01, 02) ยังใช้งานได้ถ้าต้องการ
- ฟังก์ชันเดิมทั้งหมดยังใช้งานได้ปกติ

---

**พร้อมใช้งานแล้ว!** 🚀



