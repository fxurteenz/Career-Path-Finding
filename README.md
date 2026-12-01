# Career-Path-Finding (ระบบค้นหาและพัฒนาเส้นทางอาชีพตามกรอบสมรรถนะ Bloom's Taxonomy)

แพลตฟอร์มประเมินและวัดระดับสมรรถนะทักษะ (Skill Measurement) สำหรับนักศึกษาสาขาเทคโนโลยีสารสนเทศและบุคคลทั่วไป โดยอ้างอิงชุดทักษะ IT มาตรฐานของหลักสูตร (**Custom IT Competency Catalog**) ร่วมกับกรอบ **Bloom's Taxonomy (ระดับ 1–4: Remember, Understand, Apply, Analyze)** ผ่านการวิเคราะห์ผลการเรียนและหลักฐานผลงาน พร้อมระบบแนะนำเส้นทางอาชีพ (Job Match & Roadmap) และออกเอกสารเรซูเม่อิงสมรรถนะ

---

## 🛠 Tech Stack
* **Backend:** PHP 8.3, Laravel 11/12, Livewire v4
* **Frontend:** Blade Templates, Alpine.js, Tailwind CSS v4, Vite
* **Database:** MySQL 8.0
* **Containerization:** Docker & Docker Compose (Nginx + PHP-FPM + MySQL)

---

## 📋 สรุปเปรียบเทียบ: ทำครั้งเดียว vs ทำทุกครั้ง

| ขั้นตอน | ทำครั้งเดียว (Setup แรกเริ่ม) | ทำทุกครั้ง (เมื่อเริ่มพัฒนา) | คำสั่ง |
|---|:---:|:---:|---|
| สร้างไฟล์ `.env` | ✅ | ❌ | `cp .env.example .env` |
| สร้างและ Build Containers | ✅ | ❌ | `docker compose up -d --build` |
| ติดตั้ง Composer (`vendor/`) | ✅ (หรือเมื่อมี package ใหม่) | ❌ | `docker compose exec app composer install` |
| สร้าง Application Key | ✅ | ❌ | `docker compose exec app php artisan key:generate` |
| ติดตั้ง NPM Packages | ✅ (หรือเมื่อมี package ใหม่) | ❌ | `npm install` |
| รัน Migrate & Seed ข้อมูล | ✅ | ❌ | `docker compose exec app php artisan migrate --seed` |
| สตาร์ต Docker Containers | ❌ | ✅ | `docker compose up -d` |
| รัน Vite Asset Hot-reload | ❌ | ✅ | `npm run dev` |
| จัดระเบียบโค้ดก่อน Commit | ❌ | ✅ | `./vendor/bin/pint` |
| หยุดทำงาน Containers เมื่อเลิกงาน | ❌ | ✅ | `docker compose down` |

---

## 🚀 1. ขั้นตอนที่ทำครั้งเดียว (Initial Setup - One-Time Only)

ทำเฉพาะตอนที่เพิ่ง Clone โปรเจกต์ลงเครื่องใหม่ หรือ Setup สภาพแวดล้อมใหม่ตั้งแต่ต้น:

### 1.1 คัดลอกและตรวจสอบไฟล์ Environment (`.env`)
```bash
cp .env.example .env
```
ตรวจสอบให้แน่ใจว่าการตั้งค่า Database ในไฟล์ `.env` ชี้ไปยัง Docker Container:
```env
APP_NAME="Career-Path-Finding"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=career_path_db
DB_USERNAME=career_user
DB_PASSWORD=career_secret_password
```

### 1.2 สั่ง Build และเปิด Docker Container
```bash
docker compose up -d --build
```
> คำสั่งนี้จะสร้าง Container 3 ตัว ได้แก่:
> - `career_path_nginx` (เว็บเซิร์ฟเวอร์หลัก พอร์ต 8000)
> - `career_path_app` (PHP 8.3-FPM + Composer + Node.js)
> - `career_path_mysql` (MySQL 8.0 ฐานข้อมูลหลัก พอร์ต 3306)

### 1.3 ติดตั้ง PHP Dependencies (แก้ปัญหา `vendor/autoload.php: No such file`)
```bash
docker compose exec app composer install
```
*(ขั้นตอนนี้จะดาวน์โหลดไลบรารีทั้งหมดมาเก็บที่โฟลเดอร์ `vendor/` ซึ่งใน Git จะถูก ignore ไว้)*

### 1.4 สร้าง Application Encryption Key
```bash
docker compose exec app php artisan key:generate
```

### 1.5 ติดตั้ง Frontend Packages (Node.js & Tailwind CSS v4)
แนะนำให้รันบนเครื่อง Host หากมี Node.js ติดตั้งไว้:
```bash
npm install
```
*(หรือรันผ่าน Docker: `docker compose exec app npm install`)*

### 1.6 สร้างตารางฐานข้อมูลและข้อมูลตั้งต้น (Migration & Seeders)
> [!CAUTION]
> **Tech Lead เป็นผู้รับผิดชอบดูแล Database เพียงผู้เดียว**  
> ⚠️ **ห้ามรันคำสั่ง `migrate:fresh`, `migrate:reset` หรือ `db:wipe` เด็ดขาด**  
> ให้รันเฉพาะคำสั่ง migrate ปกติพร้อม seed ข้อมูลเริ่มต้น:
```bash
docker compose exec app php artisan migrate --seed
```

---

## 💻 2. ขั้นตอนที่ทำทุกครั้งเมื่อเริ่มพัฒนา (Daily Development Workflow)

ทำทุกครั้งเมื่อเปิดเครื่องมาเริ่มงานพัฒนาในแต่ละวัน:

