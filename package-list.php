<?php
session_start();
error_reporting(0);
include('includes/config.php');
?>
<!DOCTYPE HTML>
<html lang="ar" dir="rtl">
<head>
<title>الباقات السياحية | بوابة البورت للسياحة والسفر</title>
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
        --text-muted: #64748b;
    }

    body {
        font-family: 'Cairo', Tahoma, 'Segoe UI', sans-serif !important;
        background-color: var(--cream) !important;
        color: var(--text-dark) !important;
        direction: rtl;
        text-align: right;
    }

    /* ===== ترويسة الصفحة ===== */
    .pkglist-hero {
        background: linear-gradient(135deg, var(--navy-dark), var(--navy));
        color: #fff;
        padding: 55px 20px 65px;
        text-align: center;
    }
    .pkglist-hero h1 {
        font-size: 34px;
        font-weight: 900;
        margin: 0 0 10px;
        color: #fff;
    }
    .pkglist-hero p {
        color: #d9e6f2;
        font-size: 16px;
        margin: 0;
    }

    /* ===== شريط البحث والفلترة الفورية ===== */
    .filter-bar-wrap {
        max-width: 780px;
        margin: -30px auto 40px;
        padding: 0 15px;
        position: relative;
        z-index: 10;
    }
    .filter-box {
        background: #fff;
        border-radius: 18px;
        padding: 14px 20px;
        box-shadow: 0 12px 35px rgba(10, 28, 48, 0.12);
        border: 1px solid rgba(201, 169, 110, 0.35);
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .filter-box i {
        color: var(--gold);
        font-size: 20px;
    }
    .filter-input {
        border: none;
        outline: none;
        width: 100%;
        font-size: 15.5px;
        color: var(--text-dark);
        background: transparent;
    }

    /* ===== شبكة الباقات ===== */
    .packages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(330px, 1fr));
        gap: 28px;
        margin-bottom: 80px;
    }

    .pkg-item-card {
        background: #fff;
        border-radius: 22px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(14, 39, 66, 0.07);
        border: 1px solid rgba(22, 58, 95, 0.06);
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .pkg-item-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 42px rgba(14, 39, 66, 0.14);
    }

    .pkg-thumb {
        position: relative;
        height: 220px;
        background: var(--navy-dark);
        overflow: hidden;
    }
    .pkg-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .pkg-item-card:hover .pkg-thumb img {
        transform: scale(1.06);
    }
    .pkg-badge-type {
        position: absolute;
        top: 14px;
        right: 14px;
        background: rgba(10, 28, 48, 0.88);
        color: #f3d5a5;
        border: 1px solid rgba(201, 169, 110, 0.45);
        padding: 5px 14px;
        border-radius: 25px;
        font-size: 12.5px;
        font-weight: 700;
    }

    .pkg-body {
        padding: 24px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        justify-content: space-between;
    }
    .pkg-title {
        font-size: 20px;
        font-weight: 800;
        color: var(--navy);
        margin: 0 0 10px;
        line-height: 1.4;
    }
    .pkg-loc {
        font-size: 14px;
        color: var(--text-muted);
        margin-bottom: 10px;
        font-weight: 600;
    }
    .pkg-loc i {
        color: var(--gold);
        margin-left: 6px;
    }
    .pkg-feat {
        font-size: 13.5px;
        color: #475569;
        line-height: 1.6;
        margin-bottom: 20px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .pkg-footer {
        padding-top: 16px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }
    .pkg-price-wrap span {
        display: block;
        font-size: 12px;
        color: var(--text-muted);
    }
    .pkg-price-wrap strong {
        font-size: 20px;
        font-weight: 900;
        color: var(--navy);
    }

    .btn-details-gold {
        background: linear-gradient(135deg, var(--gold), var(--gold-hover));
        color: #fff !important;
        padding: 10px 20px;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none !important;
        transition: 0.25s;
        box-shadow: 0 6px 16px rgba(201, 169, 110, 0.3);
    }
    .btn-details-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(201, 169, 110, 0.45);
    }

    @media (max-width: 575px) {
        .pkglist-hero { padding: 45px 18px 60px; }
        .pkglist-hero h1 { font-size: 27px; }
        .pkglist-hero p { font-size: 14px; line-height: 1.8; }
        .filter-bar-wrap { margin-top: -24px; padding: 0 18px; }
        .filter-box { padding: 12px 14px; }
        .packages-grid { grid-template-columns: 1fr; gap: 20px; margin-bottom: 55px; }
        .pkg-thumb { height: 210px; }
        .pkg-body { padding: 20px; }
        .pkg-title { font-size: 18px; }
        .pkg-footer { align-items: stretch; }
        .pkg-footer .btn-details-gold { text-align: center; }
    }
