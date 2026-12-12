<?php
require_once __DIR__ . '/../config.php';
function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $init = !file_exists(DB_PATH);
    $pdo = new PDO('sqlite:' . DB_PATH);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
    if ($init) { create_schema($pdo); seed($pdo); }
    return $pdo;
}
function create_schema(PDO $p): void {
    $p->exec("
    CREATE TABLE settings (k TEXT PRIMARY KEY, v TEXT);
    CREATE TABLE admins (id INTEGER PRIMARY KEY, username TEXT UNIQUE, password TEXT);
    CREATE TABLE categories (id INTEGER PRIMARY KEY, name TEXT NOT NULL);
    CREATE TABLE teachers (id INTEGER PRIMARY KEY, name TEXT, subject TEXT, bio TEXT, photo TEXT);
    CREATE TABLE courses (
        id INTEGER PRIMARY KEY, category_id INTEGER REFERENCES categories(id) ON DELETE SET NULL,
        teacher_id INTEGER REFERENCES teachers(id) ON DELETE SET NULL, title TEXT NOT NULL,
        short_desc TEXT, program TEXT, price INTEGER, duration TEXT, schedule TEXT, image TEXT);
    CREATE TABLE posts (id INTEGER PRIMARY KEY, title TEXT, body TEXT, image TEXT,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP);
    CREATE TABLE leads (id INTEGER PRIMARY KEY, full_name TEXT NOT NULL, phone TEXT NOT NULL,
        course_id INTEGER, status TEXT DEFAULT 'new', created_at TEXT DEFAULT CURRENT_TIMESTAMP);");
}
function seed(PDO $p): void {
    $s = [
     'site_name'=>'Nova Academy','slogan'=>'Kelajagingizni bugun quring','logo'=>'',
     'phone'=>'+998 90 123 45 67','address'=>'Toshkent sh., Chilonzor tumani, 5-kvartal',
     'work_hours'=>'Du–Sha: 09:00 – 20:00','telegram'=>'https://t.me/novaacademy',
     'instagram'=>'https://instagram.com/novaacademy',
     'hero_title'=>'IT va tillarni premium darajada o‘rganing',
     'hero_text'=>'Amaliyotchi ustozlar, zamonaviy dasturlar va ish bilan ta’minlash.',
     'about_text'=>'Nova Academy 2018-yilda IT va xorijiy tillar yo‘nalishida o‘quvchilarga sifatli bilim berish maqsadida tashkil etilgan.',
     'mission'=>'Har bir o‘quvchiga zamonaviy kasb va ishonch berish.',
     'stat_students'=>'1500','stat_courses'=>'25','stat_teachers'=>'30','stat_years'=>'8'];
    $st = $p->prepare('INSERT INTO settings(k,v) VALUES(?,?)');
    foreach ($s as $k=>$v) $st->execute([$k,$v]);
    $p->prepare('INSERT INTO admins(username,password) VALUES(?,?)')
      ->execute([ADMIN_DEFAULT_USER, password_hash(ADMIN_DEFAULT_PASS, PASSWORD_DEFAULT)]);
    foreach (['Dasturlash','Dizayn','Xorijiy tillar','Marketing'] as $c)
        $p->prepare('INSERT INTO categories(name) VALUES(?)')->execute([$c]);
    $p->exec("INSERT INTO teachers(name,subject,bio) VALUES
     ('Jasur Karimov','Python / Web','8 yillik tajribali backend dasturchi.'),
     ('Madina Aliyeva','Ingliz tili','IELTS 8.5, 10 yillik o‘qitish tajribasi.'),
     ('Dilnoza Rahimova','UI/UX Dizayn','Xalqaro loyihalar dizayneri.'),
     ('Sardor Umarov','SMM / Marketing','50+ brend bilan ishlagan marketolog.')");
    $p->exec("INSERT INTO courses(category_id,teacher_id,title,short_desc,program,price,duration,schedule) VALUES
     (1,1,'Python Backend','Noldan professional darajagacha','Python asoslari|OOP va algoritmlar|Django va REST API|Yakuniy loyiha',1500000,'6 oy','Du-Chor-Ju 18:00'),
     (2,3,'UI/UX Dizayn','Figma bilan zamonaviy dizayn','Dizayn asoslari|Figma|Prototiplash|Portfolio',1300000,'4 oy','Se-Pay-Sha 17:00'),
     (3,2,'IELTS Intensive','7+ ball uchun intensiv kurs','Listening|Reading|Writing|Speaking',1200000,'4 oy','Se-Pay-Sha 16:00'),
     (4,4,'SMM Marketing','Ijtimoiy tarmoqlarda brend yaratish','Strategiya|Kontent|Targeting|Analitika',1000000,'3 oy','Du-Chor-Ju 15:00')");
    $p->exec("INSERT INTO posts(title,body) VALUES
     ('Bepul master-klass: Python 0 dan','Shu shanba kuni bepul master-klass bo‘lib o‘tadi. Joylar soni cheklangan, hoziroq ro‘yxatdan o‘ting!'),
     ('IELTS bo‘yicha 5 ta foydali maslahat','Imtihonga tayyorgarlikda eng muhim narsa — muntazamlik va to‘g‘ri strategiya.')");
}
