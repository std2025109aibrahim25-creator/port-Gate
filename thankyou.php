<?php
session_start();
error_reporting(0);
include('includes/config.php');
?>
<!DOCTYPE HTML>
<html lang="ar" dir="rtl">
<head>
<title>تأكيد العملية | بوابة البورت للسياحة والسفر</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link href="css/font-awesome.css" rel="stylesheet">
<script src="js/jquery-1.12.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>

<style>
    :root {
        --navy: #163a5f;
        --navy-dark: #0a1c30;
        --gold: #c9a96e;
        --gold-hover: #b08d52;
        --cream: #faf8f4;
        --text-dark: #1d2b3a;
    }

    body {
        font-family: 'Cairo', Tahoma, 'Segoe UI', sans-serif !important;
        background-color: var(--cream) !important;
        color: var(--text-dark) !important;
        direction: rtl;
        text-align: right;
    }

    .confirm-hero {
        background: linear-gradient(135deg, var(--navy-dark), var(--navy));
        color: #fff;
        padding: 50px 20px;
        text-align: center;
    }
    .confirm-hero h1 {
        font-size: 32px;
        font-weight: 900;
        margin: 0;
        color: #fff;
    }

    .confirm-card {
        max-width: 640px;
        margin: 50px auto 80px;
        background: #fff;
        padding: 45px 35px;
        border-radius: 22px;
        text-align: center;
        box-shadow: 0 14px 40px rgba(14, 39, 66, 0.08);
        border: 1px solid rgba(22, 58, 95, 0.06);
    }

    .confirm-icon {
        width: 78px;
        height: 78px;
        border-radius: 50%;
        background: #eafaf1;
        color: #1e8449;
        font-size: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        border: 2px solid #a9dfbf;
    }

    .confirm-card h2 {
        font-size: 24px;
        font-weight: 800;
        color: var(--navy);
        margin: 0 0 12px;
    }

    .confirm-msg {
        font-size: 16px;
        color: #1e8449;
        background: #eafaf1;
        padding: 14px 20px;
        border-radius: 12px;
        font-weight: 700;
        margin-bottom: 28px;
        display: inline-block;
    }

    .btn-home-gold {
        background: linear-gradient(135deg, var(--gold), var(--gold-hover));
        color: #fff !important;
        padding: 13px 32px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 15px;
        text-decoration: none !important;
        display: inline-block;
        transition: .25s;
    }
    .btn-home-gold:hover {
        transform: translateY(-2px);
    }
</style>
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="confirm-hero">
    <h1>تأكيد العملية</h1>
</div>

<div class="container">
    <div class="confirm-card">
        <div class="confirm-icon"><i class="fa fa-check"></i></div>
        <h2>شكراً لتواصلك مع بوابة البورت</h2>
        <div class="confirm-msg">
            <?php echo isset($_SESSION['msg']) ? htmlentities($_SESSION['msg']) : "تم تنفيذ طلبك بنجاح!"; ?>
        </div>
        <div>
            <a href="index.php" class="btn-home-gold">العودة إلى الرئيسية ←</a>
        </div>
    </div>
</div>

<?php include('includes/footer.php'); ?>
<?php include('includes/signup.php'); ?>
<?php include('includes/signin.php'); ?>
<?php include('includes/write-us.php'); ?>

</body>
</html>