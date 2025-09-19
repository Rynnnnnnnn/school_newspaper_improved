<?php  
require_once '../classloader.php';

if (isset($_POST['insertNewUserBtn'])) {
	$username = htmlspecialchars(trim($_POST['username']));
	$email = htmlspecialchars(trim($_POST['email']));
	$password = trim($_POST['password']);
	$confirm_password = trim($_POST['confirm_password']);

	if (!empty($username) && !empty($email) && !empty($password) && !empty($confirm_password)) {
		if ($password == $confirm_password) {
			if (!$userObj->usernameExists($username)) {
				if ($userObj->registerUser($username, $email, $password)) {
					header("Location: ../login.php");
				} else {
					$_SESSION['message'] = "An error occured with the query!";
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

if (isset($_GET['logoutUserBtn'])) {
	$userObj->logout();
	header("Location: ../index.php");
}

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
		header("Location: ../articles_submitted.php");
	}
}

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
			$imagePath = "uploads/" . $imageName;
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

if (isset($_POST['approve'])) {
    $request_id = $_POST['request_id'];
    $article_id = $_POST['article_id'];
    $requested_content = $_POST['requested_content'];
    $requester_id = $_POST['requester_id'];

    // Update article content
    $articleObj->updateArticleContent($article_id, $requested_content);

    // Mark request as accepted
    $editRequestObj->acceptEditRequest($request_id);

    // Notify writer
    $message = "Your edit request for article #{$article_id} has been approved.";
    $notificationObj->createNotification($requester_id, $message);

    header("Location: ../edit_requests.php?status=approved");
    exit();
} elseif (isset($_POST['reject'])) {
    $request_id = $_POST['request_id'];
    $requester_id = $_POST['requester_id'];
    $article_id = $_POST['article_id'];

    // Mark request as rejected
    $editRequestObj->rejectEditRequest($request_id);

    // Notify writer
    $message = "Your edit request for article #{$article_id} has been rejected.";
    $notificationObj->createNotification($requester_id, $message);

    header("Location: ../edit_requests.php?status=rejected");
    exit();
}
