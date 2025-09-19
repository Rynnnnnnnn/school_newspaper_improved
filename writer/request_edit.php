<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if ($userObj->isAdmin()) {
  header("Location: ../admin/index.php");
}  

$article_id = $_GET['article_id'] ?? null;
$article = null;

if ($article_id) {
    $article = $articleObj->getArticles($article_id);
    if (!$article) {
        // Article not found or not accessible by this user
        header("Location: articles_submitted.php");
        exit();
    }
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
      ✏️ Request Edit for Article: <?php echo $article['title']; ?>
    </div>

    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow mt-4">
          <div class="card-body">
            <h4>Original Content:</h4>
            <p><?php echo $article['content']; ?></p>

            <form action="core/handleForms.php" method="POST">
              <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
              <input type="hidden" name="original_content" value="<?php echo htmlspecialchars($article['content']); ?>">
              <div class="form-group mt-4">
                <label for="requested_content">Proposed Changes:</label>
                <textarea name="requested_content" id="requested_content" class="form-control" rows="10" required><?php echo $article['content']; ?></textarea>
              </div>
              <button type="submit" name="submitEditRequest" class="btn btn-custom float-right">Submit Edit Request</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>