<?php

include "../components/session.php";
include "../components/connection.php";

if (isset($_GET['id'])) {
    $update_id = $_GET['id'];

    $result = $connection->query("SELECT * FROM users WHERE id='$update_id' ");
    $delete = $result->fetch_assoc();
} else {
    header('location: users.php');
    exit();
}

if (isset($_POST['delete'])) {
    $delete = "DELETE FROM users WHERE id='$update_id' ";
    if ($connection->query($delete)) {
        header('location: users.php');
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete User | San Taw Chein</title>
    <link rel="icon" href="../images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
    <?php include "components/css.php"; ?>
</head>

<body class="admin__body">
    <div class="admin__shell">
        <?php include "components/sidebar.php"; ?>
        <div class="admin__main">
            <?php include "components/topbar.php"; ?>
            <main class="admin__content">
                <div class="panel">
                    <div class="panel__head">
                        <h3>delete user</h3>
                        <a href="users.php" class="admin__btn sm ghost">cancel</a>
                    </div>
                    <div class="panel__body">
                        <p style="font-size:1.5rem;color:var(--text-muted);margin-bottom:1.6rem;">Are you sure you want to delete this user?</p>
                        <table class="admin__table" style="margin-bottom:2rem;">
                            <thead>
                                <tr>
                                    <th>field</th>
                                    <th>value</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>ID</td>
                                    <td style="text-transform:none;"><?php echo $delete['id']; ?></td>
                                </tr>
                                <tr>
                                    <td>Username</td>
                                    <td style="text-transform:none;"><?php echo $delete['username']; ?></td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td style="text-transform:none;"><?php echo $delete['email']; ?></td>
                                </tr>
                            </tbody>
                        </table>
                        <form method="POST" class="table__actions">
                            <button type="submit" name="delete" class="admin__btn danger"><i class="ri-delete-bin-line"></i> confirm delete</button>
                            <a href="users.php" class="admin__btn ghost">cancel</a>
                        </form>
                    </div>
                </div>
            </main>
            <?php include "components/footer.php"; ?>
        </div>
    </div>
    <?php include "components/js.php"; ?>
</body>

</html>