</style>
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="pkglist-hero">
    <h1>الباقات والبرامج السياحية</h1>
    <p>اكتشف أجمل الوجهات في بورتسودان، سواكن، جزيرة سنقنيب، وجبل مرة</p>
</div>

<!-- شريط البحث الفوري -->
<div class="filter-bar-wrap">
    <div class="filter-box">
        <i class="fa fa-search"></i>
        <input type="text" id="pkgSearchInput" class="filter-input" placeholder="ابحث باسم الباقة، الوجهة (مثل: سواكن، جبل مرة)، أو نوع الرحلة..." onkeyup="filterPackages()">
    </div>
</div>

<div class="container">
    <div class="packages-grid" id="packagesGrid">
        <?php
        $sql = "SELECT * FROM tbltourpackages ORDER BY PackageId DESC";
        $query = $dbh->prepare($sql);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);

        if ($query->rowCount() > 0) {
            foreach ($results as $result) {
        ?>
        <div class="pkg-item-card" data-search="<?php echo htmlentities(mb_strtolower($result->PackageName . ' ' . $result->PackageLocation . ' ' . $result->PackageType, 'UTF-8')); ?>">
            <div class="pkg-thumb">
                <span class="pkg-badge-type"><?php echo htmlentities($result->PackageType); ?></span>
                <?php
                $packageImageName = basename((string)$result->PackageImage);
                $packageImagePath = __DIR__ . '/admin/pacakgeimages/' . $packageImageName;
                $packageImageUrl = is_file($packageImagePath)
                    ? 'admin/pacakgeimages/' . rawurlencode($packageImageName)
                    : 'images/1.jpg';
                ?>
                <img src="<?php echo htmlentities($packageImageUrl); ?>" alt="<?php echo htmlentities($result->PackageName); ?>" loading="lazy">
            </div>

            <div class="pkg-body">
                <div>
                    <h3 class="pkg-title"><?php echo htmlentities($result->PackageName); ?></h3>
                    <div class="pkg-loc"><i class="fa fa-map-marker"></i> <?php echo htmlentities($result->PackageLocation); ?></div>
                    <p class="pkg-feat"><strong>المميزات:</strong> <?php echo htmlentities($result->PackageFetures); ?></p>
                </div>

                <div class="pkg-footer">
                    <div class="pkg-price-wrap">
                        <span>السعر للفرد / الباقة</span>
                        <strong><?php echo htmlentities($result->PackagePrice); ?> ج.س</strong>
                    </div>
                    <a href="package-details.php?pkgid=<?php echo htmlentities($result->PackageId); ?>" class="btn-details-gold">التفاصيل والحجز ←</a>
                </div>
            </div>
        </div>
        <?php } } else { ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; background: #fff; border-radius: 18px;">
                لا توجد باقات سياحية مضافة حالياً.
            </div>
        <?php } ?>
    </div>
</div>

<script>
function filterPackages() {
    var input = document.getElementById('pkgSearchInput').value.toLowerCase().trim();
    var cards = document.querySelectorAll('#packagesGrid .pkg-item-card');
    cards.forEach(function(card) {
        var text = card.getAttribute('data-search');
        card.style.display = text.includes(input) ? 'flex' : 'none';
    });
}
</script>

<?php include('includes/footer.php'); ?>
<?php include('includes/signup.php'); ?>
<?php include('includes/signin.php'); ?>
<?php include('includes/write-us.php'); ?>

</body>
</html>