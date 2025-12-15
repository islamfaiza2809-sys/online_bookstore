<?php
session_start();
include("../config/db.php");
include("../includes/header.php");
include("../includes/navbar.php");

$user = $_SESSION['user_id'];

$orders = mysqli_query($conn,
 "SELECT * FROM orders WHERE user_id='$user'");
?>

<div class="container mt-5">
  <h3>My Orders</h3>

  <table class="table table-striped mt-3">
    <tr>
      <th>Order ID</th>
      <th>Total</th>
      <th>Status</th>
      <th>Date</th>
    </tr>

    <?php while($o = mysqli_fetch_assoc($orders)) { ?>
    <tr>
      <td>#<?= $o['id'] ?></td>
      <td>$<?= $o['total_price'] ?></td>
      <td><?= $o['status'] ?></td>
      <td><?= $o['created_at'] ?></td>
    </tr>
    <?php } ?>
  </table>
</div>

<?php include("../includes/footer.php"); ?>
