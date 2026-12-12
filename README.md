# Nova Academy — o'quv markaz sayti

PHP + SQLite + Bootstrap 5 + GSAP, Python (eksport moduli).

## Lokal ishga tushirish
    php -S localhost:8000
Sayt: http://localhost:8000  |  Admin: http://localhost:8000/admin/login.php
Login: `admin` / Parol: `admin123` (Sozlamalardan o'zgartiring!)

## Render.com deploy
1. Loyihani GitHub'ga yuklang.
2. Render → New → Web Service → repo → Runtime: **Docker**.
3. Ma'lumotlar saqlanishi uchun Disk qo'shing: Mount path `/var/www/html/data` (va `/var/www/html/uploads`).
Bepul rejada disk bo'lmasa, qayta deploy qilganda ma'lumotlar tozalanadi.
