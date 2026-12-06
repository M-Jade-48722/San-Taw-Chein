
<?php include "components/session.php"; ?>

<?php
include "components/connection.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: shop.php');
    exit();
}

$product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$quantity = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

if (!$product_id || $product_id < 1 || !$quantity || $quantity < 1) {
    header('Location: shop.php');
    exit();
}

$receipt_data = $connection->prepare("SELECT id, name, price, image, stock FROM products WHERE id = ?");
if (!$receipt_data) {
    exit('တစ်ခုခုမှားနေပါသည် နောက်တစ်ကြိမ်ပြန်ကြိုးစားပါ');
}

$receipt_data->bind_param("i", $product_id);
$receipt_data->execute();
$result = $receipt_data->get_result();
$product = $result->fetch_assoc();
$receipt_data->close();

if (!$product) {
    header('Location: shop.php');
    exit();
}

if ($quantity > (int)$product['stock']) {
    $error_msg = 'အရောင်းအရေအတွက်မလုံလောက်ပါ ကျေးဇူးပြု၍ Admin ကိုဆက်သွယ်ပါ';
} else {
    $error_msg = '';
}

$total = (float)$product['price'] * $quantity;

if (!isset($_POST['confirm_order'])) {
    $_SESSION['order_saved'] = false;
}

if (isset($_POST['confirm_order']) && $_POST['confirm_order'] == '1' && $error_msg === '' && empty($_SESSION['order_saved'])){

    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }

    $user_data = $connection->prepare("SELECT username, email FROM users WHERE id = ?");

    $user_data->bind_param("i", $_SESSION['user_id']);
    $user_data->execute();
    $user = $user_data->get_result()->fetch_assoc();
    $user_data->close();

    if (!$user) {
        exit('တစ်ခုခုမှားနေပါသည် နောက်တစ်ကြိမ်ပြန်ကြိုးစားပါ');
    }

    $transaction_started = false;

    try {
        $connection->begin_transaction();
        $transaction_started = true;

        $stock_data = $connection->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");

        if (!$stock_data) {
            throw new Exception('တစ်ခုခုမှားနေပါသည် နော်ကတစ်ကြိမ်ပြန်ကြိုးစားပါ');
        }

        $stock_data->bind_param("iii",$quantity,$product_id,$quantity);

        if (!$stock_data->execute() || $stock_data->affected_rows !== 1) {
            $stock_data->close();
            throw new Exception('INSUFFICIENT_STOCK');
        }

        $stock_data->close();

        $order_data = $connection->prepare("INSERT INTO orders (username, email, product_name, quantity, total_price) VALUES (?, ?, ?, ?, ?)");

        if (!$order_data) {
            throw new Exception('တစ်ခုခုမှားနေပါသည် နောက်တစ်ကြိမ်ပြန်ကြိုးစားပါ');
        }

        $order_data->bind_param("sssid",$user['username'],$user['email'],$product['name'],$quantity,$total);

        if (!$order_data->execute()) {
            $order_data->close();
            throw new Exception('Unable to save order.');
        }

        $order_data->close();

        if (!$connection->commit()) {
            throw new Exception('တစ်ခုခုမှားနေပါသည် နောက်တစ်ကြိမ်ပြန်ကြိုးစားပါ');
        }

        $transaction_started = false;

        $_SESSION['order_saved'] = true;

        header("Location: shop.php?purchase=success");
        exit();
    } catch (Throwable $e) {
        if ($transaction_started) {
            $connection->rollback();
        }
        if ($e->getMessage() === 'INSUFFICIENT_STOCK') {
            $error_msg = 'အရောင်းအရေအတွက် မလုံလောက်ပါ ကျေးဇူးပြု၍ Admin ကိုဆက်သွယ်ပါ';
        } else {
            $error_msg = 'တစ်ခုခုမှားနေပါသည် နောက်တစ်ကြိမ်ပြန်ကြိုးစားပါ';
        }
    }
}

$receipt_number = 'RC-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
$receipt_date = date('Y-m-d H:i:s');

