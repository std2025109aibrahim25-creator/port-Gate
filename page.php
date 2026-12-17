<?php
session_start();
error_reporting(0);
include('includes/config.php');

$pagetype = isset($_GET['type']) ? trim($_GET['type']) : 'aboutus';

$titlesMap = [
    'aboutus' => 'من نحن | بوابة البورت للسياحة والسفر',
    'terms'   => 'الشروط والأحكام | بوابة البورت للسياحة والسفر',
    'privacy' => 'سياسة الخصوصية | بوابة البورت للسياحة والسفر',
    'contact' => 'اتصل بنا | بوابة البورت للسياحة والسفر'
];

$subtitlesMap = [
    'aboutus' => 'تعرّف على رؤيتنا وخدماتنا السياحية في بورتسودان والبحر الأحمر',
    'terms'   => 'الضوابط والأحكام المنظمة لعمليات الحجز والرحلات السياحية',
    'privacy' => 'التزامنا بحماية خصوصية بيانات عملائنا والمسافرين',
    'contact' => 'نسعد بتواصلكم واستفساراتكم على مدار الساعة'
];

$pageHeading = isset($titlesMap[$pagetype]) ? explode(' | ', $titlesMap[$pagetype])[0] : 'معلومات البوابة';
$pageSub = isset($subtitlesMap[$pagetype]) ? $subtitlesMap[$pagetype] : '';
?>
<!DOCTYPE HTML>
<html lang="ar" dir="rtl">
<head>
<title><?php echo isset($titlesMap[$pagetype]) ? $titlesMap[$pagetype] : 'بوابة البورت للسياحة والسفر'; ?></title>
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

    .page-hero {
        background: linear-gradient(135deg, var(--navy-dark), var(--navy));
        color: #fff;
        padding: 50px 20px;
        text-align: center;
        border-bottom: 3px solid var(--gold);
    }
    .page-hero h1 {
        font-size: 32px;
        font-weight: 900;
        margin: 0 0 8px;
        color: #fff;
    }
    .page-hero p {
        color: #d9e6f2;
        font-size: 15.5px;
        margin: 0;
    }

    .content-card {
        max-width: 900px;
        margin: 45px auto 75px;
        background: #ffffff;
        padding: 40px 38px;
        border-radius: 22px;
        box-shadow: 0 14px 40px rgba(14, 39, 66, 0.08);
        border: 1px solid rgba(22, 58, 95, 0.06);
        line-height: 1.95;
        font-size: 16px;
        color: #334155;
    }
</style>
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="page-hero">
    <h1><?php echo htmlentities($pageHeading); ?></h1>
    <p><?php echo htmlentities($pageSub); ?></p>
</div>

<div class="container">
    <div class="content-card">
        <?php
        $sql = "SELECT type, detail FROM tblpages WHERE TRIM(type) = :pagetype";
        $query = $dbh->prepare($sql);
        $query->bindParam(':pagetype', $pagetype, PDO::PARAM_STR);
        $query->execute();
        $result = $query->fetch(PDO::FETCH_OBJ);

        if ($result && !empty(trim($result->detail))) {
            echo nl2br($result->detail);
        } else {
            echo '<p style="color:#64748b; text-align:center; margin:0;">لا يوجد محتوى مسجل في قاعدة البيانات لهذه الصفحة بعد.</p>';
        }
        ?>
    </div>
</div>

<?php include('includes/footer.php'); ?>
<?php include('includes/signup.php'); ?>
<?php include('includes/signin.php'); ?>
<?php include('includes/write-us.php'); ?>

</body>
</html>