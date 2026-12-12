<?php require_once __DIR__.'/_crud.php';
crud('categories','Kategoriyalar',['name'=>['Nomi','text']],'SELECT * FROM categories',['id'=>'ID','name'=>'Nomi']);
