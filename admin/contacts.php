<?php

include "../components/connection.php";

$raw_data = $connection->query("SELECT * FROM contact ORDER BY id ASC");


?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacts | San Taw Chein</title>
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
                        <h3>contact messages</h3>
                    </div>
                    <div class="panel__body flush">
                        <table class="admin__table">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>name</th>
                                    <th>email</th>
                                    <th>number</th>
                                    <th>actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php while ($contact = $raw_data->fetch_assoc()) { ?>
                                    <tr>
                                        <td><?php echo $no++; ?></td>
                                        <td><?php echo $contact['name']; ?></td>
                                        <td style="text-transform:none;"><?php echo $contact['email']; ?></td>
                                        <td style="text-transform:none;"><?php echo $contact['number']; ?></td>
                                        <td>
                                            <div class="table__actions">
                                                <a class="admin__btn sm ghost" href="contact_view.php?id=<?php echo $contact['id']; ?>" ><i class="ri-eye-line"></i> view</a>
                                                <a class="admin__btn sm danger" href="contact_delete.php?id=<?php echo $contact['id']; ?>"><i class="ri-delete-bin-line"></i> delete</a>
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