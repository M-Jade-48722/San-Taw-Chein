<?php 

include "../components/connection.php";

$raw_data=$connection->query("SELECT * FROM blogs ORDER BY id ASC");


?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog | San Taw Chein</title>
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
                        <h3>blog list</h3>
                        <div class="table__actions">
                            <a href="blog_create.php" class="admin__btn sm"><i class="ri-add-line"></i> add post</a>
                        </div>
                    </div>
                    <div class="panel__body flush">
                        <table class="admin__table">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>image</th>
                                    <th>title</th>
                                    <th>author</th>
                                    <th>actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php while($blog =$raw_data->fetch_assoc()){ ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><img src="<?php echo $blog['image'] != '' ? '../media/' . $blog['image'] : 'images/placeholder.svg'; ?>" alt="blog title" style="width:4rem;height:4rem;object-fit:cover;border-radius:.6rem;"></td>
                                    <td><?php echo $blog['title']; ?></td>
                                    <td><?php echo $blog['author']; ?></td>
                                    <td>
                                        <div class="table__actions">
                                            <a class="admin__btn sm ghost" href="blog_update.php?id=<?php echo $blog['id']; ?>"><i class="ri-pencil-line"></i> edit</a>
                                            <a class="admin__btn sm danger" href="blog_delete.php?id=<?php echo $blog['id']; ?>"><i class="ri-delete-bin-line"></i> delete</a>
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