
<?php 

include "../components/connection.php";

$products_data =$connection->query("SELECT * FROM products ORDER BY id ASC");

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | San Taw Chein</title>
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
                        <h3>product list</h3>
                        <div class="table__actions">
                            <a href="product_create.php" class="admin__btn sm"><i class="ri-add-line"></i> add product</a>
                        </div>
                    </div>
                    <div class="panel__body flush">
                        <table class="admin__table">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th>image</th>
                                    <th>name</th>
                                    <th>price</th>
                                    <th>stock</th>
                                    <th>actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php while($item =$products_data->fetch_assoc()){ ?>
                                <tr>
                                    <td><?php echo $no++; ?></td>
                                    <td><img src="<?php echo $item['image'] != '' ? '../media/' . $item['image'] : 'images/placeholder.svg'; ?>" alt="food" style="width:4rem;height:4rem;object-fit:cover;border-radius:.6rem;"></td>
                                    <td><?php echo $item['name']; ?></td>
                                    <td>$<?php echo $item['price']; ?></td>
                                    <td><?php echo $item['stock']; ?></td>
                                    <td>
                                        <div class="table__actions">
                                            <a class="admin__btn sm ghost" href="product_update.php?id=<?php echo $item['id']; ?>"><i class="ri-pencil-line"></i> edit</a>
                                            <a class="admin__btn sm danger" href="product_delete.php?id=<?php echo $item['id']; ?>"><i class="ri-delete-bin-line"></i> delete</a>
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