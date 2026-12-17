<?php
session_start();
error_reporting(0);
include('includes/config.php');

$ticketLinkId = 0;
$msg = "";
$error = "";
$pid = isset($_GET['pkgid']) ? intval($_GET['pkgid']) : 0;

if (isset($_POST['submit2'])) {
    $useremail = isset($_SESSION['login']) ? trim($_SESSION['login']) : '';
    $fromdate = isset($_POST['fromdate']) ? trim($_POST['fromdate']) : '';
    $todate = isset($_POST['todate']) ? trim($_POST['todate']) : '';
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
    $status = 0;

    if (empty($useremail)) {
        $error = "يرجى تسجيل الدخول أولاً قبل إتمام عملية الحجز.";
    } elseif ($pid <= 0 || empty($fromdate) || empty($todate)) {
        $error = "يرجى اختيار الباقة وتاريخ البداية وتاريخ النهاية.";
    } else {
        $startDate = DateTime::createFromFormat('Y-m-d', $fromdate);
        $endDate = DateTime::createFromFormat('Y-m-d', $todate);
        $validDates = $startDate && $startDate->format('Y-m-d') === $fromdate
            && $endDate && $endDate->format('Y-m-d') === $todate;
        if (!$validDates) {
            $error = "صيغة التواريخ غير صحيحة. استخدم تاريخًا بصيغة YYYY-MM-DD.";
        } elseif ($endDate < $startDate) {
            $error = "تاريخ المغادرة يجب أن يكون مساويًا أو لاحقًا لتاريخ الوصول.";
        } elseif ($startDate < new DateTime('today')) {
            $error = "لا يمكن حجز رحلة بتاريخ وصول سابق.";
        } else {
            $dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            try {
                $packageSql = "SELECT PackageId FROM tbltourpackages WHERE PackageId = :pid";
                $packageQuery = $dbh->prepare($packageSql);
                $packageQuery->bindParam(':pid', $pid, PDO::PARAM_INT);
                $packageQuery->execute();
                if (!$packageQuery->fetchColumn()) {
                    $error = "الباقة المختارة غير موجودة.";
                } else {
                    $sql = "INSERT INTO tblbooking(PackageId,UserEmail,FromDate,ToDate,Comment,status) VALUES(:pid,:useremail,:fromdate,:todate,:comment,:status)";
                    $query = $dbh->prepare($sql);
                    $query->bindParam(':pid', $pid, PDO::PARAM_INT);
                    $query->bindParam(':useremail', $useremail, PDO::PARAM_STR);
                    $query->bindParam(':fromdate', $fromdate, PDO::PARAM_STR);
                    $query->bindParam(':todate', $todate, PDO::PARAM_STR);
                    $query->bindParam(':comment', $comment, PDO::PARAM_STR);
                    $query->bindParam(':status', $status, PDO::PARAM_INT);
                    $query->execute();

                    $lastInsertId = $dbh->lastInsertId();
                    if ($lastInsertId) {
                        $ticketLinkId = (int)$lastInsertId;
                        $msg = "تم إرسال طلب الحجز بنجاح! رقم الحجز المرجعي: #BK-" . $ticketLinkId;
                    } else {
                        $error = "تعذر حفظ الحجز، يرجى المحاولة مرة أخرى.";
                    }
                }
            } catch (PDOException $e) {
                error_log("Booking insert failed: " . $e->getMessage());
                $error = "تعذر إتمام الحجز حاليًا، يرجى المحاولة مرة أخرى.";
            }
        }
    }
}
?>
<!DOCTYPE HTML>
<html lang="ar" dir="rtl">
<head>
<title>تفاصيل الباقة والحجز | بوابة البورت للسياحة والسفر</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link href="css/font-awesome.css" rel="stylesheet">
<script src="js/jquery-1.12.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var startInput = document.getElementById('datepicker');
        var endInput = document.getElementById('datepicker1');

        if (!startInput || !endInput) {
            return;
        }

        function syncEndDate() {
            if (startInput.value) {
                endInput.min = startInput.value;
                if (endInput.value && endInput.value < startInput.value) {
                    endInput.value = startInput.value;
                }
            } else {
                endInput.removeAttribute('min');
            }
        }

        syncEndDate();
        startInput.addEventListener('change', syncEndDate);
    });
