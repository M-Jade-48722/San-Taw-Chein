<?php

include "../components/connection.php";

$raw_data = $connection->query("SELECT * FROM contact ORDER BY id ASC");
$contact = $raw_data->fetch_assoc();


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Contact | San Taw Chein</title>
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
                        <h3>contact message</h3>
                        <div class="table__actions">
                            <a href="contacts.php" class="admin__btn sm ghost">back</a>
                            <a href="contact_delete.php?id=<?php echo $contact['id']; ?>" class="admin__btn sm danger"><i class="ri-delete-bin-line"></i> delete</a>
                        </div>
                    </div>
                    <div class="panel__body">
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
                                    <td style="text-transform:none;"><?php echo $contact['id']; ?></td>
                                </tr>
                                <tr>
                                    <td>Name</td>
                                    <td style="text-transform:none;"><?php echo $contact['name']; ?></td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td style="text-transform:none;"><?php echo $contact['email']; ?></td>
                                </tr>
                                <tr>
                                    <td>Number</td>
                                    <td style="text-transform:none;"><?php echo $contact['number']; ?></td>
                                </tr>
                                <tr>
                                    <td>Date</td>
                                    <td style="text-transform:none;"><?php echo $contact['created_at']; ?>/td>
                                </tr>
                            </tbody>
                        </table>
                        <p style="font-size:1.5rem;color:var(--text-muted);line-height:1.7;">
                            <?php echo $contact['message']; ?>
                        </p>
                    </div>
                </div>
            </main>
            <?php include "components/footer.php"; ?>
        </div>
    </div>
    <?php include "components/js.php"; ?>
</body>

</html>