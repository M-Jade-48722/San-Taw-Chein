<?php

include "../components/connection.php";

$raw_data = $connection->query("SELECT * FROM subscribe ORDER BY id ASC");



?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subscribers | San Taw Chein</title>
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
                        <h3>newsletter subscribers</h3>
                    </div>
                    <div class="panel__body flush">
                        <table class="admin__table">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>email</th>
                                    <th>subscribed at</th>
                                    <th>actions</th>
                                </tr>
                            </thead>

                            <?php $no = 1; ?>
                            <?php while ($subscriber = $raw_data->fetch_assoc()) { ?>
                                <tbody>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td style="text-transform:none;"><?php echo $subscriber['email']; ?></td>
                                        <td style="text-transform:none;"><?php echo $subscriber['created_at']; ?></td>
                                        <td>
                                            <div class="table__actions">
                                                <a class="admin__btn sm danger" href="subscriber_delete.php?id=<?php echo $subscriber['id']; ?>"><i class="ri-delete-bin-line"></i> delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            <?php } ?>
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