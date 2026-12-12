<?php require_once __DIR__.'/_crud.php';
crud('posts','Yangiliklar / Blog',['title'=>['Sarlavha','text'],'body'=>['Matn','textarea'],'image'=>['Rasm','file']],'SELECT * FROM posts ORDER BY id DESC',['title'=>'Sarlavha','created_at'=>'Sana']);
