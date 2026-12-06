<?php

include "../components/session.php";
include "../components/connection.php";

if (!isset($_GET['id'])) {
    header('location: team.php');
}

$id = $_GET['id'];
$raw_data = "SELECT * FROM team WHERE id = $id";
$result = $connection->query($raw_data);
$team = $result->fetch_assoc();

if (isset($_POST['delete'])) {
    $image = $team['profile'];
    if ($image != '' && file_exists('../media/' . $image)) {
        unlink('../media/' . $image);
    }
    $delete = "DELETE FROM team WHERE id=$id";
    if($connection->query($delete)){
    header("location: team.php");
    }
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Team Member | San Taw Chein</title>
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
                        <h3>delete member</h3>
                        <a href="team.php" class="admin__btn sm ghost">cancel</a>
                    </div>
                    <div class="panel__body">
                        <p style="font-size:1.5rem;color:var(--text-muted);margin-bottom:1.6rem;">Are you sure you want to delete this member?</p>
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
                                    <td style="text-transform:none;"><?php echo $team['id']; ?></td>
                                </tr>
                                <tr>
                                    <td>Name</td>
                                    <td style="text-transform:none;"><?php echo $team['name']; ?></td>
                                </tr>
                                <tr>
                                    <td>Profile</td>
                                    <td><img src="<?php echo $team['profile'] != '' ? '../media/' . $team['profile'] : 'images/placeholder.svg'; ?>" alt="john deo" style="width:6rem;height:6rem;object-fit:cover;border-radius:.6rem;"></td>
                                </tr>
                                <tr>
                                    <td>Position</td>
                                    <td style="text-transform:none;"><?php echo $team['position']; ?></td>
                                </tr>
                            </tbody>
                        </table>
                        <form method="POST" class="table__actions">
                            <button type="submit" name="delete" class="admin__btn danger"><i class="ri-delete-bin-line"></i> confirm delete</button>
                            <a href="team.php" class="admin__btn ghost">cancel</a>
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