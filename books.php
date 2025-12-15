<?php
include("../config/db.php");
include("../includes/header.php");
include("../includes/navbar.php");

$result = mysqli_query($conn, "SELECT * FROM books");
?>

<div class="container mt-5">
  <h2 class="mb-4 fw-bold">All Books</h2>

  <div class="row g-4">
    <?php while($book = mysqli_fetch_assoc($result)) { ?>
      <div class="col-md-3">
        <div class="card book-card">
          <img src="../assets/images/<?= $book['image'] ?>" class="card-img-top">
          <div class="card-body">
            <h5><?= $book['title'] ?></h5>
            <p class="text-muted"><?= $book['author'] ?></p>
            <p class="price">$<?= $book['price'] ?></p>
            <a href="book_details.php?id=<?= $book['id'] ?>" class="btn btn-primary w-100">
              View Details
            </a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

<?php include("../includes/footer.php"); ?>
