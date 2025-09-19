<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
}  

$database = new Database();
$db = $database->get_connection();

$category = new Category($db);
$stmt = $category->read();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    .article-img {
      max-height: 300px;
      object-fit: cover;
      width: 100%;
      border-radius: 12px;
      margin: 15px 0;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container-fluid">
    <!-- Welcome message -->
    <div class="hero-text text-center">
      👋 Hello, <span class="text-success"><?php echo $_SESSION['username']; ?></span>!  
      Share your thoughts and articles below ✍️
    </div>

    <div class="row justify-content-center">
      <div class="col-md-8">
        <!-- Article Submission Form -->
        <form action="core/handleForms.php" method="POST" enctype="multipart/form-data" class="shadow p-4 rounded bg-white">
          <h4 class="mb-3">📝 Submit a New Article</h4>
          <div class="form-group">
            <input type="text" class="form-control mt-2" name="title" placeholder="Enter article title" required>
          </div>
          <div class="form-group">
            <textarea name="description" class="form-control mt-2" placeholder="Write your article here..." required></textarea>
          </div>
          <div class="form-group">
            <label for="category_id">Category</label>
            <select name="category_id" id="category_id" class="form-control">
                <?php 
                    foreach ($categories as $cat) {
                        echo "<option value='{$cat['category_id']}'>{$cat['category_name']}</option>";
                    }
                ?>
            </select>
          </div>
          <div class="form-group">
            <label for="article_image">📸 Upload an Image (optional)</label>
            <input type="file" class="form-control-file" name="article_image" accept="image/*">
          </div>
          <input type="submit" class="btn btn-custom form-control mt-3" name="insertArticleBtn" value="Publish Article">
        </form>

        <!-- Articles Section -->
        <div class="hero-text text-center mt-5">📰 Published Articles</div>
        <?php $articles = $articleObj->getActiveArticles(); ?>
        <?php foreach ($articles as $article) { ?>
          <div class="card mt-4 shadow">
            <div class="card-body">
              <h1><?php echo $article['title']; ?></h1> 
              <?php if ($article['is_admin'] == 1) { ?>
                <span class="badge badge-pill badge-info">👩‍🏫 Message From Admin</span>
              <?php } else { ?>
                <span class="badge badge-pill badge-success">✍️ Student Article</span>
              <?php } ?>
              <br>
              <small><strong><?php echo $article['username'] ?></strong> • <?php echo $article['created_at']; ?> </small>

              <!-- Show image if exists -->
              <?php if (!empty($article['image_path'])) { ?>
                <img src="../<?php echo $article['image_path']; ?>" class="article-img" alt="Article Image">
              <?php } ?>

              <p class="mt-2"><?php echo $article['content']; ?> </p>

              <!-- Request Edit Button -->
              <a href="request_edit.php?article_id=<?php echo $article['article_id']; ?>" class="btn btn-info btn-sm float-right">Request Edit</a>
            </div>
          </div>  
        <?php } ?> 
      </div>
    </div>
  </div>
</body>
</html>
