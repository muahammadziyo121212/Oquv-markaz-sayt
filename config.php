<?php
define('DB_PATH', __DIR__ . '/data/app.sqlite');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', '/uploads/');
define('ADMIN_DEFAULT_USER', 'admin');
define('ADMIN_DEFAULT_PASS', 'admin123'); // kirgandan keyin o'zgartiring
define('PYTHON_BIN', is_file('/opt/venv/bin/python') ? '/opt/venv/bin/python' : 'python3');
if (session_status() === PHP_SESSION_NONE) session_start();
