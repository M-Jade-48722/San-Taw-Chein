<?php
include "components/session.php";
include "components/connection.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$error_msg = "";
$edit = $connection->prepare("SELECT username, email, profile_image FROM users WHERE id = ?");
$edit->bind_param("i", $user_id);
$edit->execute();
$result = $edit->get_result();
$profile_data = $result->fetch_assoc();
$edit->close();

if (!$profile_data) {
    die("USER DATA NOT FOUND");
}

if (isset($_POST['save_profile'])) {
    $username = trim($_POST['username'] ?? '');
    $profile_image = $profile_data['profile_image'];
    $new_image_path = null;

    if ($username === '') {
        $error_msg = "Username ဖြည့်ပေးပါ";
    } else {
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($_FILES['profile_image']['error'] !== UPLOAD_ERR_OK) {
                $error_msg = "ပုံ Upload လုပ်ရာတွင် Error ဖြစ်နေပါသည်";
            } elseif ($_FILES['profile_image']['size'] > 2 * 1024 * 1024) {
                $error_msg = "ပုံအရွယ်အစား 2MB ထက် မကျော်ရပါ";
            } else {
                $extension = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
                $file_name = 'profile_' . $user_id . '_' . time() . '.' . $extension;
                $upload_path = __DIR__ . '/media/' . $file_name;
                if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $upload_path)) {
                    $profile_image = 'media/' . $file_name;
                    $new_image_path = $upload_path;
                } else {
                    $error_msg = "ပုံသိမ်းဆည်းမှု မအောင်မြင်ပါ";
                }
            }
        }

        if ($error_msg === "") {
            $edit = $connection->prepare("UPDATE users SET username = ?, profile_image = ? WHERE id = ?");
            $edit->bind_param("ssi", $username, $profile_image, $user_id);

            if ($edit->execute()) {
                if ($new_image_path && !empty($profile_data['profile_image']) && strpos($profile_data['profile_image'], 'media/') === 0) {
                    $old_image = __DIR__ . '/' . $profile_data['profile_image'];
                    if (is_file($old_image)) {
                        unlink($old_image);
                    }
                }
                $edit->close();
                header("Location: index.php");
                exit();
            } else {
                $error_msg = "Profile ပြင်ဆင်မှု မအောင်မြင်ပါ";
                if ($new_image_path && file_exists($new_image_path)) {
                    unlink($new_image_path);
                }
                $edit->close();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | San Taw Chein</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" href="images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
    <?php include "components/css.php"; ?>
</head>

<body class="bg-[#061C16] min-h-screen">
    <?php include "components/header.php"; ?>

    <main class="max-w-3xl mx-auto px-5 py-28">
        <div class="bg-[#0A3622] border border-[#C5A059]/30 rounded-2xl p-8">
            <h1 class="text-2xl font-bold text-white mb-8">Edit Profile</h1>

            <form method="POST" enctype="multipart/form-data">

                <?php if ($error_msg !== "") { ?>
                    <p class="text-red-400 mb-5">
                        <?php echo htmlspecialchars($error_msg, ENT_QUOTES, 'UTF-8'); ?>
                    </p>
                <?php } ?>



                <div class="flex flex-col items-center mb-8">
                    <input type="file" name="profile_image" id="profile-input" accept="image/jpeg,image/png,image/webp" class="hidden">

                    <button type="button" onclick="document.getElementById('profile-input').click()" class="w-28 h-28 rounded-full overflow-hidden border-4 border-[#C5A059] relative cursor-pointer group">
                        <img id="profile-preview" src="<?php echo !empty($profile_data['profile_image']) ? htmlspecialchars($profile_data['profile_image'], ENT_QUOTES, 'UTF-8') : ''; ?>" class="<?php echo !empty($profile_data['profile_image']) ? '' : 'hidden'; ?> w-full h-full object-cover" alt="Profile">
                        <div id="default-avatar" class="<?php echo empty($profile_data['profile_image']) ? 'flex' : 'hidden'; ?> w-full h-full bg-[#C5A059] items-center justify-center text-[#062316]">
                            <i class="ri-user-line text-5xl"></i>
                        </div>

                        <div class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition pointer-events-none">
                            <i class="ri-camera-line text-white text-3xl"></i>
                        </div>
                    </button>

                    <p class="text-[#C5A059] mt-4 text-sm">Add / Change Profile Photo</p>
                </div>

                <div class="mb-5">
                    <label class="block text-gray-300 mb-2">Username</label>
                    <input type="text" name="username" value="<?php echo htmlspecialchars($profile_data['username'], ENT_QUOTES, 'UTF-8'); ?>" required class="w-full bg-[#061C16] text-white border border-white/20 rounded-lg p-4 outline-none focus:border-[#C5A059]">
                </div>

                <div class="mb-8">
                    <label class="block text-gray-300 mb-2">Email Address</label>
                    <input type="email" value="<?php echo htmlspecialchars($profile_data['email'], ENT_QUOTES, 'UTF-8'); ?>" readonly class="w-full bg-[#061C16] text-gray-400 border border-white/20 rounded-lg p-4 outline-none">
                </div>

                <div class="flex gap-3">
                    <button type="submit" name="save_profile" class="bg-[#C5A059] text-[#062316] font-semibold px-6 py-3 rounded-lg hover:bg-white transition"> Save Changes </button>
                    <a href="index.php" class="border border-white/20 text-white px-6 py-3 rounded-lg hover:bg-white/10 transition"> Cancel </a>
                </div>
            </form>
        </div>
    </main>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>

    <script>
        const profileInput = document.getElementById('profile-input');
        const profilePreview = document.getElementById('profile-preview');
        const defaultAvatar = document.getElementById('default-avatar');
        let currentImageURL = null;
        profileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (!file) {
                return;
            }
            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];
            if (!allowedTypes.includes(file.type)) {
                alert('JPG, PNG, WEBP ပုံများသာ ရွေးချယ်နိုင်ပါသည်');
                this.value = '';
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                alert('ပုံအရွယ်အစား 2MB ထက် မကျော်ရပါ');
                this.value = '';
                return;
            }

            if (currentImageURL) {
                URL.revokeObjectURL(currentImageURL);
            }
            currentImageURL = URL.createObjectURL(file);
            profilePreview.src = currentImageURL;
            profilePreview.classList.remove('hidden');
            defaultAvatar.classList.add('hidden');
        });
    </script>

</body>

</html>