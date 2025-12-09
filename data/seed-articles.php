<?php 
$articles = json_decode(file_get_contents("./articles.json"), true);


// $dns = 'mysql:host=127.0.0.1;port=3306;dbname=blog;charset=utf8';
$dns = 'mysql:host=localhost;dbname=blog';
$user = 'Grodd';
$pwd = 'Grodd2003$#';



$pdo = new PDO($dns, $user, $pwd);

$statement = $pdo->prepare('
    INSERT INTO article (
      title,
      category,
      content,
      image
     ) VALUES (
      :title,
      :category,
      :content,
      :image

    )');

    foreach ($articles as $article) {
        $statement->bindValue(':title', $article['title']);
        $statement->bindValue(':category', $article['category']);
        $statement->bindValue(':content', $article['content']);
        $statement->bindValue(':image', $article['image']);
        $statement->execute();
    }
 

