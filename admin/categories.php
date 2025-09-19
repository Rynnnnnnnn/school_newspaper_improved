<?php 
session_start();
if (!isset($_SESSION['user_id']) || !$_SESSION['is_admin']) {
    header("Location: login.php");
    exit();
}

include_once 'classloader.php';

$database = new Database();
$db = $database->get_connection();

$category = new Category($db);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    $category->category_name = $_POST['category_name'];
    if ($category->create()) {
        $success_message = "Category added successfully.";
    } else {
        $error_message = "Unable to add category.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_category'])) {
    $category->category_id = $_POST['category_id'];
    if ($category->delete()) {
        $success_message = "Category deleted successfully.";
    } else {
        $error_message = "Unable to delete category.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_category'])) {
    $category->category_id = $_POST['category_id'];
    $category->category_name = $_POST['category_name'];
    if ($category->edit()) {
        $success_message = "Category updated successfully.";
    } else {
        $error_message = "Unable to update category.";
    }
}

$stmt = $category->read();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <?php include_once 'includes/navbar.php'; ?>
    <div class="container mt-4">
        <h2>Manage Categories</h2>
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>
        <div class="card">
            <div class="card-header">Add New Category</div>
            <div class="card-body">
                <form action="categories.php" method="POST">
                    <div class="form-group">
                        <label for="category_name">Category Name</label>
                        <input type="text" name="category_name" id="category_name" class="form-control" required>
                    </div>
                    <button type="submit" name="add_category" class="btn btn-primary">Add Category</button>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">Existing Categories</div>
            <div class="card-body">
                <ul class="list-group">
                    <?php foreach ($categories as $cat): ?>
                        <li class="list-group-item">
                            <?php echo htmlspecialchars($cat['category_name']); ?>
                            <form action="categories.php" method="POST" class="float-right ml-2">
                                <input type="hidden" name="category_id" value="<?php echo $cat['category_id']; ?>">
                                <button type="submit" name="delete_category" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                            <button class="btn btn-warning btn-sm float-right" onclick="showEditForm(<?php echo $cat['category_id']; ?>, '<?php echo htmlspecialchars($cat['category_name']); ?>')">Edit</button>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div id="edit-form-container" class="card mt-4" style="display: none;">
            <div class="card-header">Edit Category</div>
            <div class="card-body">
                <form action="categories.php" method="POST">
                    <input type="hidden" name="category_id" id="edit-category-id">
                    <div class="form-group">
                        <label for="edit-category-name">Category Name</label>
                        <input type="text" name="category_name" id="edit-category-name" class="form-control" required>
                    </div>
                    <button type="submit" name="edit_category" class="btn btn-primary">Save Changes</button>
                    <button type="button" class="btn btn-secondary" onclick="hideEditForm()">Cancel</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showEditForm(id, name) {
            document.getElementById('edit-category-id').value = id;
            document.getElementById('edit-category-name').value = name;
            document.getElementById('edit-form-container').style.display = 'block';
        }

        function hideEditForm() {
            document.getElementById('edit-form-container').style.display = 'none';
        }
    </script>
</body>
</html>
