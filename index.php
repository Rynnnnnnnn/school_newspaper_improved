<?php require_once __DIR__ . '/writer/classloader.php'; ?>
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
    .navbar {
      background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
    }
    .navbar-brand {
      font-family: 'Comic Neue', cursive;
      font-size: 1.8rem;
      color: #fff !important;
    }
    .hero-text {
      font-family: 'Comic Neue', cursive;
      font-size: 2.2rem;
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
    footer {
      margin-top: 40px;
      background: #355E3B;
      color: white;
      text-align: center;
      padding: 20px;
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark shadow">
    <a class="navbar-brand" href="#">
      <i class="fa-solid fa-graduation-cap"></i> School Newspaper
    </a>
  </nav>

  <!-- Hero -->
  <div class="container text-center mt-4">
    <div class="hero-text">📚 Welcome to our School Newspaper! ✨</div>
    <p class="lead">Stay updated with fun, creative, and inspiring school stories written by students and teachers!</p>
  </div>

  <!-- Roles Section -->
  <div class="container mt-5">
    <div class="row">
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-body text-center">
            <h1>✍️ Writer</h1>
            <img src="https://images.unsplash.com/photo-1577900258307-26411733b430?q=80&w=1170&auto=format&fit=crop" class="img-fluid rounded mb-3">
            <p>Writers share creative, informative, and inspiring stories from our school community.</p>
            <a href="writer/login.php" class="btn btn-primary">Login as Writer</a>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card shadow">
          <div class="card-body text-center">
            <h1>👩‍🏫 Admin</h1>
            <img src="https://plus.unsplash.com/premium_photo-1661582394864-ebf82b779eb0?q=80&w=1170&auto=format&fit=crop" class="img-fluid rounded mb-3">
            <p>Admins ensure the quality of articles and keep everything aligned with our school’s vision.</p>
            <a href="admin/login.php" class="btn btn-primary">Login as Admin</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Articles Section -->
  <div class="container mt-5">
    <div class="hero-text text-center">📰 Latest Articles</div>
    <div class="row justify-content-center mb-4">
        <div class="col-md-8">
            <form action="index.php" method="GET">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search for articles...">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">Search</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-md-8">
        <?php 
        if (isset($_GET['search'])) {
            $articles = $articleObj->searchArticles($_GET['search']);
        } else {
            $articles = $articleObj->getActiveArticles();
        }
        ?>
        <?php foreach ($articles as $article) { ?>
          <div class="card mt-4 shadow">
            <div class="card-body">
              <h1><?php echo $article['title']; ?></h1> 
              <span class="badge badge-pill badge-primary"><?php echo $article['category_name']; ?></span>
              <?php if ($article['is_admin'] == 1) { ?>
                <span class="badge badge-pill badge-info">👩‍🏫 Message From Admin</span>
              <?php } else { ?>
                <span class="badge badge-pill badge-success">✍️ Written by Student</span>
              <?php } ?>
              <br>
              <small><strong><?php echo $article['username'] ?></strong> • <?php echo $article['created_at']; ?> </small>
              <?php if (!empty($article['image_path'])) { ?>
                <img src="<?php echo $article['image_path']; ?>" class="img-fluid rounded my-3" alt="Article Image">
              <?php } ?>
              <p class="mt-2"><?php echo $article['content']; ?></p>
            </div>
          </div>  
        <?php } ?>   
      </div>
    </div>
  </div>
</body>
</html>
