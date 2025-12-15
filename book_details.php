<?php
session_start();
include("../config/db.php");
include("../includes/header.php");
include("../includes/navbar.php");

$id = $_GET['id'];
$book = mysqli_fetch_assoc(
  mysqli_query($conn, "SELECT * FROM books WHERE id='$id'")
);
?>

<div class="container mt-5">
  <div class="row">
    <div class="col-md-5">
      <img src="../assets/images/<?= $book['image'] ?>"
           class="img-fluid rounded shadow">
    </div>

    <div class="col-md-7">
      <h2 class="fw-bold"><?= $book['title'] ?></h2>
      <p class="text-muted"><?= $book['author'] ?></p>

      <h4 class="text-primary">$<?= $book['price'] ?></h4>

      <p class="mt-3"><?= $book['description'] ?></p>

      <p><strong>Stock:</strong> <?= $book['stock'] ?></p>

      <?php if(isset($_SESSION['user_id'])) { ?>
        <a href="../cart/add.php?id=<?= $book['id'] ?>"
           class="btn btn-primary btn-lg mt-3">
           Add to Cart
        </a>
      <?php } else { ?>
        <a href="../auth/login.php" class="btn btn-warning mt-3">
          Login to Buy
        </a>
      <?php } ?>
    </div>
  </div>
</div>

<?php include("../includes/footer.php"); ?>
