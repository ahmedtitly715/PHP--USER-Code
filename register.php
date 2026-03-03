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
        <h2>Create Account</h2>
        <p class="subtitle">Create a new account</p>

        <form action="tasks.php" method="post">

          <label for="email"><b>Email Address</b></label>
          <input type="email" placeholder="Enter Email" name="email" id="email" required>
          <br>

          <label for="psw"><b>Password</b></label>
          <input type="password" placeholder="Enter Password" name="psw" id="psw" required>
          <input type="hidden" value="register" name="action">

          <button type="submit" name="register" class="registerbtn">
            ✦ Register
          </button>

        </form>

        <div class="divider">OR</div>

        <p class="login-text">
          Already have an account?
          <a href="login.php">Login →</a>
          <br>
          <a href="admin-register.php">Admin Register →</a>
        </p>
      </div>
    </div>

  </div>

</body>

</html>