<?php
include("../config/db.php");
include("../includes/header.php");
include("../includes/navbar.php");

if (isset($_POST['register'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn,
      "INSERT INTO users(name,email,password)
       VALUES('$name','$email','$password')");

    header("Location: login.php");
}
?>

<div class="container mt-5 col-md-4">
  <h3 class="text-center mb-4">Create Account</h3>

  <form method="POST" class="card p-4 shadow">
    <input class="form-control mb-3" name="name" placeholder="Full Name" required>
    <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
    <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
    <button class="btn btn-primary w-100" name="register">Register</button>
  </form>
</div>

<?php include("../includes/footer.php"); ?>