</script>

<style>
    :root {
        --navy: #163a5f;
        --navy-dark: #0a1c30;
        --gold: #c9a96e;
        --gold-light: #f3d5a5;
        --gold-hover: #b08d52;
        --cream: #faf8f4;
        --text-dark: #1d2b3a;
        --text-muted: #6c7a89;
        --radius: 22px;
    }

    body {
        font-family: 'Cairo', Tahoma, 'Segoe UI', sans-serif !important;
        background-color: var(--cream) !important;
        color: var(--text-dark) !important;
        direction: rtl;
        text-align: right;
    }

    /* ===== ترويسة الصفحة ===== */
    .pkg-hero {
        background: linear-gradient(135deg, var(--navy-dark), var(--navy));
        color: #fff;
        padding: 55px 20px;
        text-align: center;
    }
    .pkg-hero h1 {
        font-size: 34px;
        font-weight: 900;
        margin: 0 0 10px;
        color: #fff;
    }
    .pkg-hero p {
        color: #d9e6f2;
        font-size: 16px;
        margin: 0;
    }

    /* ===== حاوية التفاصيل ===== */
    .pkg-main-wrap {
        padding: 45px 0 75px;
    }

    .pkg-card-box {
        background: #fff;
        border-radius: var(--radius);
        box-shadow: 0 14px 40px rgba(14, 39, 66, 0.08);
        border: 1px solid rgba(22, 58, 95, 0.06);
        overflow: hidden;
        margin-bottom: 30px;
    }

    .pkg-top-grid {
        display: grid;
        grid-template-columns: 420px 1fr;
        gap: 0;
    }

    .pkg-img-box {
        position: relative;
        min-height: 360px;
        background: var(--navy-dark);
    }
    .pkg-img-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .pkg-code-badge {
        position: absolute;
        top: 18px;
        right: 18px;
        background: rgba(10, 28, 48, 0.85);
        color: var(--gold-light);
        border: 1px solid rgba(243, 213, 165, 0.4);
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 13px;
        font-weight: 700;
    }

    .pkg-info-box {
        padding: 36px 38px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .pkg-type-pill {
        display: inline-block;
        align-self: flex-start;
        background: rgba(201, 169, 110, 0.16);
        color: var(--navy);
        font-weight: 700;
        font-size: 13px;
        padding: 5px 16px;
        border-radius: 30px;
        margin-bottom: 12px;
    }

    .pkg-info-box h2 {
        font-size: 28px;
        font-weight: 900;
        color: var(--navy);
        margin: 0 0 16px;
    }

    .pkg-meta-list {
        list-style: none;
        padding: 0;
        margin: 0 0 22px;
    }
    .pkg-meta-list li {
        font-size: 15px;
        color: var(--text-dark);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .pkg-meta-list li i {
        color: var(--gold);
        width: 20px;
        text-align: center;
        font-size: 16px;
    }

    .pkg-price-bar {
        background: var(--cream);
        border: 1px solid rgba(201, 169, 110, 0.35);
        border-radius: 16px;
        padding: 16px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    .pkg-price-bar span {
        font-size: 14px;
        color: var(--text-muted);
        font-weight: 700;
    }
    .pkg-price-bar strong {
        font-size: 26px;
        font-weight: 900;
        color: var(--navy);
    }

    /* ===== قسم الوصف ونموذج الحجز ===== */
    .pkg-bottom-grid {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 28px;
    }

    .section-card {
        background: #fff;
        border-radius: var(--radius);
        padding: 34px 32px;
        box-shadow: 0 10px 30px rgba(14, 39, 66, 0.06);
        border: 1px solid rgba(22, 58, 95, 0.06);
    }
    .section-card h3 {
        font-size: 21px;
        font-weight: 800;
        color: var(--navy);
        margin: 0 0 18px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--cream);
    }
    .pkg-desc-text {
        font-size: 15.5px;
        line-height: 1.95;
        color: #334155;
        white-space: pre-line;
    }

    .form-group-custom {
        margin-bottom: 18px;
    }
    .form-group-custom label {
        display: block;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 7px;
        font-size: 14.5px;
    }
    .input-custom {
        width: 100%;
        padding: 12px 15px;
        border: 1.5px solid #dce3ec;
        border-radius: 12px;
        font-size: 15px;
        background: #fcfcfd;
        color: var(--text-dark);
        transition: .25s;
    }
    .input-custom:focus {
        outline: none;
        border-color: var(--gold);
        box-shadow: 0 0 0 3px rgba(201, 169, 110, 0.18);
        background: #fff;
    }

    .dates-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .btn-book-gold {
        background: linear-gradient(135deg, var(--gold), var(--gold-hover));
        color: #fff !important;
        border: none;
        padding: 14px 30px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        width: 100%;
        display: inline-block;
        text-align: center;
        text-decoration: none !important;
        transition: .25s;
        box-shadow: 0 8px 22px rgba(201, 169, 110, 0.35);
    }
    .btn-book-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(201, 169, 110, 0.5);
    }

    .btn-navy-ticket {
        background: var(--navy);
        color: #fff !important;
        padding: 10px 22px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none !important;
        margin-top: 12px;
    }
    .btn-navy-ticket:hover {
        background: var(--navy-dark);
    }

    /* ===== التنبيهات ===== */
    .alert-custom {
        padding: 16px 22px;
        border-radius: 14px;
        margin-bottom: 26px;
        font-weight: 700;
        font-size: 15px;
    }
    .alert-err {
        background: #fdedec;
        color: #c0392b;
        border: 1px solid #f5b7b1;
    }
    .alert-ok {
        background: #eafaf1;
        color: #1e8449;
        border: 1px solid #a9dfbf;
    }

    @media (max-width: 991px) {
        .pkg-top-grid, .pkg-bottom-grid { grid-template-columns: 1fr; }
        .pkg-img-box { min-height: 260px; }
        .dates-row { grid-template-columns: 1fr; }
    }
</style>
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="pkg-hero">
    <h1>تفاصيل الباقة السياحية والحجز</h1>
    <p>راجع برنامج الرحلة والمميزات، وحدد موعد سفرك لتأكيد حجزك فوراً</p>
</div>

<div class="container pkg-main-wrap">

    <?php if ($error) { ?>
        <div class="alert-custom alert-err"><i class="fa fa-times-circle"></i> <?php echo htmlentities($error); ?></div>
    <?php } elseif ($msg) { ?>
        <div class="alert-custom alert-ok">
            <div><i class="fa fa-check-circle"></i> <?php echo htmlentities($msg); ?></div>
            <?php if ($ticketLinkId > 0) { ?>
                <a href="ticket.php?bid=<?php echo $ticketLinkId; ?>" target="_blank" class="btn-navy-ticket">
                    <i class="fa fa-print"></i> عرض وطباعة التذكرة #BK-<?php echo $ticketLinkId; ?>
                </a>
            <?php } ?>
        </div>
    <?php } ?>

    <?php
    $sql = "SELECT * FROM tbltourpackages WHERE PackageId = :pid";
    $query = $dbh->prepare($sql);
    $query->bindParam(':pid', $pid, PDO::PARAM_INT);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);

    if ($query->rowCount() > 0) {
        foreach ($results as $result) {
    ?>
        <!-- البطاقة الرئيسية للباقة -->
        <div class="pkg-card-box">
            <div class="pkg-top-grid">
                <div class="pkg-img-box">
                    <span class="pkg-code-badge">#PKG-<?php echo htmlentities($result->PackageId); ?></span>
                    <?php
                    $packageImageName = basename((string)$result->PackageImage);
                    $packageImagePath = __DIR__ . '/admin/pacakgeimages/' . $packageImageName;
                    $packageImageUrl = is_file($packageImagePath)
                        ? 'admin/pacakgeimages/' . rawurlencode($packageImageName)
                        : 'images/1.jpg';
                    ?>
                    <img src="<?php echo htmlentities($packageImageUrl); ?>" alt="<?php echo htmlentities($result->PackageName); ?>">
                </div>

                <div class="pkg-info-box">
                    <div>
                        <span class="pkg-type-pill"><i class="fa fa-tag"></i> <?php echo htmlentities($result->PackageType); ?></span>
                        <h2><?php echo htmlentities($result->PackageName); ?></h2>
                        <ul class="pkg-meta-list">
                            <li><i class="fa fa-map-marker"></i> <strong>الوجهة / الموقع:</strong> <?php echo htmlentities($result->PackageLocation); ?></li>
                            <li><i class="fa fa-star"></i> <strong>المميزات المشمولة:</strong> <?php echo htmlentities($result->PackageFetures); ?></li>
                        </ul>
                    </div>

                    <div class="pkg-price-bar">
                        <span>التكلفة الإجمالية للباقة</span>
                        <strong><?php echo htmlentities($result->PackagePrice); ?> ج.س</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- الوصف الكامل ونموذج الحجز -->
        <div class="pkg-bottom-grid">
            <div class="section-card">
                <h3><i class="fa fa-file-text-o" style="color:var(--gold); margin-left:8px;"></i> برنامج وتفاصيل الباقة</h3>
                <div class="pkg-desc-text"><?php echo htmlentities($result->PackageDetails); ?></div>
            </div>

            <div class="section-card">
                <h3><i class="fa fa-calendar-check-o" style="color:var(--gold); margin-left:8px;"></i> احجز مقعدك الآن</h3>
                <form name="book" method="post">
                    <div class="dates-row">
                        <div class="form-group-custom">
                            <label>تاريخ البداية (الوصول)</label>
                            <input class="input-custom" id="datepicker" type="date" name="fromdate" min="<?php echo date('Y-m-d'); ?>" value="<?php echo isset($fromdate) ? htmlentities($fromdate) : ''; ?>" required>
                        </div>
                        <div class="form-group-custom">
                            <label>تاريخ النهاية (المغادرة)</label>
                            <input class="input-custom" id="datepicker1" type="date" name="todate" min="<?php echo isset($fromdate) && $fromdate !== '' ? htmlentities($fromdate) : date('Y-m-d'); ?>" value="<?php echo isset($todate) ? htmlentities($todate) : ''; ?>" required>
                        </div>
                    </div>

                    <div class="form-group-custom">
                        <label>ملاحظات أو طلبات خاصة (اختياري)</label>
                        <textarea class="input-custom" name="comment" id="comment" rows="3" placeholder="مثال: عدد الأفراد، نوع الغرفة، أو موعد الوصول المتوقع..."><?php echo isset($comment) ? htmlentities($comment) : ''; ?></textarea>
                    </div>

                    <?php if (!empty($_SESSION['login'])) { ?>
                        <button type="submit" name="submit2" class="btn-book-gold">تأكيد وإرسال طلب الحجز ←</button>
                    <?php } else { ?>
                        <a href="#" data-toggle="modal" data-target="#myModal4" class="btn-book-gold">سجّل الدخول لإتمام الحجز ←</a>
                    <?php } ?>
                </form>
            </div>
        </div>

    <?php
        }
    } else {
    ?>
        <div class="alert-custom alert-err"><i class="fa fa-exclamation-triangle"></i> لم يتم العثور على تفاصيل هذه الباقة، تأكد من اختيار باقة صحيحة من قائمة الباقات.</div>
    <?php } ?>
</div>

<?php include('includes/footer.php'); ?>
<?php include('includes/signup.php'); ?>
<?php include('includes/signin.php'); ?>
<?php include('includes/write-us.php'); ?>

</body>
</html>