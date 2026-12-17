<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include('includes/config.php');

$msg = "";
$error = "";

if (isset($_POST['submit1'])) {
    $fname = $_POST['fname'];
    $email = $_POST['email'];
    $mobile = $_POST['mobileno'];
    $subject = $_POST['subject'];
    $description = $_POST['description'];

    $sql = "INSERT INTO tblenquiry(FullName, EmailId, MobileNumber, Subject, Description) VALUES(:fname, :email, :mobile, :subject, :description)";
    $query = $dbh->prepare($sql);
    $query->bindParam(':fname', $fname, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
    $query->bindParam(':subject', $subject, PDO::PARAM_STR);
    $query->bindParam(':description', $description, PDO::PARAM_STR);
    $executed = $query->execute();

    if ($executed) {
        $msg = "تم إرسال استفسارك بنجاح، سيتواصل معك فريق بوابة البورت في أقرب وقت.";
    } else {
        $errInfo = $query->errorInfo();
        $error = "سبب الرفض من MySQL: " . $errInfo[2];
    }
}
?>
<!DOCTYPE HTML>
<html lang="ar" dir="rtl">
<head>
<title>استفسار | بوابة البورت للسياحة والسفر</title>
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

    .enquiry-hero {
        background: linear-gradient(135deg, var(--navy-dark), var(--navy));
        color: #fff;
        padding: 55px 20px;
        text-align: center;
    }
    .enquiry-hero h1 {
        font-size: 34px;
        font-weight: 900;
        margin: 0 0 10px;
        color: #fff;
    }
    .enquiry-hero p {
        color: #d9e6f2;
        font-size: 16px;
        margin: 0;
    }

    .enquiry-wrapper {
        max-width: 720px;
        margin: 45px auto 70px;
        background: #fff;
        padding: 40px 36px;
        border-radius: 22px;
        box-shadow: 0 14px 40px rgba(14, 39, 66, 0.08);
        border: 1px solid rgba(22, 58, 95, 0.06);
    }

    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 8px;
        font-size: 15px;
    }
    .form-control-custom {
        width: 100%;
        padding: 13px 16px;
        border: 1.5px solid #dce3ec;
        border-radius: 12px;
        font-size: 15px;
        transition: border-color .25s, box-shadow .25s;
        background: #fcfcfd;
        color: var(--text-dark);
    }
    .form-control-custom:focus {
        outline: none;
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(201, 169, 110, 0.18);
        background: #fff;
    }

    .btn-submit-gold {
        background: linear-gradient(135deg, var(--gold), var(--gold-hover));
        color: #fff;
        border: none;
        padding: 14px 36px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        width: 100%;
        transition: transform .25s, box-shadow .25s;
        box-shadow: 0 8px 22px rgba(201, 169, 110, 0.35);
    }
    .btn-submit-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(201, 169, 110, 0.5);
    }

    .alert-box {
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 24px;
        font-weight: 700;
        font-size: 15px;
    }
    .alert-success-custom {
        background: #eafaf1;
        color: #1e8449;
        border: 1px solid #a9dfbf;
    }
    .alert-error-custom {
        background: #fdedec;
        color: #c0392b;
        border: 1px solid #f5b7b1;
    }
</style>
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="enquiry-hero">
    <h1>أرسل استفسارك</h1>
    <p>هل لديك سؤال حول الباقات أو الحجوزات؟ فريق بوابة البورت جاهز لخدمتك</p>
</div>

<div class="container">
    <div class="enquiry-wrapper">
        <?php if ($error) { ?>
            <div class="alert-box alert-error-custom"><i class="fa fa-times-circle"></i> <?php echo htmlentities($error); ?></div>
        <?php } else if ($msg) { ?>
            <div class="alert-box alert-success-custom"><i class="fa fa-check-circle"></i> <?php echo htmlentities($msg); ?></div>
        <?php } ?>

        <form name="enquiry" method="post">
            <div class="form-group">
                <label>الاسم الكامل</label>
                <input type="text" name="fname" class="form-control-custom" placeholder="أدخل اسمك الكامل" required>
            </div>

            <div class="form-group">
                <label>البريد الإلكتروني</label>
                <input type="email" name="email" class="form-control-custom" placeholder="example@domain.com" required>
            </div>

            <div class="form-group">
                <label>رقم الهاتف</label>
                <input type="text" name="mobileno" class="form-control-custom" maxlength="15" placeholder="09xxxxxxxx" required>
            </div>

            <div class="form-group">
                <label>موضوع الاستفسار</label>
                <input type="text" name="subject" class="form-control-custom" placeholder="مثال: استفسار عن باقة سواكن أو حجز فندق" required>
            </div>

            <div class="form-group">
                <label>تفاصيل الرسالة</label>
                <textarea name="description" class="form-control-custom" rows="5" placeholder="اكتب تفاصيل استفسارك هنا..." required></textarea>
            </div>

            <button type="submit" name="submit1" class="btn-submit-gold">إرسال الاستفسار الآن ←</button>
        </form>
    </div>
</div>

<?php include('includes/footer.php'); ?>
<?php include('includes/signup.php'); ?>
<?php include('includes/signin.php'); ?>
<?php include('includes/write-us.php'); ?>

</body>
</html>