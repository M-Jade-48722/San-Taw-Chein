-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 06, 2026 at 03:03 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `baratie`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `Description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `author`, `image`, `Description`, `created_at`) VALUES
(7, 'တန်ဆောင်တိုင်အလင်းနဲ့အတူ တောက်ပမယ့် စံတော်ချိန်ရဲ့ အထူး Promotion', 'admin', '1795830888_97c4f726-4a2a-4d3c-b522-893b5fc871ad.webp', 'တန်ဆောင်တိုင်ကာလမှာ ကိုယ့်အတွက်ဖြစ်စေ၊ ချစ်ရသူတွေကို လက်ဆောင်ပေးဖို့ဖြစ်စေ အဓိပ္ပာယ်ရှိတဲ့ နာရီကောင်းတစ်လုံး ရှိထားတာက အမှတ်တရ ဖြစ်စေပါတယ်။ စံတော်ချိန် က ဒီတန်ဆောင်တိုင်မှာ ကိုယ်ပိုင်စတိုင်နဲ့ ဂုဏ်သိက္ခာကို ထင်ပေါ်စေမယ့် အထူးအစီအစဉ်တွေ စီစဉ်ပေးထားပါတယ်။\r\n\r\nPromotion အစီအစဉ်များ:\r\nအထူးလျှော့ဈေး: ရွေးချယ်ထားသော နာရီမော်ဒယ်လ်များအတွက် 15% မှ 30% အထိ လျှော့ဈေး။   \r\nအခမဲ့ လက်ဆောင်များ: Classic နဲ့ Modern ဒီဇိုင်းစုံလင်မှုနဲ့အတူ ဝယ်ယူသူတိုင်းအတွက် FREE Gifts။   \r\nအာမခံနဲ့ ဝန်ဆောင်မှု: ယုံကြည်စိတ်ချရတဲ့ ဝန်ဆောင်မှုနဲ့ စိတ်အေးချမ်းသာစွာ ဝယ်ယူနိုင်မှု။\r\n\r\nအချိန်တိုင်းကို တန်ဖိုးရှိရှိ ဖြတ်သန်းနိုင်ဖို့ ဒီတန်ဆောင်တိုင်မှာ စံတော်ချိန် နဲ့အတူ အကောင်းဆုံး နာရီတစ်လုံးကို ရွေးချယ်လိုက်ပါ။ အသေးစိတ်ကို ဆိုင်မှာဖြစ်စေ၊ အွန်လိုင်းကနေဖြစ်စေ အမြန်ဆုံး စုံစမ်းလိုက်ပါ။', '2026-11-28 01:54:48'),
(8, 'စံတော်ချိန် နာရီတိုက်အတွက် ဝန်ထမ်းခေါ်ယူခြင်း', 'HR', '1795832153_1c7fb25e-bbe8-4e2f-8e0c-fb2233cfe460.png', 'အချိန်တိုင်းကို လေးစားတန်ဖိုးထားပြီး အကောင်းဆုံး ဝန်ဆောင်မှုနဲ့ အရည်အသွေးကို ဦးစားပေးတဲ့ စံတော်ချိန် နာရီဆိုင်မှာ အတူတကွ လက်တွဲလုပ်ကိုင်ဖို့ ကြိုးစားလိုစိတ်ရှိပြီး ဖော်ရွေပျူငှာတဲ့ ဝန်ထမ်းသစ်များကို ခေါ်ယူနေပါတယ်။ နာရီလောကကို စိတ်ဝင်စားသူ၊ Customer တွေကို စိတ်ရှည်သည်းခံပြီး အကောင်းဆုံး ဝန်ဆောင်မှုပေးလိုသူများအတွက် ကောင်းမွန်တဲ့ ပတ်ဝန်းကျင်တစ်ခု ဖြစ်စေမှာပါ။\r\n\r\nဘယ်လို ရာထူး/အခန်းကဏ္ဍတွေအတွက် ခေါ်ယူနေလဲ?\r\n\r\nအရောင်းနှင့် ဝန်ဆောင်မှု ဝန်ထမ်း (Sales & Customer Service): Customer များကို နွေးထွေးစွာ ကြိုဆိုပြီး သင့်တော်တဲ့ နာရီဒီဇိုင်းများကို စိတ်ရှည်စွာ ရှင်းပြရွေးချယ်ပေးနိုင်သူ။\r\n\r\nအထွေထွေ ဝန်ထမ်း (Store Assistant / Operations): ဆိုင်တွင်း ပြင်ဆင်မှု၊ ပစ္စည်းစစ်ဆေးမှုနဲ့ နေ့စဉ်လုပ်ငန်းဆောင်တာများကို စနစ်တကျ ကူညီဆောင်ရွက်နိုင်သူ။', '2026-11-28 02:04:42'),
(9, 'ရန်ကုန်၊ လှည်းတန်း ဆိုင်ခွဲအသစ် ဖွင့်လှစ်ခြင်း', 'admin', '1795832064_7d0dd467-e718-4e39-8973-720bb421d2d2.png', 'ချစ်ခင်ရတဲ့ Customer များအတွက် ပိုမိုနီးစပ်ပြီး သက်သောင့်သက်သာရှိတဲ့ ဝန်ဆောင်မှုတွေ ပေးစွမ်းနိုင်ဖို့ စံတော်ချိန် နာရီဆိုင်ရဲ့ ဆိုင်ခွဲအသစ်ကို ရန်ကုန်မြို့ရဲ့ အချက်အချာကျတဲ့ လှည်းတန်း မှာ ထပ်မံဖွင့်လှစ်လိုက်ပြီ ဖြစ်ပါတယ်။ ကိုယ်ပိုင်စတိုင်နဲ့ ဂုဏ်သိက္ခာကို ထင်ဟပ်စေမယ့် Classic နဲ့ Modern နာရီဒီဇိုင်းစုံလင်စွာကို တစ်နေရာတည်းမှာ စိတ်ကြိုက်ရွေးချယ် ဝယ်ယူနိုင်မှာပါ။\r\n\r\nလှည်းတန်း ဆိုင်ခွဲအသစ်မှာ ဘာတွေ ထူးခြားမလဲ?\r\n\r\nနာရီဒီဇိုင်း အသစ်အဆန်းများ: နောက်ဆုံးပေါ် ဖက်ရှင်နာရီများ၊ Classic Leather Strap နာရီများနဲ့ လက်ဆောင်ပေးရန် သင့်တော်တဲ့ Premium Collection များ စုံလင်စွာ ခင်းကျင်းပြသထားမှု။\r\n\r\nအဆင့်မြင့် ဆိုင်ခန်းအပြင်အဆင်: အေးချမ်းသပ်ရပ်တဲ့ ပတ်ဝန်းကျင်မှာ စိတ်အေးလက်အေး ကြည့်ရှုစမ်းသပ် ဝယ်ယူနိုင်မှု။\r\n\r\nနွေးထွေးဖော်ရွေသော ဝန်ဆောင်မှု: ကျွမ်းကျင်ပြီး ဖော်ရွေပျူငှာတဲ့ ဝန်ထမ်းများမှ မိမိနဲ့ အလိုက်ဖက်ဆုံး နာရီဒီဇိုင်းကို စိတ်ရှည်စွာ ကူညီရွေးချယ်ပေးမှု။\r\n\r\nဆိုင်ခွဲအသစ် ဖွင့်လှစ်ခြင်း အထိမ်းအမှတ်အနေနဲ့ လာရောက်အားပေးကြတဲ့ Customer များအတွက် အထူးအစီအစဉ်တွေလည်း ရှိတာမို့ ရန်ကုန်မြို့၊ လှည်းတန်းက စံတော်ချိန် ဆိုင်ခွဲအသစ်ဆီ အရောက်လှမ်းလာခဲ့ဖို့ နွေးထွေးစွာ ဖိတ်ခေါ်လိုက်ပါတယ်။', '2026-11-28 02:14:24');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `number` varchar(12) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `message` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `number`, `created_at`, `message`) VALUES
(5, 'Min Thant Sin', 'minthantsin@gmail.com', '09785093028', '2026-11-28 07:02:24', 'RM ကိုလက်ကားစျေးနဲ့ဆိုရင် စျေးဘယ်လောက်နဲ့ရနိုင်မလဲ. အလုံငါးဆယ်အထက်ဆိုရင်');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `order_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `username`, `email`, `product_name`, `quantity`, `total_price`, `order_date`) VALUES
(1, 'Loki', 'mg@gmail.com', 'A F C', 1, 5000.00, '2026-11-26 16:03:43'),
(2, 'Minn Thant Sin', 'minthantsin@gmail.com', 'STC Rangon 01', 1, 2500.00, '2026-11-28 13:38:32'),
(3, 'Minn Thant Sin', 'minthantsin@gmail.com', 'OMEGA Seamaster ', 1, 3000.00, '2026-11-28 19:30:06'),
(4, 'Minn Thant Sin', 'minthantsin@gmail.com', 'OMEGA Moonwatch', 1, 3899.00, '2026-11-28 19:31:13'),
(5, 'Minn Thant Sin', 'minthantsin@gmail.com', 'OMEGA Moonwatch', 1, 3899.00, '2026-11-28 19:40:33'),
(6, 'Minn Thant Sin', 'minthantsin@gmail.com', 'OMEGA Seamaster ', 9, 27000.00, '2026-11-28 19:41:10'),
(7, 'Minn Thant Sin', 'minthantsin@gmail.com', 'OMEGA Seamaster ', 9, 27000.00, '2026-11-28 19:51:51'),
(8, 'Minn Thant Sin', 'minthantsin@gmail.com', 'OMEGA Moonwatch', 1, 3899.00, '2026-11-28 19:52:23'),
(9, 'Minn Thant Sin', 'minthantsin@gmail.com', 'STC Rangon 01', 1, 2500.00, '2026-11-28 19:53:49'),
(10, 'Minn Thant Sin', 'minthantsin@gmail.com', 'Mya Nan RM 65-01 STC', 1, 8000.00, '2026-11-28 19:55:06');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(100) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` varchar(255) NOT NULL,
  `stock` int(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `Description` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `stock`, `image`, `Description`) VALUES
(11, 'OMEGA Seamaster ', '3000', 20, '1795741758_Omega-1---5-Mei-26--OMEGA-3e91cbc9.avif', 'OMEGA ရဲ့ ပင်လယ်ရေကြောင်းဆိုင်ရာ အမွေအနှစ်တွေကို ဂုဏ်ပြုဖန်တီးထားတဲ့ Seamaster ဟာ ခေတ်အဆက်ဆက် ရိုးမသွားတဲ့ ဒီဇိုင်းနဲ့ တိကျတဲ့ နာရီစက်ယန္တရားပညာကို ပေါင်းစပ်ထားတာ ဖြစ်ပါတယ်။ အဆင့်မြင့် Stainless Steel ကိုယ်ထည်နဲ့ Co-Axial Master Chronometer စက်ယန္တရားကို အသုံးပြုထားတာကြောင့် ကုန်းမြေပေါ်မှာရော ရေအောက်ပိုင်းမှာပါ ယုံကြည်စိတ်ချရတဲ့ စွမ်းဆောင်ရည်ကို ပေးစွမ်းနိုင်ပါတယ်'),
(12, 'OMEGA Moonwatch', '3899', 24, '1795741858_Omega-6---20-Nov-25--De-Vi-dcc1ab51.avif', 'ကမ္ဘာကျော် ဂန္ထဝင်လက်ပတ်နာရီတစ်လုံးဖြစ်တဲ့ OMEGA mommwatch ဟာ တိကျမှုနဲ့ စွန့်ဦးတီထွင်မှုစိတ်ဓာတ်ကို ကိုယ်စားပြုပါတယ် ဂန္ထဝင်ဆန်တဲ့ Tachymeter ဘောင်၊ ရှင်းလင်းပြတ်သားတဲ့ Chronograph ဒိုင်ခွက်ငယ်လေးတွေနဲ့ တိကျမှုမြင့်မားတဲ့ စက်ယန္တရားတို့ ပါဝင်ပြီး ရေရှည်တည်တံ့ခိုင်မြဲမှုနဲ့ ထူးခြားတဲ့ အဆင့်အတန်းအတွက် ဖန်တီးထားတာ ဖြစ်ပါတယ်'),
(13, 'STC Rangon 01', '2500', 39, '1795741958_Omega-61--SPEEDMASTER-38-3-88c34500.avif', 'ကျက်သရေရှိမှုနဲ့ နည်းပညာပိုင်းဆိုင်ရာ ပြည့်စုံကောင်းမွန်မှုတို့ ပေါင်းစပ်ထားတဲ့ ဒီ STC နာရီဟာ သေသပ်လှပတဲ့ မျဉ်းကြောင်းဒီဇိုင်း၊ အနုစိတ်ဖန်တီးထားတဲ့ နာရီမျက်နှာပြင်နဲ့ အသိအမှတ်ပြု Master Chronometer စက်ယန္တရားတို့ ပါဝင်ပါတယ်။အခမ်းအနားတိုင်းမှာ အဆင့်အတန်းရှိရှိ ဝတ်ဆင်နိုင်ဖို့ ဒီဇိုင်းထုတ်ထားတာ ဖြစ်ပါတယ်'),
(15, 'Rangon 01 Rose Gold', '7777', 15, '1795742245_Richard-01-Rose-Gold-Full-Set-Diamonds-Black-Lips_55be458e-e5b3-4ed0-bec3-f37282d493a5.webp', 'အလွန်ပေါ့ပါးပြီး ပြင်းထန်တဲ့ လှုပ်ရှားမှုဒဏ်တွေကို ခံနိုင်ရည်ရှိအောင် အထူးဒီဇိုင်းထုတ်ထားတဲ့ RG ဟာ အားကစားသမားတွေနဲ့ စွမ်းဆောင်ရည်မြင့် နာရီကြိုက်နှစ်သက်သူတွေအတွက် ဖန်တီးထားတာ ဖြစ်ပါတယ်။တိုက်တေနီယမ် (Grade 5 Titanium) စက်ယန္တရားနဲ့ White ATZ ကြွေသားကိုယ်ထည်တို့ကြောင့် အစင်းရာဒဏ်ခံနိုင်ပြီး လက်ကောက်ဝတ်မှာ သက်သောင့်သက်သာ ရှိစေပါတယ်'),
(16, 'Richard Miles RM030', '5000', 12, '1795742304_Richard-10--RM---RM030-Ti-Bl-aac2a224.avif', 'Richard Mille ရဲ့ အပါးလွှာဆုံးနဲ့ အပေါ့ပါးဆုံး အော်တိုနာရီတစ်လုံးဖြစ်တဲ့ RM 030 ဟာ လက်ကောက်ဝတ်နဲ့ တစ်သားတည်းဖြစ်နေသလို ခံစားရစေမယ့် ဒီဇိုင်းမျိုး ဖြစ်ပါတယ်။အဆင့်မြင့် Quartz TPT® နဲ့ Carbon TPT® ပစ္စည်းတွေကို ပေါင်းစပ်အသုံးပြုထားပြီး ခေတ်မီဆန်းသစ်တဲ့ အသွင်အပြင်နဲ့ တိကျတဲ့ အချိန်တိုင်းတာမှုကို ပေးစွမ်းနိုင်ပါတယ်'),
(17, 'Old Rangon RM055RG', '9000', 5, '1795742455_Richard-11-RM-RM055RG-CATPTB-ce0df43e.avif', 'အားကစားစွမ်းဆောင်ရည်မြင့် နည်းပညာနဲ့ 18K  ကိုယ်ထည်ရဲ့ ခမ်းနားထည်ဝါမှုတို့ကို ပေါင်းစပ်ဖန်တီးထားတဲ့ RM 055 Red Gold ဟာ STC ရဲ့ အထင်ကရ လက်ရာတစ်ခု ဖြစ်ပါတယ်။ အလွန်ပေါ့ပါးပြီး တုန်ခါမှုဒဏ်ကို ခံနိုင်ရည်ရှိတဲ့ Grade 5 Titanium Skeletonized စက်ယန္တရားကို တပ်ဆင်ထားပြီး နာရီအတွင်းပိုင်း အနုစိတ်ဖွဲ့စည်းပုံတွေကို ရှေ့နောက် ဖောက်ထွင်းမြင်တွေ့နိုင်ပါတယ် ကြံ့ခိုင်မှု၊ ပေါ့ပါးမှုနဲ့ ဇိမ်ခံအဆင့်အတန်းကို တစ်ပြိုင်နက်တည်း ပေးစွမ်းနိုင်တဲ့ နာရီတစ်လုံး ဖြစ်ပါတယ်'),
(18, 'Richard Rangon 1977', '6900', 14, '1795742548_Richard-117-RM67-01TITANIUM-ca66d90b.avif', 'Richard Mille ရဲ့ အပါးလွှာဆုံး လက်ပတ်နာရီစီးရီးဖြစ်တဲ့ RR 77 ဟာ ဂန္ထဝင်ဆန်တဲ့ Tonneau (စည်ပိုင်းပုံစံ) ကိုယ်ထည်ကို အထူးပါးလွှာပြီး ပေါ့ပါးအောင် ပြန်လည်ဆန်းသစ်ထားတဲ့ လက်ရာတစ်ခု ဖြစ်ပါတယ်။အနုစိတ်ဖွဲ့စည်းထားတဲ့ Grade 5 Titanium Skeletonized စက်ယန္တရားကို အတွင်းပိုင်းထိ ထင်ထင်ရှားရှား မြင်တွေ့နိုင်ပြီး လက်ကောက်ဝတ်မှာ သက်သောင့်သက်သာနဲ့ အဆင့်အတန်းမြင့်မားစွာ ဝတ်ဆင်နိုင်ဖို့ ဖန်တီးထားတာ ဖြစ်ပါတယ်'),
(19, 'Richard Miles Blob', '4999', 10, '1795742709_Richard-1758696082-blob-06c1f038.webp', 'ကမ္ဘာကျော် Golf ချန်ပီယံ Bubba Watson အတွက် အထူးပူးပေါင်းဖန်တီးထားတဲ့ ဒီလက်ပတ်နာရီဟာ ပြင်းထန်တဲ့ အားကစားလှုပ်ရှားမှုဒဏ်တွေကို အပြည့်အဝ ခံနိုင်ရည်ရှိအောင် ဒီဇိုင်းထုတ်ထားတာ ဖြစ်ပါတယ် အလွန်ပေါ့ပါးပြီး တုန်ခါမှုဒဏ်ခံနိုင်တဲ့ Grade 5 Titanium Skeletonized စက်ယန္တရားနဲ့ အစင်းရာဒဏ်ခံ White ATZ ကြွေသားကိုယ်ထည်တို့ကို ပေါင်းစပ်ထားတာကြောင့် လက်ကောက်ဝတ်မှာ သက်သောင့်သက်သာရှိပြီး ထူးခြားတဲ့ စွမ်းဆောင်ရည်ကို ပေးစွမ်းနိုင်ပါတယ်'),
(20, 'STC Mandalay RM016', '10990', 4, '1795742827_Richard-RM016-09e1092c.webp', 'STC ရဲ့ ပထမဆုံး စတုဂံပုံစံ (Rectangular) လက်ပတ်နာရီဖြစ်တဲ့ RM 016 ဟာ အထူးပါးလွှာပြီး ခေတ်မီဆန်းသစ်တဲ့ ဗိသုကာလက်ရာဆန်ဆန် ဒီဇိုင်းကို ပိုင်ဆိုင်ထားပါတယ်လက်ကောက်ဝတ်နဲ့ အံဝင်ခွင်ကျဖြစ်အောင် အနည်းငယ်ကွေးညွှတ်ထားတဲ့ ကိုယ်ထည်ပုံစံ၊ အတွင်းပိုင်း စက်ယန္တရားတွေကို ထင်ထင်ရှားရှား မြင်တွေ့နိုင်တဲ့ Skeletonized ဒီဇိုင်းနဲ့ ချိန်ညှိနိုင်တဲ့ Rotor စနစ်တို့ ပါဝင်ပြီး နေ့စဉ်ဝတ်ဆင်မှုနဲ့ ပွဲလမ်းသဘင်တိုင်းမှာ ထူးခြားတဲ့ အဆင့်အတန်းကို ပေါ်လွင်စေပါတယ်'),
(21, 'Richard Mille RM 033 AEF', '7999', 20, '1795742930_Richard-RM033-67a194fa.webp', 'Richard Mille ရဲ့ အပါးလွှာဆုံးနဲ့ အပေါ့ပါးဆုံး အော်တိုနာရီတစ်လုံးဖြစ်တဲ့ RM 67-02 ဟာ လက်ကောက်ဝတ်နဲ့ တစ်သားတည်းဖြစ်နေသလို ခံစားရစေမယ့် ဒီဇိုင်းမျိုး ဖြစ်ပါတယ်။ အဆင့်မြင့် Quartz TPT® နဲ့ Carbon TPT® ပစ္စည်းတွေကို ပေါင်းစပ်အသုံးပြုထားပြီး ခေတ်မီဆန်းသစ်တဲ့ အသွင်အပြင်နဲ့ တိကျတဲ့ အချိန်တိုင်းတာမှုကို ပေးစွမ်းနိုင်ပါတယ်'),
(22, 'STC BK-Boxing 35-02', '12999', 3, '1795742983_Richard-RM35-02BlackNTPTRafa-1dab49c4.avif', 'ကမ္ဘာကျော် UFချန်ပီယံ Van အတွက် အထူးဖန်တီးထားတဲ့ 35-02 ဟာ အလွန်ပေါ့ပါးပြီး ပြင်းထန်တဲ့ အားကစားလှုပ်ရှားမှုဒဏ်တွေကို ခံနိုင်ရည်ရှိအောင် ဒီဇိုင်းထုတ်ထားတဲ့ အော်တိုနာရီ ဖြစ်ပါတယ်။အဆင့်မြင့် Quartz TPT® သို့မဟုတ် Carbon TPT® ကိုယ်ထည်၊ Grade 5 Titanium Skeletonized စက်ယန္တရားနဲ့ ဝတ်ဆင်သူရဲ့ လှုပ်ရှားမှုပေါ်မူတည်ပြီး အားသွင်းနှုန်းကို ချိန်ညှိနိုင်တဲ့ Variable-Geometry Rotor စနစ်တို့ ပါဝင်ပါတယ်'),
(24, 'Mya Nan RM 65-01 STC', '8000', 12, '1795743114_Richard-RM65-01Ti_1_3_96bb4a7f-1f3a-41c7-b43b-40e1cdfbb198.webp', 'STC ရဲ့ နည်းပညာအမြင့်မားဆုံးနဲ့ အရှုပ်ထွေးဆုံး အော်တိုနာရီတစ်လုံးဖြစ်တဲ့ RM 65-01 STC ဟာ နေ့စဉ်ဝတ်ဆင်နိုင်အောင် ဖန်တီးထားတဲ့ ပြိုင်ပွဲဝင်အဆင့် Split-Seconds Chronograph နာရီ ဖြစ်ပါတယ်။ တစ်စက္ကန့်၏ ဆယ်ပုံတစ်ပုံအထိ တိကျစွာ တိုင်းတာနိုင်တဲ့ စွမ်းဆောင်ရည်၊ အမြန်အားသွင်းနိုင်တဲ့ Rapid Winding ခလုတ်နဲ့ အကြမ်းခံ Carbon TPT® ကိုယ်ထည်တို့ ပေါင်းစပ်ပါဝင်ပါတယ်။'),
(25, 'Rolex Explorer', '2800', 22, '1795743280_Rolex-2--Explorer-40-22427-7c17fbbd.avif', 'ကမ္ဘာ့အမြင့်ဆုံး တောင်ထိပ်တွေဆီ တက်ရောက်ခဲ့တဲ့ စွန့်စားသူတွေရဲ့ အတွေ့အကြုံကို အခြေခံပြီး ဖန်တီးထားတဲ့ Rolex Explorer ဟာ ခိုင်ခံ့မှုနဲ့ ယုံကြည်စိတ်ချရမှုရဲ့ သင်္ကေတ ဖြစ်ပါတယ်။ကြမ်းတမ်းတဲ့ ရာသီဥတုအခြေအနေတွေမှာပါ အချိန်ကို ရှင်းရှင်းလင်းလင်း ဖတ်ရှုနိုင်မယ့် Chromalight နာရီမျက်နှာပြင်နဲ့ အကြမ်းခံ Oystersteel ကိုယ်ထည်တို့ကို ပေါင်းစပ်ထားပါတယ်'),
(28, 'Rolex Air-King', '5999', 38, '1795743501_Rolex-Air-King-d571aea5.webp', '၁၉၃၀ ပြည့်လွန်နှစ်တွေက လေကြောင်းပျံသန်းမှု စွန့်ဦးတီထွင်သူတွေကို ဂုဏ်ပြုဖန်တီးထားတဲ့ Air-King ဟာ လေကြောင်းဆိုင်ရာ အမွေအနှစ်တွေကို ထင်ဟပ်စေတဲ့ နာရီတစ်လုံး ဖြစ်ပါတယ် မိနစ်စကေးဂဏန်းတွေ ထင်ထင်ရှားရှား ပါဝင်တဲ့ အနက်ရောင်မျက်နှာပြင်၊ အစိမ်းရောင် စက္ကန့်လက်တံနဲ့ ခိုင်ခံ့တဲ့ Oystersteel ကိုယ်ထည်တို့ ပါဝင်ပါတယ်'),
(29, 'STC Gandhara', '2000', 24, '1795743558_Rolex-Cellini-122fe731.webp', 'ဂန္တမာသောင်းရီနှင့် ဂန္ထဝင်နာရီဖန်တီးမှု အနုပညာရဲ့ အနှစ်သာရကို ခေတ်မီဆန်းသစ်စွာ ဖော်ကျူးထားတဲ့ Rolex Gandhara ဟာ ကျက်သရေရှိမှုနဲ့ ရိုးရှင်းသေသပ်မှုတို့ ပေါင်းစပ်ထားတဲ့ Mafia Watch တစ်လုံး ဖြစ်ပါတယ် ပါးလွှာသေသပ်တဲ့ ကိုယ်ထည်၊ ရှင်းလင်းပြတ်သားတဲ့ နာရီမျက်နှာပြင်နဲ့ သားရေကြိုးတို့ကြောင့် အခမ်းအနားတိုင်းမှာ ခန့်ညားထည်ဝါစေပါတယ်');

-- --------------------------------------------------------

--
-- Table structure for table `subscribe`
--

CREATE TABLE `subscribe` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subscribe`
--

