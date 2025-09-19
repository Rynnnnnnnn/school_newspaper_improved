<?php require_once 'classloader.php'; ?>

<?php 
if (!$userObj->isLoggedIn()) {
  header("Location: login.php");
}

if (!$userObj->isAdmin()) {
  header("Location: ../writer/index.php");
}  
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>

  <style>
    body {
      font-family: "Arial";
      background-image: url("https://img.freepik.com/free-vector/winter-blue-pink-gradient-background-vector_53876-117275.jpg?t=st=1746104039~exp=1746107639~hmac=2f238261c795cf2f54851b4f9f1b1bda806f8a408384522f6de69dcd5115750f&w=1380");
      background-size: cover;
      background-attachment: fixed;
      background-position: center;
    }
    .card {
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }
    .card h1 {
      font-size: 1.5rem;
    }
    .updateArticleForm {
      margin-top: 20px;
      padding: 15px;
      border-radius: 8px;
      background: #f8f9fa;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-md-8">

        <!-- Submit Article Card -->
        <div class="card shadow mt-4">
          <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Submit a New Article</h4>
          </div>
          <div class="card-body">
            <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
              <div class="form-group">
                <input type="text" class="form-control mt-2" name="title" placeholder="Input title here" required>
              </div>
              <div class="form-group">
                <textarea name="description" class="form-control mt-2" placeholder="Submit your article!" rows="5" required></textarea>
              </div>
              <div class="form-group">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id" class="form-control">
                    <?php 
                        $category = new Category($db);
                        $stmt = $category->read();
                        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($categories as $cat) {
                            echo "<option value='{$cat['category_id']}'>{$cat['category_name']}</option>";
                        }
                    ?>
                </select>
              </div>
              <div class="form-group">
                <label><b>Upload Image (optional):</b></label>
                <input type="file" class="form-control-file" name="article_image" accept="image/*">
              </div>
              <input type="submit" class="btn btn-success form-control mt-3" name="insertArticleBtn" value="Submit Article">
            </form>
          </div>
        </div>

        <!-- User’s Articles -->
        <h2 class="display-5 text-center text-dark mt-5">📝 Your Articles (Double click to edit)</h2>

        <?php $articles = $articleObj->getArticlesByUserID($_SESSION['user_id']); ?>
        <?php foreach ($articles as $article) { ?>
        <div class="card mt-4 shadow articleCard">
          <div class="card-body">
            <h1><?php echo $article['title']; ?></h1> 
            <small class="text-muted">
              <strong><?php echo $article['username']; ?></strong> - <?php echo $article['created_at']; ?>
            </small>
            <?php if (!empty($article['image_path'])) { ?>
              <img src="../<?php echo $article['image_path']; ?>" class="img-fluid rounded my-3" alt="Article Image">
            <?php } ?>
            <p class="mt-2"><?php echo $article['content']; ?> </p>

            <!-- Delete Form -->
            <form class="deleteArticleForm d-inline">
              <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
              <input type="submit" class="btn btn-danger mb-2 deleteArticleBtn" value="Delete">
            </form>

            <!-- Edit Form (hidden by default) -->
            <div class="updateArticleForm d-none">
              <h4>Edit Article</h4>
              <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                <div class="form-group mt-2">
                  <input type="text" class="form-control" name="title" value="<?php echo $article['title']; ?>">
                </div>
                <div class="form-group">
                  <textarea name="description" class="form-control" rows="5"><?php echo $article['content']; ?></textarea>
                </div>
                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select name="category_id" id="category_id" class="form-control">
                        <?php 
                            $category = new Category($db);
                            $stmt = $category->read();
                            $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($categories as $cat) {
                                $selected = ($article['category_id'] == $cat['category_id']) ? 'selected' : '';
                                echo "<option value='{$cat['category_id']}' {$selected}>{$cat['category_name']}</option>";
                            }
                        ?>
                    </select>
                </div>
                  <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                  <input type="submit" class="btn btn-primary float-right mt-3" name="editArticleBtn" value="Update">
              </form>
            </div>
          </div>
        </div>  
        <?php } ?> 

      </div>
    </div>
  </div>

  <script>
    // Show edit form on double click
    $('.articleCard').on('dblclick', function () {
      var updateArticleForm = $(this).find('.updateArticleForm');
      updateArticleForm.toggleClass('d-none');
    });

    // Handle deletion
    $('.deleteArticleForm').on('submit', function (event) {
      event.preventDefault();
      var formData = {
        article_id: $(this).find('.article_id').val(),
        deleteArticleBtn: 1
      }
      if (confirm("Are you sure you want to delete this article?")) {
        $.ajax({
          type:"POST",
          url: "core/handleForms.php",
          data:formData,
          success: function (data) {
            if (data) {
              location.reload();
            } else {
              alert("Deletion failed");
            }
          }
        })
      }
    })
  </script>
</body>
</html>
