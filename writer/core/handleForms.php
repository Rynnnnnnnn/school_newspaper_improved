<?php  
require_once '../classloader.php';

// REGISTER USER
if (isset($_POST['insertNewUserBtn'])) {
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $role = isset($_POST['role']) ? $_POST['role'] : 'writer'; // default writer

    if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {
        if ($password == $confirm_password) {
            if (!$userObj->usernameExists($username)) {
                $is_admin = ($role === 'admin') ? 1 : 0;

                if ($userObj->registerUser($username, $email, $password, $is_admin)) {
                    header("Location: ../login.php");
                } else {
                    $_SESSION['message'] = "An error occurred with the query!";
                    $_SESSION['status'] = '400';
                    header("Location: ../register.php");
                }
            } else {
                $_SESSION['message'] = $username . " as username is already taken";
                $_SESSION['status'] = '400';
                header("Location: ../register.php");
            }
        } else {
            $_SESSION['message'] = "Please make sure both passwords are equal";
            $_SESSION['status'] = '400';
            header("Location: ../register.php");
        }
    } else {
        $_SESSION['message'] = "Please make sure there are no empty input fields";
        $_SESSION['status'] = '400';
        header("Location: ../register.php");
    }
}

// LOGIN
if (isset($_POST['loginUserBtn'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        if ($userObj->loginUser($email, $password)) {
            header("Location: ../index.php");
        } else {
            $_SESSION['message'] = "Username/password invalid";
            $_SESSION['status'] = "400";
            header("Location: ../login.php");
        }
    } else {
        $_SESSION['message'] = "Please make sure there are no empty input fields";
        $_SESSION['status'] = '400';
        header("Location: ../login.php");
    }
}

// LOGOUT
if (isset($_GET['logoutUserBtn'])) {
    $userObj->logout();
    header("Location: ../index.php");
}

// INSERT ARTICLE
if (isset($_POST['insertArticleBtn'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $author_id = $_SESSION['user_id'];
    $category_id = $_POST['category_id'];

    $imagePath = null;
    if (isset($_FILES['article_image']) && $_FILES['article_image']['error'] == 0) {
        $targetDir = "../../uploads/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $imageName = time() . "_" . basename($_FILES["article_image"]["name"]);
        $targetFile = $targetDir . $imageName;

        if (move_uploaded_file($_FILES["article_image"]["tmp_name"], $targetFile)) {
            $imagePath = "uploads/" . $imageName;
        }
    }

    if ($articleObj->createArticle($title, $description, $author_id, $category_id, $imagePath)) {
        header("Location: ../index.php");
    }
}

// EDIT ARTICLE
if (isset($_POST['editArticleBtn'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $article_id = $_POST['article_id'];
    $category_id = $_POST['category_id'];

    $imagePath = null;
    if (isset($_FILES['article_image']) && $_FILES['article_image']['error'] == 0) {
        $targetDir = "../../uploads/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $imageName = time() . "_" . basename($_FILES["article_image"]["name"]);
        $targetFile = $targetDir . $imageName;

        if (move_uploaded_file($_FILES["article_image"]["tmp_name"], $targetFile)) {
            $imagePath = "writer/uploads/" . $imageName;
        }
    }

    if ($articleObj->updateArticle($article_id, $title, $description, $category_id, $imagePath)) {
        header("Location: ../articles_submitted.php");
    }
}

if (isset($_POST['deleteArticleBtn'])) {
    error_log("Delete article request received for article_id: " . $_POST['article_id']);
	$article_id = $_POST['article_id'];
	$article = $articleObj->deleteArticle($article_id);
	if ($article) {
		$message = "Your article titled '" . $article['title'] . "' has been deleted by an admin.";
		$notificationObj->createNotification($article['author_id'], $message);
		echo true;
	} else {
		echo false;
	}
}

if (isset($_POST['acceptEditRequest'])) {
    $request_id = $_POST['request_id'];
    $article_id = $_POST['article_id'];
    $requested_content = $_POST['requested_content'];

    // Get the requester_id from the edit_requests table
    $edit_request = $editRequestObj->getEditRequestById($request_id);
    $requester_id = $edit_request['requester_id'];

    // Update article content
    $articleObj->updateArticleContent($article_id, $requested_content);

    // Mark request as accepted
    $editRequestObj->acceptEditRequest($request_id);

    // Notify writer who made the request
    $message = "Your edit request for article #{$article_id} has been approved.";
    $notificationObj->createNotification($requester_id, $message);

    header("Location: ../notifications.php?status=approved");
    exit();
} elseif (isset($_POST['rejectEditRequest'])) {
    $request_id = $_POST['request_id'];

    // Get the requester_id from the edit_requests table
    $edit_request = $editRequestObj->getEditRequestById($request_id);
    $requester_id = $edit_request['requester_id'];
    $article_id = $edit_request['article_id'];

    // Mark request as rejected
    $editRequestObj->rejectEditRequest($request_id);

    // Notify writer who made the request
    $message = "Your edit request for article #{$article_id} has been rejected.";
    $notificationObj->createNotification($requester_id, $message);

    header("Location: ../notifications.php?status=rejected");
    exit();
}

if (isset($_POST['submitEditRequest'])) {
    $article_id = $_POST['article_id'];
    $original_content = $_POST['original_content'];
    $requested_content = $_POST['requested_content'];
    $requester_id = $_SESSION['user_id'];

    // Create edit request
    $request_id = $editRequestObj->createEditRequest($article_id, $requester_id, $original_content, $requested_content);

    // Get article author's ID for notification
    $article = $articleObj->getArticles($article_id);
    $author_id = $article['author_id'];
    $article_title = $article['title'];

    // Create notification for the author
    $message = "A writer has requested an edit for your article: '" . $article_title . "'. You can approve or reject this request below. <span style='display:none'>(request_id:" . $request_id . ")</span>";
    $notificationObj->createNotification($author_id, $message);

    header("Location: ../articles_submitted.php?status=edit_request_sent");
    exit();
}
