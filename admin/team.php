<?php 

include "../components/connection.php";

$raw_data=$connection->query("SELECT * FROM team ORDER BY id ASC");


?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team | San Taw Chein</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
                        <h3>team list</h3>
                        <div class="table__actions">
                            <a href="team_create.php" class="admin__btn sm"><i class="ri-add-line"></i> add member</a>
                        </div>
                    </div>
                    <div class="panel__body flush">
                        <table class="admin__table">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>profile</th>
                                    <th>name</th>
                                    <th>position</th>
                                    <th>actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php while($team =$raw_data->fetch_assoc()){ ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><img src="<?php echo $team['profile'] != '' ? '../media/' . $team['profile'] : 'images/placeholder.svg'; ?>" alt="img" class="w-12 h-12 object-cover rounded-lg"></td>
                                    <td><?php echo $team['name']; ?></td>
                                    <td><?php echo $team['position']; ?></td>
                                    <td>
                                        <div class="table__actions">
                                            <a class="admin__btn sm ghost" href="team_update.php?id=<?php echo $team['id']; ?>"><i class="ri-pencil-line"></i> edit</a>
                                            <a class="admin__btn sm danger" href="team_delete.php?id=<?php echo $team['id']; ?>"><i class="ri-delete-bin-line"></i> delete</a>
                                        </div>
                                    </td>
                                </tr>

                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
            <?php include "components/footer.php"; ?>
        </div>
    </div>
    <?php include "components/js.php"; ?>
</body>

</html>