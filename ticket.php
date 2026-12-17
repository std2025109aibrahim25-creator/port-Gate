<?php
session_start();
error_reporting(0);
include('includes/config.php');

if (strlen($_SESSION['login']) == 0) {
    header('location:index.php');
    exit;
}

$bid = isset($_GET['bid']) ? intval($_GET['bid']) : 0;
$uemail = $_SESSION['login'];

$sql = "SELECT tblbooking.BookingId as bookid, tblbooking.FromDate as fromdate, tblbooking.ToDate as todate, 
        tblbooking.Comment as comment, tblbooking.status as status, tblbooking.RegDate as regdate, 
        tblbooking.CancelledBy as cancelby, tbltourpackages.PackageName as pkgname, 
        tbltourpackages.PackageType as pkgtype, tbltourpackages.PackageLocation as pkgloc, 
        tbltourpackages.PackagePrice as pkgprice, tblusers.FullName as fname, tblusers.MobileNumber as mnumber 
        FROM tblbooking 
        JOIN tbltourpackages ON tbltourpackages.PackageId = tblbooking.PackageId 
        JOIN tblusers ON tblusers.EmailId = tblbooking.UserEmail 
        WHERE tblbooking.BookingId = :bid AND tblbooking.UserEmail = :uemail";

$query = $dbh->prepare($sql);
$query->bindParam(':bid', $bid, PDO::PARAM_INT);
$query->bindParam(':uemail', $uemail, PDO::PARAM_STR);
$query->execute();
$ticket = $query->fetch(PDO::FETCH_OBJ);
?>
<!DOCTYPE HTML>
<html lang="ar" dir="rtl">
<head>
<title>تذكرة حجز إلكترونية #BK-<?php echo $bid; ?> | بوابة البورت</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="css/font-awesome.css" rel="stylesheet">

