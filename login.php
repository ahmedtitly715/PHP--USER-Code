<!DOCTYPE html>
<html>

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="./assets/style.css" />
</head>

<body>

  <div class="wrapper">
    <nav class="navbar">
      <div class="logo">PHP</div>
      <div class="nav-links">
        <a href="login.php">Login</a>
        <a href="register.php" class="active">Register</a>
      </div>
    </nav>


    <div class="container">
      <div class="card">
        <h2>Welcome</h2>
        <p class="subtitle">Access your account</p>

    <!-- // $status = $_GET['status'] ?? '';

    // if ($status) {
    //   echo $status;
    // } -->


    <?php
$status = $_GET['status'] ?? '';
?>

<?php if ($status): ?>
  <div class="alert alert-success text-center mt-3">
    <?= htmlspecialchars($status) ?>
  </div>
<?php endif; ?>

        <form action="tasks.php" method="post">

          <label for="email"><b>Email Address</b></label>
          <input type="email" placeholder="Enter Email" name="email" id="email" required>
          <br>

          <label for="psw"><b>Password</b></label>
          <input type="password" placeholder="Enter Password" name="psw" id="psw" required>

          <input type="hidden" value="login" name="action">

          <button type="submit" class="registerbtn">
            Login →
          </button>

        </form>

        <div class="divider">OR</div>

        <p class="login-text">
          Don't have an account?
          <a href="register.php">✦ Register</a>
        </p>
      </div>
    </div>

  </div>

</body>

</html>