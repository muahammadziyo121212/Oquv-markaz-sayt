<?php
require_once __DIR__.'/../includes/functions.php';
if (empty($_SESSION['admin'])) { header('Location: /admin/login.php'); exit; }
