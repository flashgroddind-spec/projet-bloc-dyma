<?php 
require_once __DIR__ . '/database/database.php';
// je vais retire mon fichier security
// require_once __DIR__ . '/database/security.php';
//


$authDB = require_once __DIR__ . '/database/security.php';
$currentUser = $authDB->isLoggedin();

// je vais aussi retirer ceci 
// $currentUser = isLoggedin();
//
$articleDB = require_once __DIR__ .'/database/models/ArticleDB.php';
$_GET = filter_input_array(INPUT_GET, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
$id = $_GET['id'] ?? '';

if (!$id) {
    header('Location: /');
} else {
   
    $article = $articleDB->fetchOne($id);
  }
  ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <!-- j'ai retirer la partie head -->
    <?php require_once "includes/head.php" ?>
    <link rel="stylesheet" href="/public/css/show-article.css">
    <title>Article</title>
</head>


<body>

 <div class="container">
         <!-- j'ai retirer la partie du header -->
     <?php require_once "includes/header.php" ?>
       <div class="content">
            <div class="article-container">
                <a class="article-back" href="/"> Retour a la liste des articles</a>
                <div class="article-cover-img" style="background-image: url(<?= $article['image'] ?>"></div>
                <h1 class="article-title"><?= $article['title'] ?></h1>
                <div class="separator"></div>
                <p class="article-content"><?= $article['content'] ?></p>
                <p class="article-author"><?= $article['firstname']. ' '.$article['lastname'] ?></p>
               <?php if ($currentUser && $currentUser['id'] === $article['author']) : ?>
                <div class="action">
                    <a class="btn btn-secondary" href="/delete-article.php?id=<?= $article['id'] ?>">Supprimer</a>
                    <a class="btn btn-primary" href="/form-article.php?id=<?= $article['id'] ?>">Editer l'article</a>
                </div>
                <?php endif; ?>
               </div>
            </div>
     <?php require_once "includes/footer.php" ?>
</div>    

     
</body>
</html>


