<?php
session_start();
include("../config/db.php");

$user = $_SESSION['user_id'];

$cart = mysqli_query($conn,
 "SELECT cart.*, books.price
  FROM cart
  JOIN books ON cart.book_id = books.id
  WHERE cart.user_id='$user'");

$total = 0;
while($c = mysqli_fetch_assoc($cart)) {
  $total += $c['price'] * $c['quantity'];
}

mysqli_query($conn,
 "INSERT INTO orders(user_id,total_price,status)
  VALUES('$user','$total','Pending')");

$order_id = mysqli_insert_id($conn);

$cart = mysqli_query($conn,
 "SELECT * FROM cart WHERE user_id='$user'");

while($c = mysqli_fetch_assoc($cart)) {
  mysqli_query($conn,
   "INSERT INTO order_items(order_id,book_id,quantity,price)
    VALUES('$order_id','$c[book_id]','$c[quantity]','$c[price]')");
}

mysqli_query($conn, "DELETE FROM cart WHERE user_id='$user'");

header("Location: orders.php");