INSERT INTO `subscribe` (`id`, `email`, `created_at`) VALUES
(4, 'minthantsin@gmail.com', '2026-11-28 07:06:44');

-- --------------------------------------------------------

--
-- Table structure for table `team`
--

CREATE TABLE `team` (
  `id` int(100) NOT NULL,
  `name` varchar(255) NOT NULL,
  `profile` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `team`
--

INSERT INTO `team` (`id`, `name`, `profile`, `position`, `created_at`) VALUES
(13, 'Minn Thant Sin Htun', '1795792504_d03c1f22-54ff-44e3-b971-4c5863046be9.webp', 'CEO', '2026-11-27 15:15:04'),
(14, 'Dr Minn Htun', '1795792824_c26192e2-249f-4ba2-8572-1aa6618d7184.webp', 'Production Manager', '2026-11-27 15:20:24'),
(15, 'U Htun Minn', '1795792931_7cf47e47-696d-4220-a31e-5618c9b211c2.webp', 'E-commerce Manager', '2026-11-27 15:22:11'),
(16, 'Dr Hlaing', '1795793248_2aae4642-8851-4422-971f-dcef7a3779f7.webp', 'Senior Advisor', '2026-11-27 15:27:28'),
(17, 'Ninn Pyae Sone Oo', '1795793578_1bfb8f8e-149e-4cd1-aba0-1cd06fa80ab9.webp', 'Excutive Assistant ', '2026-11-27 15:31:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `profile_image`) VALUES
(9, 'Minn Thant Sin', 'minthantsin@gmail.com', '$2y$10$Ouc6SFs92ZxfbtNKFozKW.jutBF5WpQeWmiD2kv43yb4ThB2szT.6', 'media/profile_9_84aa0e472dd8625e.jpg'),
(10, 'Ninn Pyae Sone Oo', 'Ninn@gmail.com', '$2y$10$OBjhrBFdDUUUioKuXVKjd.W5ZM1iX.S5/W79FhhhptPd/pbqOWqvy', 'media/profile_10_1796563218.jpg'),
(11, 'jade@gmail.com', 'Jade@gmail.com', '$2y$10$plZbbHD.ze2ZqxOTj8ROzusMQG8KuU87yhg40nvynDaz666wu5FeC', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `product_id`) VALUES
(1, 9, 11),
(3, 9, 12);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscribe`
--
ALTER TABLE `subscribe`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `team`
--
ALTER TABLE `team`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `subscribe`
--
ALTER TABLE `subscribe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `team`
--
ALTER TABLE `team`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
