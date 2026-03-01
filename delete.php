 
 <?php
include "config.php";


$deleteId = $_GET['deleteId'] ?? '';

if ($deleteId) {
    
    $query = "DELETE FROM users WHERE id = $deleteId ";
    mysqli_query($connection, $query);
  $status = " Successfully Deleted";
    header("location:all-users.php?status={$status}");
    
    // header("Location: all-users.php");
    
}

?>
