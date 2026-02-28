<?php
include "config.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
}

$user_id = $_SESSION['user_id'];
$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];

$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i",$product_id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if($product && $quantity <= $product['stock']){

    $total = $product['price'] * $quantity;

    // Insert into orders
    $stmt = $conn->prepare("INSERT INTO orders(user_id,total_amount) VALUES(?,?)");
    $stmt->bind_param("id",$user_id,$total);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // Insert into order_items
    $stmt = $conn->prepare("INSERT INTO order_items(order_id,product_id,quantity,price) VALUES(?,?,?,?)");
    $stmt->bind_param("iiid",$order_id,$product_id,$quantity,$product['price']);
    $stmt->execute();

    // Update stock
    $newStock = $product['stock'] - $quantity;
    $stmt = $conn->prepare("UPDATE products SET stock=? WHERE id=?");
    $stmt->bind_param("ii",$newStock,$product_id);
    $stmt->execute();

    header("Location: view_orders.php");
}
else{
    echo "Invalid Order";
}
?>