function e($value){
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt | San Taw Chein</title>
    <?php include "components/css.php"; ?>
    <link rel="icon" href="images/441199cb-5c94-4402-8fe1-440c75aae25e.webp">
</head>

<body class="min-h-screen bg-[#f7f6f2] text-[#153629] antialiased">
    <?php include "components/header.php"; ?>
    <?php include "components/navbar.php"; ?>

    <main class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:py-16">
        <?php if ($error_msg !== ''): ?>
            <section class="rounded-2xl border border-red-200 bg-white p-6 text-center shadow-sm sm:p-10">
                <h1 class="text-2xl font-semibold text-red-700">Unable to complete purchase</h1>
                <p class="mt-3 text-sm text-red-600"><?php echo e($error_msg); ?></p>
                <a href="product_detail.php?id=<?php echo (int)$product['id']; ?>" class="mt-6 inline-flex min-h-12 items-center justify-center rounded-lg bg-[#153629] px-7 py-3 text-sm font-semibold uppercase tracking-wider text-white transition hover:bg-[#b18a4b] hover:text-[#153629]">Return to product</a>
            </section>
        <?php else: ?>

            <section class="overflow-hidden rounded-2xl border border-[#153629]/10 bg-white shadow-sm">
                <div class="bg-[#153629] px-6 py-8 text-center text-white sm:px-10">
                    <p class="text-xs font-semibold uppercase tracking-[.25em] text-[#b18a4b]">စံတော်ချိန်</p>
                    <h1 class="mt-2 text-3xl font-semibold sm:text-4xl">Purchase Receipt</h1>
                    <p class="mt-2 text-sm text-white/70">ဝယ်ယူအားပေးမှုကိုအထူးကျေးဇူးတင်ပါသည်</p>
                </div>

                <div class="p-6 sm:p-10">
                    <div class="flex flex-wrap justify-between gap-4 border-b border-[#153629]/10 pb-5 text-sm">
                        <div>
                            <p class="text-[#153629]/50">Receipt No.</p>
                            <p class="mt-1 font-semibold"><?php echo e($receipt_number); ?></p>
                        </div>
                        <div class="text-right">
                            <p class="text-[#153629]/50">Date</p>
                            <p class="mt-1 font-semibold"><?php echo e($receipt_date); ?></p>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-col gap-5 sm:flex-row sm:items-center">
                        <div class="flex h-36 w-full items-center justify-center rounded-xl bg-[#eeeee8] p-4 sm:w-36 sm:flex-shrink-0">
                            <img src="<?php echo e($product['image'] !== '' ? 'media/' . $product['image'] : 'images/placeholder.svg'); ?>" alt="<?php echo e($product['name']); ?>" class="h-full w-full object-contain">
                        </div>
                        <div class="flex-1">
                            <h2 class="text-xl font-semibold"><?php echo e($product['name']); ?></h2>
                            <p class="mt-2 text-sm text-[#153629]/60">Quantity: <?php echo (int)$quantity; ?></p>
                            <p class="mt-1 text-sm text-[#153629]/60">Unit price: $<?php echo number_format((float)$product['price'], 2); ?></p>
                        </div>
                    </div>

                    <div class="mt-8 border-t border-[#153629]/10 pt-5">
                        <div class="flex items-center justify-between text-sm text-[#153629]/70">
                            <span>Subtotal (<?php echo (int)$quantity; ?> item<?php echo $quantity === 1 ? '' : 's'; ?>)</span>
                            <span>$<?php echo number_format($total, 2); ?></span>
                        </div>
                        <div class="mt-4 flex items-center justify-between border-t border-[#153629]/10 pt-4 text-lg font-semibold">
                            <span>Total</span>
                            <span class="text-[#b18a4b]">$<?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>

                    <p class="mt-8 text-center text-sm text-[#153629]/50">This receipt is for reference only</p>

                    <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                        <form action="receipt.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">
                            <input type="hidden" name="quantity" value="<?php echo (int)$quantity; ?>">
                            <input type="hidden" name="confirm_order" value="1">

                            <button type="submit" class="inline-flex min-h-12 items-center justify-center rounded-lg border border-[#b18a4b] px-7 py-3 text-sm font-semibold uppercase tracking-wider transition hover:bg-[#b18a4b]">Buy Now</button>
                        </form>
                        <a href="shop.php" class="inline-flex min-h-12 items-center justify-center rounded-lg bg-[#153629] px-7 py-3 text-sm font-semibold uppercase tracking-wider text-white transition hover:bg-[#b18a4b] hover:text-[#153629]">Back to Shop</a>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <?php include "components/footer.php"; ?>
    <?php include "components/js.php"; ?>

</body>

</html>