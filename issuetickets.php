<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit;
}
?>
<!DOCTYPE HTML>
<html lang="ar" dir="rtl">
<head>
<title>تذاكر الدعم الفني | بوابة البورت للسياحة والسفر</title>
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

    .tickets-hero {
        background: linear-gradient(135deg, var(--navy-dark), var(--navy));
        color: #fff;
        padding: 50px 20px;
        text-align: center;
    }
    .tickets-hero h1 {
        font-size: 32px;
        font-weight: 900;
        margin: 0 0 8px;
        color: #fff;
    }
    .tickets-hero p {
        color: #d9e6f2;
        font-size: 15px;
        margin: 0;
    }

    .tickets-card {
        background: #fff;
        border-radius: 22px;
        padding: 32px;
        margin: 45px auto 75px;
        box-shadow: 0 14px 40px rgba(14, 39, 66, 0.08);
        border: 1px solid rgba(22, 58, 95, 0.06);
        overflow-x: auto;
    }

    .tickets-top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 22px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .tickets-top-bar h3 {
        margin: 0;
        font-size: 20px;
        font-weight: 800;
        color: var(--navy);
    }

    .btn-new-ticket {
        background: linear-gradient(135deg, var(--gold), var(--gold-hover));
        color: #fff !important;
        padding: 10px 22px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: .25s;
    }
    .btn-new-ticket:hover {
        transform: translateY(-2px);
    }

    .table-custom {
        width: 100%;
        border-collapse: collapse;
        min-width: 820px;
    }
    .table-custom th {
        background: var(--navy);
        color: #fff;
        font-weight: 700;
        padding: 14px 12px;
        text-align: center;
        font-size: 14px;
    }
    .table-custom th:first-child { border-radius: 0 12px 12px 0; }
    .table-custom th:last-child { border-radius: 12px 0 0 12px; }

    .table-custom td {
        padding: 14px 12px;
        text-align: center;
        border-bottom: 1px solid #eef2f6;
        font-size: 14px;
        vertical-align: middle;
    }
    .table-custom tr:hover td {
        background-color: #fcfbf8;
    }

    .reply-badge {
        display: inline-block;
        background: #eafaf1;
        color: #1e8449;
        border: 1px solid #a9dfbf;
        padding: 6px 14px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 13px;
    }
    .wait-badge {
        display: inline-block;
        background: #fef9e7;
        color: #b7950b;
        border: 1px solid #f9e79f;
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 12.5px;
    }
</style>
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="tickets-hero">
    <h1>تذاكر الدعم والمساعدة</h1>
    <p>تابع طلبات الدعم الفني وردود فريق بوابة البورت على استفساراتك</p>
</div>

<div class="container">
    <div class="tickets-card">
        <div class="tickets-top-bar">
            <h3><i class="fa fa-life-ring" style="color:var(--gold); margin-left:8px;"></i> سجل تذاكرك</h3>
            <a href="#" data-toggle="modal" data-target="#myModal3" class="btn-new-ticket">
                <i class="fa fa-plus"></i> فتح تذكرة دعم جديدة
            </a>
        </div>

        <table class="table-custom">
            <thead>
                <tr>
                    <th>#</th>
                    <th>رقم التذكرة</th>
                    <th>الموضوع</th>
                    <th>تفاصيل المشكلة / الطلب</th>
                    <th>رد الإدارة</th>
                    <th>تاريخ الإرسال</th>
                    <th>تاريخ الرد</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $uemail = $_SESSION['login'];
                $sql = "SELECT * FROM tblissues WHERE UserEmail=:uemail ORDER BY id DESC";
                $query = $dbh->prepare($sql);
                $query->bindParam(':uemail', $uemail, PDO::PARAM_STR);
                $query->execute();
                $results = $query->fetchAll(PDO::FETCH_OBJ);
                $cnt = 1;

                if ($query->rowCount() > 0) {
                    foreach ($results as $result) {
                ?>
                <tr>
                    <td><?php echo htmlentities($cnt); ?></td>
                    <td><strong>#TKT-<?php echo htmlentities($result->id); ?></strong></td>
                    <td><strong><?php echo htmlentities($result->Issue); ?></strong></td>
                    <td style="max-width: 260px; text-align: right;"><?php echo htmlentities($result->Description); ?></td>
                    <td>
                        <?php if (!empty($result->AdminRemark)) { ?>
                            <span class="reply-badge"><?php echo htmlentities($result->AdminRemark); ?></span>
                        <?php } else { ?>
                            <span class="wait-badge">بانتظار رد الإدارة</span>
                        <?php } ?>
                    </td>
                    <td><?php echo htmlentities($result->PostingDate); ?></td>
                    <td><?php echo !empty($result->AdminremarkDate) ? htmlentities($result->AdminremarkDate) : '-'; ?></td>
                </tr>
                <?php $cnt++; } } else { ?>
                <tr>
                    <td colspan="7" style="padding: 32px; color: #6c7a89;">
                        لا توجد لديك أي تذاكر دعم مسجلة حالياً. يمكنك الضغط على <strong>«فتح تذكرة دعم جديدة»</strong> في الأعلى للتواصل معنا.
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('includes/footer.php'); ?>
<?php include('includes/signup.php'); ?>
<?php include('includes/signin.php'); ?>
<?php include('includes/write-us.php'); ?>

</body>
</html>