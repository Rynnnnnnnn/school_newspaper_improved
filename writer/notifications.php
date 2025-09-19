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
      🔔 Your Notifications
    </div>

    <div class="row justify-content-center">
      <div class="col-md-8">
        <?php 
          $notifications = $notificationObj->getNotificationsByUserId($_SESSION['user_id']);
          $notificationObj->markAsRead($_SESSION['user_id']);
        ?>

        <?php if (empty($notifications)) { ?>
          <div class="card mt-4 shadow">
            <div class="card-body">
              <p class="text-center">No new notifications.</p>
            </div>
          </div>
        <?php } else { ?>
          <?php foreach ($notifications as $notification) { 
            $is_edit_request = strpos($notification['message'], 'has requested an edit for your article:') !== false;
            $request_id = null;
            if ($is_edit_request) {
                preg_match('/request_id:(\d+)/', $notification['message'], $matches);
                if (isset($matches[1])) {
                    $request_id = $matches[1];
                }
            }
          ?>
            <div class="card mt-4 shadow">
              <div class="card-body">
                <p><?php echo $notification['message']; ?></p>
                <small class="text-muted">Received: <?php echo $notification['created_at']; ?></small>

                <?php if ($is_edit_request && $request_id) { 
                    $edit_request = $editRequestObj->getEditRequestById($request_id);
                    if ($edit_request && $edit_request['status'] == 'pending') { // Only show buttons if request is pending
                ?>
                    <hr>
                    <h5>Edit Request Details:</h5>
                    <p><b>Original Content:</b> <?php echo htmlspecialchars($edit_request['original_content']); ?></p>
                    <p><b>Requested Content:</b> <?php echo htmlspecialchars($edit_request['requested_content']); ?></p>
                    
                    <form action="core/handleForms.php" method="POST" class="d-inline">
                        <input type="hidden" name="request_id" value="<?php echo $request_id; ?>">
                        <input type="hidden" name="article_id" value="<?php echo $edit_request['article_id']; ?>">
                        <input type="hidden" name="requested_content" value="<?php echo htmlspecialchars($edit_request['requested_content']); ?>">
                        <button type="submit" name="acceptEditRequest" class="btn btn-success btn-sm">Accept</button>
                    </form>
                    <form action="core/handleForms.php" method="POST" class="d-inline ml-2">
                        <input type="hidden" name="request_id" value="<?php echo $request_id; ?>">
                        <button type="submit" name="rejectEditRequest" class="btn btn-danger btn-sm">Reject</button>
                    </form>
                <?php } else if ($edit_request && $edit_request['status'] == 'accepted') { ?>
                    <p class="text-success mt-2">This edit request has been accepted.</p>
                <?php } else if ($edit_request && $edit_request['status'] == 'rejected') { ?>
                    <p class="text-danger mt-2">This edit request has been rejected.</p>
                <?php } ?>
                <?php } ?>
              </div>
            </div>
          <?php } ?>
        <?php } ?>
      </div>
    </div>
  </div>
</body>
</html>