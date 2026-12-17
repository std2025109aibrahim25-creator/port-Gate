<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit;
}

$msg = "";
$error = "";

if (isset($_REQUEST['bkid'])) {
    $bid = intval($_GET['bkid']);
    $email = $_SESSION['login'];
    $sql = "SELECT FromDate FROM tblbooking WHERE UserEmail=:email AND BookingId=:bid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':bid', $bid, PDO::PARAM_INT);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);

    if ($query->rowCount() > 0) {
        foreach ($results as $result) {
            $fdate = $result->FromDate;
            $a = explode("/", $fdate);
            $val = array_reverse($a);
            $mydate = implode("/", $val);
            $cdate = date('Y/m/d');
            $date1 = date_create("$cdate");
            $date2 = date_create("$fdate");
            $diff = date_diff($date1, $date2);
            $df = $diff->format("%a");

            if ($df > 1) {
                $status = 2;
                $cancelby = 'u';
                $sql = "UPDATE tblbooking SET status=:status, CancelledBy=:cancelby WHERE UserEmail=:email AND BookingId=:bid";
                $query = $dbh->prepare($sql);
                $query->bindParam(':status', $status, PDO::PARAM_INT);
                $query->bindParam(':cancelby', $cancelby, PDO::PARAM_STR);
                $query->bindParam(':email', $email, PDO::PARAM_STR);
                $query->bindParam(':bid', $bid, PDO::PARAM_INT);
                $query->execute();
                $msg = "تم إلغاء الحجز بنجاح.";
            } else {
                $error = "عذراً، لا يمكن إلغاء الحجز قبل موعد الرحلة بأقل من 24 ساعة.";
            }
        }
    }
}
?>
<!DOCTYPE HTML>
<html lang="ar" dir="rtl">
<head>
<title>سجل رحلاتي | بوابة البورت للسياحة والسفر</title>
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

    .history-hero {
        background: linear-gradient(135deg, var(--navy-dark), var(--navy));
        color: #fff;
        padding: 50px 20px;
        text-align: center;
    }
    .history-hero h1 {
        font-size: 32px;
        font-weight: 900;
        margin: 0 0 8px;
        color: #fff;
    }
    .history-hero p {
        color: #d9e6f2;
        font-size: 15px;
        margin: 0;
    }

    .history-card {
        background: #fff;
        border-radius: 22px;
        padding: 32px;
        margin: 45px auto 75px;
        box-shadow: 0 14px 40px rgba(14, 39, 66, 0.08);
        border: 1px solid rgba(22, 58, 95, 0.06);
        overflow-x: auto;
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

    .pkg-link {
        color: var(--navy);
        font-weight: 700;
        text-decoration: none;
    }
    .pkg-link:hover { color: var(--gold); }

    .badge-status {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12.5px;
        font-weight: 700;
    }
    .st-pending { background: #fef9e7; color: #b7950b; border: 1px solid #f9e79f; }
    .st-confirmed { background: #eafaf1; color: #1e8449; border: 1px solid #a9dfbf; }
    .st-cancelled { background: #fdedec; color: #c0392b; border: 1px solid #f5b7b1; }

    .btn-ticket {
        background: var(--navy);
        color: #fff !important;
        padding: 6px 14px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none !important;
        display: inline-block;
        margin: 2px;
    }
    .btn-ticket:hover { background: var(--navy-dark); }

    .btn-cancel {
        background: #fff;
        color: #c0392b !important;
        border: 1px solid #f5b7b1;
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none !important;
        display: inline-block;
        margin: 2px;
    }
    .btn-cancel:hover { background: #fdedec; }

    .alert-box {
        padding: 14px 20px;
        border-radius: 12px;
        margin-bottom: 22px;
        font-weight: 700;
    }
    .alert-ok { background: #eafaf1; color: #1e8449; border: 1px solid #a9dfbf; }
    .alert-err { background: #fdedec; color: #c0392b; border: 1px solid #f5b7b1; }
</style>
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="history-hero">
    <h1>سجل رحلاتي وحجوزاتي</h1>
    <p>تابع حالة حجوزاتك واطبع تذكرتك الإلكترونية في أي وقت</p>
</div>

<div class="container">
    <div class="history-card">
        <?php if ($error) { ?>
            <div class="alert-box alert-err"><i class="fa fa-times-circle"></i> <?php echo htmlentities($error); ?></div>
        <?php } elseif ($msg) { ?>
            <div class="alert-box alert-ok"><i class="fa fa-check-circle"></i> <?php echo htmlentities($msg); ?></div>
        <?php } ?>

        <table class="table-custom">
            <thead>
                <tr>
                    <th>#</th>
                    <th>رقم الحجز</th>
                    <th>اسم الباقة</th>
                    <th>من تاريخ</th>
                    <th>إلى تاريخ</th>
                    <th>الملاحظات</th>
                    <th>حالة الحجز</th>
                    <th>تاريخ الطلب</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $uemail = $_SESSION['login'];
                $sql = "SELECT tblbooking.BookingId as bookid, tblbooking.PackageId as pkgid, tbltourpackages.PackageName as packagename, tblbooking.FromDate as fromdate, tblbooking.ToDate as todate, tblbooking.Comment as comment, tblbooking.status as status, tblbooking.RegDate as regdate, tblbooking.CancelledBy as cancelby, tblbooking.UpdationDate as upddate FROM tblbooking JOIN tbltourpackages ON tbltourpackages.PackageId = tblbooking.PackageId WHERE UserEmail=:uemail ORDER BY tblbooking.BookingId DESC";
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
                    <td><strong>#BK-<?php echo htmlentities($result->bookid); ?></strong></td>
                    <td><a class="pkg-link" href="package-details.php?pkgid=<?php echo htmlentities($result->pkgid); ?>"><?php echo htmlentities($result->packagename); ?></a></td>
                    <td><?php echo htmlentities($result->fromdate); ?></td>
                    <td><?php echo htmlentities($result->todate); ?></td>
                    <td><?php echo htmlentities($result->comment ? $result->comment : '-'); ?></td>
                    <td>
                        <?php
                        if ($result->status == 0) {
                            echo '<span class="badge-status st-pending">قيد المراجعة</span>';
                        } elseif ($result->status == 1) {
                            echo '<span class="badge-status st-confirmed">مؤكد</span>';
                        } elseif ($result->status == 2 && $result->cancelby == 'u') {
                            echo '<span class="badge-status st-cancelled">ملغي بواسطتك</span>';
                        } elseif ($result->status == 2 && $result->cancelby == 'a') {
                            echo '<span class="badge-status st-cancelled">ملغي من الإدارة</span>';
                        }
                        ?>
                    </td>
                    <td><?php echo htmlentities($result->regdate); ?></td>
                    <td>
                        <a href="ticket.php?bid=<?php echo htmlentities($result->bookid); ?>" target="_blank" class="btn-ticket"><i class="fa fa-print"></i> التذكرة</a>
                        <?php if ($result->status != 2) { ?>
                            <a href="tour-history.php?bkid=<?php echo htmlentities($result->bookid); ?>" onclick="return confirm('هل أنت متأكد من رغبتك في إلغاء هذا الحجز؟')" class="btn-cancel">إلغاء</a>
                        <?php } ?>
                    </td>
                </tr>
                <?php $cnt++; } } else { ?>
                <tr>
                    <td colspan="9" style="padding: 30px; color: #6c7a89;">لا توجد لديك أي حجوزات مسجلة حتى الآن. <a href="package-list.php" class="pkg-link">استكشف الباقات واحجز الآن</a></td>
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