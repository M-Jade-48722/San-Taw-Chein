<?php

include "../components/session.php";
include "../components/connection.php";

$error_msg = "";

if (isset($_POST['create'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $description = $_POST['description'];
    $image = $_FILES['image']['name'];
    if(!empty($image)){
        $image = time() . '_' . $image;
        move_uploaded_file($_FILES['image']['tmp_name'], '../media/' . $image);
        $image = $image;

    }
    
    $blog = "INSERT INTO blogs (title, author, image , Description ) VALUES ('$title', '$author', '$image' , '$description')";
    $connection->query($blog);
    header("location: blog.php");

    
}

?>




<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Blog Post | San Taw Chein</title>
    <link rel="icon" href="../images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
    <script src="https://cdn.tailwindcss.com"></script>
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
                        <h3>create post</h3>
                        <a href="blog.php" class="admin__btn sm ghost">back to list</a>
                    </div>
                    <div class="panel__body">
                        <div class="auth__card form__card">
                            <div class="auth__intro">
                                <span class="auth__icon"><i class="ri-article-line"></i></span>
                                <h3>Create post</h3>
                                <p>Write a new blog article</p>
                            </div>


                            <?php if (!empty($error_msg)): ?>
                                <div class="flex items-start gap-4 p-5 mb-6 bg-white border-l-8 border-red-600 rounded-r-2xl ">
                                    <div class="flex items-center justify-center w-12 h-12 bg-red-600 rounded-full shrink-0">
                                        <i class="ri-error-warning-fill text-4xl text-white"></i>
                                    </div>
                                    <div class="flex-1 pt-1">
                                        <p class="mt-1 text-xl font-xl text-red-600"><?php echo $error_msg; ?></p>
                                    </div>
                                </div>
                            <?php endif; ?>


                            <form method="POST" enctype="multipart/form-data" class="auth__form">
                                <div class="auth__field">
                                    <label for="title">Title</label>
                                    <div class="auth__input">
                                        <i class="ri-heading"></i>
                                        <input type="text" id="title" name="title" class="box" placeholder="Enter post title" required>
                                    </div>
                                </div>
                                <div class="auth__field">
                                    <label for="author">Author</label>
                                    <div class="auth__input">
                                        <i class="ri-user-line"></i>
                                        <input type="text" id="author" name="author" class="box" placeholder="Enter author name" required value="admin">
                                    </div>
                                </div>
                                <div class="auth__field">
                                    <label for="image">Image</label>
                                    <div class="auth__input">
                                        <i class="ri-image-line"></i>
                                        <input type="file" id="image" name="image" class="box" accept="image/*" required>
                                    </div>
                                </div>
                                <div class="auth__field">
                                    <label for="description">Description</label>
                                    <div class="auth__input">
                                        <i class="ri-file-text-line"></i>
                                        <textarea id="description" name="description" class="box" placeholder="Enter post description"></textarea>
                                    </div>
                                </div>
                                <button type="submit" name="create" class="admin__btn"><i class="ri-add-line"></i> Create post</button>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
            <?php include "components/footer.php"; ?>
        </div>
    </div>
    <?php include "components/js.php"; ?>
</body>

</html>