<?php require_once __DIR__.'/_crud.php';
crud('teachers','O‘qituvchilar',['name'=>['Ism','text'],'subject'=>['Fan / yo‘nalish','text'],'bio'=>['Qisqacha ma’lumot','textarea'],'photo'=>['Rasm','file']],'SELECT * FROM teachers',['name'=>'Ism','subject'=>'Yo‘nalish']);
