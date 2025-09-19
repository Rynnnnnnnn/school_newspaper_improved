<?php require_once 'classloader.php'; ?>
<html lang="en">
<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
  <style>
    body {
      font-family: "Arial";
      background-image: url("https://img.freepik.com/premium-photo/pastel-tone-purple-pink-blue-gradient-defocused-abstract-photo-smooth-lines_49683-4702.jpg?w=1380");
      background-size: cover;
      background-attachment: fixed;
    }
  </style>
  <title>Register</title>
</head>
<body>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8 p-5">
        <div class="card shadow">
         <?php  
         if (isset($_SESSION['message']) && isset($_SESSION['status'])) {
          if ($_SESSION['status'] == "200") {
            echo "<h5 style='color: green;'>{$_SESSION['message']}</h5>";
          } else {
            echo "<h5 style='color: red;'>{$_SESSION['message']}</h5>"; 
          }
        }
        unset($_SESSION['message']);
        unset($_SESSION['status']);
        ?>
        <div class="card-header">
          <h2>Register an Account</h2>
        </div>
        <form action="core/handleForms.php" method="POST">
          <div class="card-body">
            <div class="form-group">
              <label for="username">Username</label>
              <input type="text" class="form-control" name="username" required>
            </div>
            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" class="form-control" name="email" required>
            </div>
            <div class="form-group">
              <label for="password">Password</label>
              <input type="password" class="form-control" name="password" required>
            </div>
            <div class="form-group">
              <label for="confirm_password">Confirm Password</label>
              <input type="password" class="form-control" name="confirm_password" required>
            </div>
            
            <!-- 🔽 Here is the new dropdown -->
            <div class="form-group">
              <label for="role">Select Role</label>
              <select name="role" class="form-control" required>
                <option value="">-- Choose a role --</option>
                <option value="1">Admin</option>
                <option value="0">Writer</option>
              </select>
            </div>
            <!-- 🔼 End of new dropdown -->

            <input type="submit" class="btn btn-primary float-right mt-4" name="insertNewUserBtn" value="Register">
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
</body>
</html>
