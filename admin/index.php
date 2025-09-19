<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
}  

$articleCount = $articleObj->countArticles();
$categoryCount = (new Category($databaseObj->get_connection()))->countCategories();
$userCount = $userObj->countUsers();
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
      color: #2c3e50;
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
    .badge-custom {
      background: #4facfe;
      color: white;
      padding: 5px 10px;
      border-radius: 12px;
      font-size: 0.9rem;
    }
    .dashboard-card {
        background: linear-gradient(45deg, #008080, #2c3e50);
        color: white;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 20px;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container-fluid">
    <!-- Welcome message -->
    <div class="hero-text text-center">
      👋 Hello, Admin <span class="text-success"><?php echo $_SESSION['username']; ?></span>!  
      Manage and post articles below 📢
    </div>

    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="dashboard-card text-center">
                <h3><i class="fas fa-newspaper"></i> Articles</h3>
                <p class="display-4"><?php echo $articleCount; ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card text-center">
                <h3><i class="fas fa-tags"></i> Categories</h3>
                <p class="display-4"><?php echo $categoryCount; ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="dashboard-card text-center">
                <h3><i class="fas fa-users"></i> Users</h3>
                <p class="display-4"><?php echo $userCount; ?></p>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-8">
        <!-- Admin Article Form -->
        <form action="core/handleForms.php" method="POST" enctype="multipart/form-data" class="shadow p-4 rounded bg-white">
          <h4 class="mb-3">📝 Post an Announcement</h4>
          <div class="form-group">
            <input type="text" class="form-control mt-2" name="title" placeholder="Enter announcement title" required>
          </div>
          <div class="form-group">
            <textarea name="description" class="form-control mt-2" placeholder="Write your announcement here..." required></textarea>
          </div>
          <div class="form-group">
            <label><b>Upload Image (optional):</b></label>
            <input type="file" class="form-control-file" name="article_image" accept="image/*">
          </div>
          <input type="submit" class="btn btn-custom form-control mt-3" name="insertAdminArticleBtn" value="Publish">
        </form>

        <!-- Articles Section -->
        <div class="hero-text text-center mt-5">📰 All Published Articles</div>
        <?php $articles = $articleObj->getActiveArticles(); ?>
        <?php foreach ($articles as $article) { ?>
          <div class="card mt-4 shadow">
            <div class="card-body">
              <h1><?php echo $article['title']; ?></h1> 
              <?php if ($article['is_admin'] == 1) { ?>
                <span class="badge-custom">📢 Admin Announcement</span>
              <?php } else { ?>
                <span class="badge badge-success">✍️ Student Article</span>
              <?php } ?>
              <br>
              <small><strong><?php echo $article['username'] ?></strong> • <?php echo $article['created_at']; ?> </small>
              <?php if (!empty($article['image_path'])) { ?>
                <img src="../<?php echo $article['image_path']; ?>" class="img-fluid rounded my-3" alt="Article Image">
              <?php } ?>
              <p class="mt-2"><?php echo $article['content']; ?> </p>
            </div>
          </div>  
        <?php } ?> 
      </div>
    </div>
  </div>
</body>
</html>
