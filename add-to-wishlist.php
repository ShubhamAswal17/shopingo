

<?php
include 'connection.php';
// Check product_id
if (!isset($_POST['product_id'])) { 
    echo json_encode(['success' => false, 'message' => 'Product ID missing']);
    exit;
}

if (!isset($_COOKIE['user_token'])) {
    echo json_encode(['success' => false, 'message' => 'User token missing']);
    exit;
}

$user_token = $_COOKIE['user_token'];
$product_id = intval($_POST['product_id']);

$check = "SELECT id FROM wishlist WHERE user_token=? AND product_id=?";
$stmt = $connection->prepare($check);
$stmt->bind_param("si", $user_token, $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // REMOVE
    $delete = "DELETE FROM wishlist WHERE user_token=? AND product_id=?";
    $stmt = $connection->prepare($delete);
    $stmt->bind_param("si", $user_token, $product_id);
    $stmt->execute();

    echo json_encode(['action' => 'removed']);
} else {
    // ADD
    $insert = "INSERT INTO wishlist (user_token, product_id) VALUES (?, ?)";
    $stmt = $connection->prepare($insert);
    $stmt->bind_param("si", $user_token, $product_id);
    $stmt->execute();

    echo json_encode(['action' => 'added']);
}

?>