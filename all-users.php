<?php

session_start();

include "config.php";

$id = $_SESSION['id'];

if (! $id) {
  header('location:login.php');
  return;
}

$queryOne   = "select * from users where id=$id";
$result     = mysqli_query($connection, $queryOne);
$loggedUser = mysqli_fetch_assoc($result);

$email = $loggedUser['email'];

$query  = "select * from users";
$result = mysqli_query($connection, $query);

?>

<!DOCTYPE html>
<html>

<head>
  <link rel="stylesheet" href="assets/style.css" />
</head>

<body>

  <!-- <nav class="navbar">
    <div class="user-info">
      <div class="avatar">A</div>
      <span class="user-email"><?php echo $email ?></span>
    </div>
    <a href="login.php" class="logout-btn">
      Logout
    </a>
  </nav> -->


  <!-- // $status = $_GET['status'] ?? '' ;

  // if ($status) {
  //   echo $status;
  // } -->
  <?php
$status = $_GET['status'] ?? '';
?>

<?php if ($status): ?>
  <div class="alert alert-success-one text-center mt-3">
    ✅ <?= htmlspecialchars($status) ?>
  </div>
<?php endif; ?>


  <div class="table-card">
    <nav class="navbar">
      <div class="user-info">
        <div class="avatar">A</div>
        <span class="user-email"><?php echo $email ?></span>
      </div>
      <a href="login.php" class="logout-btn">
        Logout
      </a>
    </nav>
    <table>
      <tr>
        <th>ID</th>
        <th>email</th>
        <!-- <th>quantity_sold</th> -->
        <th>Edit</th>
        <th>Delete</th>
      </tr>

      <?php while ($data = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?php echo $data['id'] ?></td>
          <td><?php echo $data['email'] ?></td>

          <td><a href="edit_user.php?editId=<?php echo $data['id'] ?>" class="btn-edit">Edit</a></td>

          <td><a href="delete.php?deleteId=<?php echo $data['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Delete</a></td>

        </tr>
      <?php } ?>


    </table>
    </div>

</body>

</html>