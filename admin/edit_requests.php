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
    .content-diff {
        border: 1px solid #ccc;
        padding: 10px;
        border-radius: 5px;
        background-color: #f8f9fa;
    }
  </style>
</head>
<body>
  <?php include 'includes/navbar.php'; ?>

  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-md-10">

        <div class="card shadow mt-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Pending Edit Requests</h4>
            </div>
            <div class="card-body">
                <?php $requests = $editRequestObj->getPendingEditRequests(); ?>
                <?php if (empty($requests)) { ?>
                    <p class="text-center">No pending edit requests.</p>
                <?php } else { ?>
                    <?php foreach ($requests as $request) { ?>
                        <div class="card mt-4 shadow">
                            <div class="card-body">
                                <h5>Article: <?php echo $request['article_title']; ?></h5>
                                <small class="text-muted">Requested by: <strong><?php echo $request['requester_name']; ?></strong> on <?php echo $request['created_at']; ?></small>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <h6>Original Content</h6>
                                        <div class="content-diff">
                                            <?php echo nl2br(htmlspecialchars($request['original_content'])); ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Requested Content</h6>
                                        <div class="content-diff">
                                            <?php echo nl2br(htmlspecialchars($request['requested_content'])); ?>
                                        </div>
                                    </div>
                                </div>

                                <form action="core/handleForms.php" method="POST" class="mt-3">
                                    <input type="hidden" name="request_id" value="<?php echo $request['request_id']; ?>">
                                    <input type="hidden" name="article_id" value="<?php echo $request['article_id']; ?>">
                                    <input type="hidden" name="requested_content" value="<?php echo htmlspecialchars($request['requested_content']); ?>">
                                    <input type="hidden" name="requester_id" value="<?php echo $request['requester_id']; ?>">
                                    <button type="submit" name="approve" class="btn btn-success">Approve</button>
                                    <button type="submit" name="reject" class="btn btn-danger">Reject</button>
                                </form>
                            </div>
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