<style>
    :root {
        --navy: #163a5f;
        --navy-dark: #0a1c30;
        --gold: #c9a96e;
        --gold-hover: #b08d52;
        --cream: #f4f1ea;
        --text-dark: #1d2b3a;
    }

    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'Cairo', Tahoma, 'Segoe UI', sans-serif;
        background-color: var(--cream);
        color: var(--text-dark);
        margin: 0;
        padding: 30px 15px;
        direction: rtl;
    }

    .ticket-wrapper {
        max-width: 780px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 18px 50px rgba(10, 28, 48, 0.14);
        border: 2px solid rgba(201, 169, 110, 0.45);
    }

    /* رأس التذكرة */
    .ticket-header {
        background: linear-gradient(135deg, var(--navy-dark), var(--navy));
        color: #fff;
        padding: 28px 34px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        border-bottom: 3px solid var(--gold);
    }

    .ticket-brand {
        display: flex;
        align-items: center;
        gap: 14px;
    }
    .ticket-brand img {
        height: 62px;
        width: auto;
        border-radius: 12px;
        background: #fff;
        padding: 4px;
    }
    .ticket-brand-info h2 {
        margin: 0;
        font-size: 22px;
        font-weight: 900;
        color: #fff;
    }
    .ticket-brand-info span {
        font-size: 13px;
        color: #f3d5a5;
        font-weight: 600;
    }

    .ticket-ref {
        text-align: left;
        background: rgba(255, 255, 255, 0.08);
        padding: 10px 18px;
        border-radius: 14px;
        border: 1px solid rgba(201, 169, 110, 0.4);
    }
    .ticket-ref small {
        display: block;
        color: #cbd5e1;
        font-size: 12px;
    }
    .ticket-ref strong {
        font-size: 20px;
        color: #f3d5a5;
        letter-spacing: 0.5px;
    }

    /* جسم التذكرة */
    .ticket-body {
        padding: 32px 34px;
    }

    .status-strip {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #faf8f4;
        padding: 14px 20px;
        border-radius: 14px;
        margin-bottom: 26px;
        border: 1px dashed #cbd5e1;
        flex-wrap: wrap;
        gap: 10px;
    }

    .badge-st {
        padding: 6px 16px;
        border-radius: 20px;
        font-weight: 800;
        font-size: 13.5px;
    }
    .st-pending { background: #fef9e7; color: #b7950b; border: 1px solid #f9e79f; }
    .st-confirmed { background: #eafaf1; color: #1e8449; border: 1px solid #a9dfbf; }
    .st-cancelled { background: #fdedec; color: #c0392b; border: 1px solid #f5b7b1; }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 26px;
    }

    .info-box {
        background: #fcfcfd;
        padding: 14px 16px;
        border-radius: 12px;
        border: 1px solid #edf2f7;
    }
    .info-box label {
        display: block;
        font-size: 12.5px;
        color: #64748b;
        margin-bottom: 4px;
        font-weight: 700;
    }
    .info-box span {
        font-size: 15.5px;
        font-weight: 800;
        color: var(--navy);
    }

    /* خط القطع المنقط */
    .perforated-line {
        border-top: 2px dashed #cbd5e1;
        margin: 24px -34px;
        position: relative;
    }

    /* تذييل التذكرة */
    .ticket-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding-top: 8px;
    }
    .contact-note {
        font-size: 13px;
        color: #475569;
        line-height: 1.6;
    }

    .qr-stamp {
        border: 2px solid var(--navy);
        color: var(--navy);
        padding: 10px 16px;
        border-radius: 12px;
        text-align: center;
        font-weight: 900;
        font-size: 13px;
        background: rgba(201, 169, 110, 0.12);
    }

    /* أزرار التحكم (تختفي عند الطباعة) */
    .actions-bar {
        max-width: 780px;
        margin: 22px auto 0;
        display: flex;
        justify-content: center;
        gap: 14px;
        flex-wrap: wrap;
    }
    .btn-print {
        background: linear-gradient(135deg, var(--gold), var(--gold-hover));
        color: #fff;
        border: none;
        padding: 13px 28px;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 8px 20px rgba(201, 169, 110, 0.35);
    }
    .btn-back {
        background: var(--navy);
        color: #fff;
        text-decoration: none;
        padding: 13px 24px;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    @media print {
        body {
            background: #fff;
            padding: 0;
        }
        .ticket-wrapper {
            box-shadow: none;
            border: 2px solid #163a5f;
        }
        .actions-bar {
            display: none !important;
        }
    }
</style>
</head>
<body>

<?php if ($ticket) { ?>
<div class="ticket-wrapper">
    <!-- الترويسة -->
    <div class="ticket-header">
        <div class="ticket-brand">
            <?php 
            $logoSrc = '';
            if (file_exists('images/logo.png')) { $logoSrc = 'images/logo.png'; }
            elseif (file_exists('images/logo.jpg')) { $logoSrc = 'images/logo.jpg'; }
            elseif (file_exists('images/logo.jpeg')) { $logoSrc = 'images/logo.jpeg'; }
            if ($logoSrc != '') { ?>
                <img src="<?php echo $logoSrc; ?>" alt="بوابة البورت">
            <?php } ?>
            <div class="ticket-brand-info">
                <h2>بوابة البورت للسياحة والسفر</h2>
                <span>تذكرة حجز إلكترونية معتمدة • البحر الأحمر</span>
            </div>
        </div>

        <div class="ticket-ref">
            <small>رقم مرجع الحجز</small>
            <strong>#BK-<?php echo htmlentities($ticket->bookid); ?></strong>
        </div>
    </div>

    <!-- تفاصيل التذكرة -->
    <div class="ticket-body">
        <div class="status-strip">
            <div>
                <strong>تاريخ إصدار الطلب:</strong> <?php echo htmlentities($ticket->regdate); ?>
            </div>
            <div>
                <?php
                if ($ticket->status == 0) {
                    echo '<span class="badge-st st-pending"><i class="fa fa-clock-o"></i> قيد المراجعة والتأكيد</span>';
                } elseif ($ticket->status == 1) {
                    echo '<span class="badge-st st-confirmed"><i class="fa fa-check-circle"></i> حجز مؤكد ومعتمد</span>';
                } elseif ($ticket->status == 2) {
                    echo '<span class="badge-st st-cancelled"><i class="fa fa-times-circle"></i> حجز ملغي</span>';
                }
                ?>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-box">
                <label>اسم المسافر / العميل</label>
                <span><?php echo htmlentities($ticket->fname); ?></span>
            </div>
            <div class="info-box">
                <label>رقم الهاتف</label>
                <span><?php echo htmlentities($ticket->mnumber); ?></span>
            </div>
            <div class="info-box">
                <label>البريد الإلكتروني</label>
                <span><?php echo htmlentities($uemail); ?></span>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-box" style="grid-column: 1 / -1; background: #f8fafc; border-color: rgba(201, 169, 110, 0.4);">
                <label>الباقة السياحية المحجوزة</label>
                <span style="font-size: 18px;"><?php echo htmlentities($ticket->pkgname); ?> (<?php echo htmlentities($ticket->pkgtype); ?>)</span>
            </div>
            <div class="info-box">
                <label>الوجهة السياحية</label>
                <span><i class="fa fa-map-marker" style="color:var(--gold);"></i> <?php echo htmlentities($ticket->pkgloc); ?></span>
            </div>
            <div class="info-box">
                <label>تاريخ بدء الرحلة</label>
                <span><?php echo htmlentities($ticket->fromdate); ?></span>
            </div>
            <div class="info-box">
                <label>تاريخ العودة / الانتهاء</label>
                <span><?php echo htmlentities($ticket->todate); ?></span>
            </div>
            <div class="info-box">
                <label>إجمالي التكلفة</label>
                <span style="color: #1e8449; font-size: 17px;"><?php echo htmlentities($ticket->pkgprice); ?> ج.س</span>
            </div>
        </div>

        <?php if (!empty($ticket->comment)) { ?>
        <div class="info-box" style="margin-bottom: 10px;">
            <label>ملاحظات إضافية</label>
            <span style="font-weight: 600; font-size: 14px;"><?php echo htmlentities($ticket->comment); ?></span>
        </div>
        <?php } ?>

        <div class="perforated-line"></div>

        <div class="ticket-footer">
            <div class="contact-note">
                <strong>بوابة البورت للسياحة والسفر – بورتسودان</strong><br>
                للاستفسار أو تعديل موعد الرحلة يرجى التواصل عبر الهاتف / واتساب: <strong>0964310440</strong>
            </div>
            <div class="qr-stamp">
                <i class="fa fa-certificate" style="color:var(--gold); font-size:18px;"></i><br>
                معتمد إلكترونياً<br>
                BK-<?php echo htmlentities($ticket->bookid); ?>
            </div>
        </div>
    </div>
</div>

<div class="actions-bar">
    <button onclick="window.print()" class="btn-print"><i class="fa fa-print"></i> طباعة التذكرة / حفظ PDF</button>
    <a href="tour-history.php" class="btn-back"><i class="fa fa-arrow-right"></i> العودة لسجل رحلاتي</a>
</div>

<?php } else { ?>
<div style="max-width:500px; margin:60px auto; background:#fff; padding:35px; border-radius:18px; text-align:center;">
    <h3 style="color:var(--navy);">لم يتم العثور على التذكرة المطلوبة</h3>
    <p style="color:#64748b;">تأكد من رقم الحجز أو عد إلى سجل رحلاتك.</p>
    <a href="tour-history.php" class="btn-back">العودة لسجل رحلاتي</a>
</div>
<?php } ?>

</body>
</html>