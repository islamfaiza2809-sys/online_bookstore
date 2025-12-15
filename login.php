<?php
session_start();
include("../config/db.php");
include("../includes/header.php");
include("../includes/navbar.php");

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        header("Location: ../public/index.php");
    } else {
        $error = "Invalid credentials";
    }
}
?>

<div class="container mt-5 col-md-4">
  <h3 class="text-center mb-4">Login</h3>

  <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

  <form method="POST" class="card p-4 shadow">
    <input class="form-control mb-3" type="email" name="email" placeholder="Email" required>
    <input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
    <button class="btn btn-primary w-100" name="login">Login</button>
  </form>
</div>

<?php include("../includes/footer.php"); ?>