### 2.1 ดึงโค้ดล่าสุดและตรวจสอบ Branch
```bash
git pull origin main
git checkout -b feat/Fxx-short-description   # หากเริ่มทำ Feature ใหม่
# หรือสลับไปยัง branch ที่กำลังพัฒนาอยู่ เช่น:
# git checkout feat/F10-evidence-upload-form
```

### 2.2 สตาร์ต Docker Container
```bash
docker compose up -d
```

### 2.3 รัน Vite Dev Server สำหรับคอมไพล์ CSS / JS
เปิด Terminal อีกหน้าต่าง แล้วรัน:
```bash
npm run dev
```
*(จะช่วยให้ระบบ Hot-reload หน้าเว็บอัตโนมัติเมื่อมีการแก้ไขไฟล์ Blade หรือ Tailwind CSS)*

### 2.4 เปิดใช้งานระบบผ่านเบราว์เซอร์
- **URL เว็บไซต์:** [http://localhost:8000](http://localhost:8000)
- **Database Connection:** `localhost:3306` (เชื่อมต่อจากโปรแกรมภายนอก เช่น DBeaver, DataGrip, TablePlus ด้วย User: `career_user` / รหัสผ่าน: `career_secret_password`)

### 2.5 รันคำสั่ง Artisan ระหว่างการพัฒนา
คำสั่ง `php artisan` ทั้งหมดต้องสั่งผ่าน Docker Container `app`:
```bash
# ตัวอย่าง: สร้าง Form Request (Validation ตามมาตรฐาน SRS)
docker compose exec app php artisan make:request StoreEvidenceRequest

# ตัวอย่าง: สร้าง Livewire Component
docker compose exec app php artisan make:livewire EvidenceUploadForm

# ตัวอย่าง: เข้าไปใช้งาน bash shell ใน container โดยตรง
docker compose exec app bash
```

### 2.6 ก่อนส่งงาน / Commit โค้ด
1. จัดระเบียบโค้ดให้ตรงตามมาตรฐาน PSR-12:
   ```bash
   ./vendor/bin/pint
   # หรือ docker compose exec app ./vendor/bin/pint
   ```
2. ตรวจสอบว่าได้ใส่ `declare(strict_types=1);` และ Comment ภาษาไทยในโค้ดที่สร้างใหม่
3. ทำการ Commit ตามรูปแบบ Conventional Commits เช่น:
   ```bash
   git commit -m "feat(F10): create evidence upload form component"
   ```

### 2.7 เมื่อเลิกงาน / สิ้นสุดการพัฒนา
```bash
docker compose down
```

---

## 👥 บัญชีผู้ใช้ทดสอบในระบบ (Default Test Accounts)

ทุกบัญชีมีรหัสผ่านเริ่มต้นเหมือนกันคือ: **`password123`**

| บทบาท (Role) | อีเมล (Email) | คำอธิบาย |
|---|---|---|
| **ผู้ดูแลระบบ (Admin)** | `admin@careerpath.local` | จัดการผู้ใช้และระบบทั่วไป |
| **หัวหน้าสาขาวิชา (Dept Head)** | `head.it@mail.kmutt.ac.th` | ดูสถิติช่องว่างทักษะและภาพรวมหลักสูตร |
| **อาจารย์ผู้สอน (Faculty)** | `faculty.sompong@mail.kmutt.ac.th` | ตรวจสอบและรับรองหลักฐานผลงานนักศึกษา |
| **นักศึกษา (Student)** | `somchai.s@mail.kmutt.ac.th` | ส่งผลงาน ตรวจสอบผลการเรียนและทักษะตามกรอบ Bloom |
| **บุคคลภายนอก (External)** | `external.wichai@gmail.com` | ผู้ใช้ทั่วไป ทดสอบประเมินทักษะและดู Roadmap |
| **ผู้ประกอบการ (Employer)** | `hr@techinnovator.co.th` | ค้นหานักศึกษาและดู Talent Pool ตามทักษะ |

---

## ⚠️ กฎเหล็กและข้อกำหนดสำคัญในการพัฒนา (Strict Policies)

> สมาชิกทุกคนต้องอ่านและปฏิบัติตาม [AGENTS.md](file:///Users/mac/workspaces/Career-Path-Finding/AGENTS.md) อย่างเคร่งครัด

1. **สถาปัตยกรรม Backend:**
   - **Skinny Controller:** รับคำสั่งและส่งต่อเท่านั้น ห้ามเขียน Business Logic ยาวเหยียดใน Controller
   - **Form Request:** ทุกการ Validate ข้อมูลต้องสร้างเป็น Class ใน `app/Http/Requests/` ห้ามใช้ inline validate
   - **Service Layer:** งานคำนวณและประมวลผลซับซ้อนให้เขียนใน `app/Services/`
2. **ห้ามติดตั้ง Package เองโดยพลการ:**
   - ห้ามรัน `composer require` หรือ `npm install <new-package>` ก่อนได้รับอนุมัติจาก Tech Lead
3. **Database Policy:**
   - ห้ามสร้างหรือแก้ไฟล์ใน `database/migrations/` เอง หากต้องการฟิลด์เพิ่มให้ปรึกษา Tech Lead
   - ห้ามรันคำสั่งทำลายข้อมูล เช่น `migrate:fresh`
4. **Code Quality:**
   - บังคับใส่ `declare(strict_types=1);` ที่บรรทัดแรกของไฟล์ PHP ทุกไฟล์
   - กำหนด Type Hinting สำหรับ Parameter และ Return Type ทุกจุด
   - เขียน DocBlock และ Comment อธิบายตรรกะเป็น **ภาษาไทย**
