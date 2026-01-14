# วิธีการนำขึ้น Cloud (Railway / Render) ☁️

ทำตามขั้นตอนนี้เพื่อนำโปรเจกต์ของคุณขึ้นระบบ Cloud ครับ:

## 1. เตรียมโค้ดสำหรับ GitHub

1. สมัครใช้งาน [GitHub](https://github.com/) (ถ้ายังไม่มี)
2. สร้าง Repository ใหม่ชื่อ `vxcxc-bookstore`
3. อัปโหลดไฟล์ทั้งหมดในโฟลเดอร์นี้ขึ้นไป (ยกเว้นไฟล์ที่ระบุใน `.gitignore`)

## 2. ตั้งค่าบน Railway.app (แนะนำเพราะง่าย)

1. เข้าเว็บ [Railway.app](https://railway.app/) และ Login ด้วย GitHub
2. กด **+ New Project** -> **Deploy from GitHub repository**
3. เลือก Repository `vxcxc-bookstore` ที่คุณสร้างไว้
4. **เพิ่มฐานข้อมูล:** กดปุ่ม **+ Add** -> **Database** -> **Add MySQL**
5. **ตั้งค่าตัวแปร (Variables):**
   ที่ตัวบริการเว็บหลักของคุณ (ไม่ใช่ตัว MySQL) ไปที่เมนู **Variables** แล้วกด **Reference Variables** เพื่อดึงค่าจาก MySQL มาใส่ ดังนี้:
   - `DB_HOST`: `${{MySQL.MYSQLHOST}}`
   - `DB_NAME`: `${{MySQL.MYSQLDATABASE}}`
   - `DB_USER`: `${{MySQL.MYSQLUSER}}`
   - `DB_PASS`: `${{MySQL.MYSQLPASSWORD}}`
   - `DB_PORT`: `${{MySQL.MYSQLPORT}}`

## 3. นำเข้าข้อมูล (Import SQL)

1. ไปที่บริการ MySQL ใน Railway
2. หาเมนู **Connect** แล้วใช้ข้อมูลนั้นเชื่อมต่อผ่านโปรแกรมอย่าง **HeidiSQL** หรือ **DBeaver**
3. หรือใช้คำสั่ง SQL ในหน้า Dashboard ของ Railway เพื่อสร้าง Table ตามในไฟล์ `database.sql`

## 4. เว็บพร้อมใช้งาน!

Railway จะให้ URL มา (เช่น `https://vxcxc-production.up.railway.app`) คุณสามารถใช้งานและส่งให้คนอื่นได้ทันทีครับ 🎉

---

> [!NOTE]
> ระบบได้ถูกตั้งค่าให้รองรับการดึงค่าจาก Environment Variables เรียบร้อยแล้ว (ตรวจเช็คได้ใน `api/config.php`)
