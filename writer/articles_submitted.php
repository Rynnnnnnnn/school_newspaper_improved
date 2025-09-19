<?php require_once 'classloader.php'; ?>

<?php 
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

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

// Debugging output
// echo "<pre>";
// print_r($categories);
// echo "</pre>";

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
    <!-- Article submission form -->
    <div class="row justify-content-center">
      <div class="col-md-8">
        <form action="core/handleForms.php" method="POST" enctype="multipart/form-data" class="shadow p-4 rounded bg-white mt-4">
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
            <label><b>Upload Image (optional):</b></label>
            <input type="file" class="form-control-file" name="article_image" accept="image/*">
          </div>
          <input type="submit" class="btn btn-custom form-control mt-3" name="insertArticleBtn" value="Publish Article">
        </form>

        <!-- My Articles Section -->
        <div class="hero-text text-center mt-5">📂 My Articles</div>
        <p class="text-center text-muted">💡 Double click on a card to edit your article</p>

        <?php $articles = $articleObj->getArticlesByUserID($_SESSION['user_id']); ?>
        <?php foreach ($articles as $article) { ?>
        <div class="card mt-4 shadow articleCard">
          <div class="card-body">
            <h1><?php echo $article['title']; ?></h1> 
            <small><strong><?php echo $article['username'] ?></strong> • <?php echo $article['created_at']; ?> </small>
            
            <!-- Status Badges -->
            <?php if ($article['is_active'] == 0) { ?>
              <p><span class="badge badge-warning">⏳ Pending Review</span></p>
            <?php } ?>
            <?php if ($article['is_active'] == 1) {
                $category = new Category($db);
                $category->category_id = $article['category_id'];
                $category_name = $category->read()->fetch(PDO::FETCH_ASSOC)['category_name'];
                ?>
              <p><span class="badge badge-success">✅ Active</span> <span class="badge badge-info"><?php echo $category_name; ?></span></p>
            <?php } ?>

            <?php if (!empty($article['image_path'])) { ?>
              <img src="../<?php echo $article['image_path']; ?>" class="img-fluid rounded my-3" alt="Article Image">
            <?php } ?>

            <p><?php echo $article['content']; ?> </p>

            <!-- Delete Button -->
            <form class="deleteArticleForm">
              <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>" class="article_id">
              <input type="submit" class="btn btn-danger float-right mb-4 deleteArticleBtn" value="🗑️ Delete">
            </form>

            <!-- Request Edit Button -->
            <a href="request_edit.php?article_id=<?php echo $article['article_id']; ?>" class="btn btn-info float-right mb-4 mr-2">Request Edit</a>

            <!-- Update Form (Hidden by Default) -->
            <div class="updateArticleForm d-none mt-4">
              <h4>✏️ Edit Article</h4>
              <form action="core/handleForms.php" method="POST" enctype="multipart/form-data">
                <div class="form-group mt-2">
                  <input type="text" class="form-control" name="title" value="<?php echo $article['title']; ?>">
                </div>
                <div class="form-group">
                  <textarea name="description" class="form-control"><?php echo $article['content']; ?></textarea>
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
                <div class="form-group">
                  <label><b>Change Image (optional):</b></label>
                  <input type="file" class="form-control-file" name="article_image" accept="image/*">
                </div>
                <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
                <input type="submit" class="btn btn-custom float-right mt-3" name="editArticleBtn" value="Update">
              </form>
            </div>
          </div>
        </div>  
        <?php } ?> 
      </div>
    </div>
  </div>

  <!-- JS for Edit/Delete -->
  <script>
    $('.articleCard').on('dblclick', function () {
      var updateArticleForm = $(this).find('.updateArticleForm');
      updateArticleForm.toggleClass('d-none');
    });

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
            }
            else{
              alert("Deletion failed");
            }
          }
        })
      }
    })
  </script>
</body>
</html>
