
<?php
include "components/session.php";
include "components/connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['product_id'])) {
    $user_id = $_SESSION['user_id'];
    $product_id = $_POST['product_id'];
    $remove = $connection->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");

    $remove->bind_param("ii", $user_id, $product_id);
    $remove->execute();
    $remove->close();
}

header("Location: wishlist.php");
exit();

?>