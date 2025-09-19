<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
}  
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap & Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Comic+Neue:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f7faff;
    }
    .hero-text {
      font-family: 'Comic Neue', cursive;
      font-size: 2rem;
      margin: 20px 0;
      color: #355E3B;
    }
    .card {
      border-radius: 20px;
      border: 3px solid #ffd966;
      background: #fffef5;
      transition: transform 0.2s ease-in-out;
    }
    .card:hover {
      transform: scale(1.02);
    }
    .card-body h1 {
      font-size: 1.5rem;
      color: #355E3B;
    }
    textarea {
      min-height: 120px;
    }
    .btn-custom {
      background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
      border: none;
      color: white;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container-fluid">
    <div class="hero-text text-center">
      🤝 Shared Articles
    </div>

    <div class="row justify-content-center">
      <div class="col-md-8">
        <?php $sharedArticles = $editRequestObj->getAcceptedEditRequestsByRequesterId($_SESSION['user_id']); ?>
        <?php if (empty($sharedArticles)) { ?>
          <div class="card mt-4 shadow">
            <div class="card-body">
              <p class="text-center">No articles have been shared with you for editing.</p>
            </div>
          </div>
        <?php } else { ?>
          <?php foreach ($sharedArticles as $article) { ?>
            <div class="card mt-4 shadow">
              <div class="card-body">
                <h1><?php echo $article['title']; ?></h1> 
                <small><strong><?php echo $article['author_username'] ?></strong> • <?php echo $article['created_at']; ?> </small>
                
                <?php if (!empty($article['image_path'])) { ?>
                  <img src="../<?php echo $article['image_path']; ?>" class="img-fluid rounded my-3" alt="Article Image">
                <?php } ?>

                <p><?php echo $article['content']; ?> </p>

                <!-- You can add an edit button here if you want the writer to be able to edit the article directly -->
                <!-- <a href="edit_shared_article.php?article_id=<?php echo $article['article_id']; ?>" class="btn btn-custom">Edit Article</a> -->
              </div>
            </div>  
          <?php } ?> 
        <?php } ?>
      </div>
    </div>
  </div>
</body>
</html>