<?php require_once __DIR__.'/_crud.php';
$cats=db()->query('SELECT id,name FROM categories')->fetchAll(PDO::FETCH_KEY_PAIR);
$tch=db()->query('SELECT id,name FROM teachers')->fetchAll(PDO::FETCH_KEY_PAIR);
crud('courses','Kurslar',['title'=>['Nomi','text'],'category_id'=>['Kategoriya','select',$cats],'teacher_id'=>['O‘qituvchi','select',$tch],'short_desc'=>['Qisqa tavsif','text'],
 'program'=>['Dastur (modullar | bilan ajratilgan)','textarea'],'price'=>['Narxi (so‘m)','number'],'duration'=>['Davomiyligi','text'],'schedule'=>['Dars jadvali','text'],'image'=>['Rasm','file']],
 'SELECT c.*,k.name cat FROM courses c LEFT JOIN categories k ON k.id=c.category_id',['title'=>'Nomi','cat'=>'Kategoriya','price'=>'Narx']);
