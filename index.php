<?php
session_start();
error_reporting(0);
include('includes/config.php');
?>
<!DOCTYPE HTML>
<html lang="ar" dir="rtl">
<head>
<title>بوابة البورت للسياحة والسفر | اكتشف سحر البحر الأحمر</title>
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
        --navy-soft: #1f4d7a;
        --gold: #c9a96e;
        --gold-light: #f3d5a5;
        --gold-hover: #b08d52;
        --cream: #faf8f4;
        --text-dark: #1d2b3a;
        --text-muted: #6c7a89;
        --shadow-sm: 0 4px 14px rgba(14, 39, 66, 0.06);
        --shadow-md: 0 14px 40px rgba(14, 39, 66, 0.12);
        --shadow-lg: 0 24px 60px rgba(14, 39, 66, 0.22);
        --radius: 22px;
    }

    *, *::before, *::after { box-sizing: border-box; }

    html, body {
        margin: 0;
        padding: 0;
        overflow-x: hidden;
        font-family: 'Cairo', Tahoma, 'Segoe UI', sans-serif !important;
        background-color: var(--cream) !important;
        color: var(--text-dark) !important;
        direction: rtl;
        text-align: right;
        scroll-behavior: smooth;
    }

    /* ===== الواجهة الرئيسية ===== */
    .hero-section {
        background:
            radial-gradient(circle at 80% 20%, rgba(201,169,110,.25), transparent 45%),
            linear-gradient(135deg, rgba(10, 28, 48, 0.82), rgba(22, 58, 95, 0.65)),
            url('images/6.jpg') center center / cover no-repeat;
        background-attachment: fixed;
        width: 100vw;
        min-height: 92vh;
        margin-left: calc(-50vw + 50%);
        margin-right: calc(-50vw + 50%);
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 110px 20px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }
    .hero-section::after {
        content: "";
        position: absolute;
        bottom: -1px; left: 0; right: 0;
        height: 110px;
        background: linear-gradient(to top, var(--cream), transparent);
        pointer-events: none;
    }
    .hero-center-box { max-width: 840px; margin: 0 auto; position: relative; z-index: 2; }
    .hero-tag {
        color: var(--gold-light);
        font-weight: 700;
        font-size: 14px;
        margin-bottom: 20px;
        display: inline-block;
        background: rgba(201,169,110,.15);
        padding: 8px 22px;
        border-radius: 40px;
        border: 1px solid rgba(243,213,165,.4);
    }
    .hero-center-box h1 {
        font-size: 52px;
        font-weight: 900;
        line-height: 1.3;
        margin: 0 0 22px;
        text-shadow: 0 6px 30px rgba(0,0,0,.45);
    }
    .hero-center-box p {
        font-size: 18px;
        color: #e6eef6;
        line-height: 1.9;
        margin: 0 auto 38px;
        max-width: 680px;
    }

    /* ===== الأزرار ===== */
    .btn-gold {
        background: linear-gradient(135deg, var(--gold), var(--gold-hover));
        color: #fff !important;
        padding: 14px 34px;
        border-radius: 14px;
        font-weight: 700;
        font-size: 16px;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: transform .3s, box-shadow .3s;
        box-shadow: 0 10px 26px rgba(201,169,110,.4);
        border: 0;
    }
    .btn-gold:hover { transform: translateY(-3px); box-shadow: 0 16px 34px rgba(201,169,110,.55); }
    .btn-outline-light {
        background: rgba(255,255,255,.08);
        color: #fff !important;
        border: 1px solid rgba(255,255,255,.55);
        padding: 14px 34px;
        border-radius: 14px;
        font-weight: 700;
        font-size: 16px;
        text-decoration: none !important;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: .3s;
        margin-right: 12px;
    }
    .btn-outline-light:hover { background: #fff; color: var(--navy) !important; transform: translateY(-3px); }

    /* ===== الأقسام ===== */
    .section-pad { padding: 75px 0; }
    .section-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 40px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .section-head h2 {
        font-size: 32px;
        font-weight: 900;
        color: var(--navy);
        margin: 0;
        position: relative;
        padding-bottom: 12px;
    }
    .section-head h2::after {
        content: "";
        position: absolute;
        right: 0; bottom: 0;
        width: 56px; height: 4px;
        border-radius: 4px;
        background: linear-gradient(90deg, var(--gold), var(--gold-light));
    }
    .section-head p { color: var(--text-muted); margin: 0; font-size: 15px; }
    .section-link { color: var(--navy); font-weight: 700; text-decoration: none; }
    .section-link:hover { color: var(--gold); }

    /* ===== الخدمات ===== */
    .services-box {
        background: #fff;
        border: 1px solid rgba(22,58,95,.06);
        border-radius: var(--radius);
        padding: 40px 26px;
        box-shadow: var(--shadow-md);
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        text-align: center;
    }
    .service-item { padding: 20px 12px; border-radius: 16px; transition: .3s; }
    .service-item:hover { background: var(--cream); transform: translateY(-5px); }
    .service-item i {
        width: 64px; height: 64px; line-height: 64px; font-size: 25px;
        border-radius: 50%;
        background: rgba(22,58,95,.08);
        color: var(--navy);
        margin-bottom: 14px;
        display: inline-block;
    }
    .service-item h4 { font-size: 16px; font-weight: 700; color: var(--text-dark); margin: 0; }

    /* ===== بطاقات الباقات ===== */
    .packages-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 28px; }
    .pkg-card {
        position: relative;
        height: 360px;
        border-radius: var(--radius);
        overflow: hidden;
        box-shadow: var(--shadow-md);
        transition: transform .4s, box-shadow .4s;
    }
    .pkg-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-lg); }
    .pkg-card img { width: 100%; height: 100%; object-fit: cover; transition: transform .7s ease; }
    .pkg-card:hover img { transform: scale(1.08); }
    .pkg-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(10,28,48,.95) 12%, rgba(10,28,48,.35) 60%, transparent 100%);
        padding: 28px;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        color: #fff;
    }
    .pkg-badge {
        display: inline-block;
        align-self: flex-start;
        background: rgba(201,169,110,.25);
        border: 1px solid rgba(243,213,165,.45);
        color: var(--gold-light);
        font-size: 12px;
        font-weight: 700;
        padding: 4px 14px;
        border-radius: 30px;
        margin-bottom: 10px;
    }
    .pkg-overlay h3 { margin: 0 0 6px; font-size: 23px; font-weight: 800; color: #fff; }
    .pkg-meta { font-size: 14px; color: #d9e6f2; margin-bottom: 16px; }
    .pkg-footer { display: flex; justify-content: space-between; align-items: center; gap: 10px; }
    .pkg-price { font-size: 18px; font-weight: 800; color: var(--gold-light); }
    .pkg-footer .btn-gold { padding: 9px 18px; font-size: 13px; border-radius: 10px; box-shadow: none; }

    /* ===== معرض الصور ===== */
    .gallery-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
    .gallery-item { height: 230px; border-radius: 18px; overflow: hidden; box-shadow: var(--shadow-sm); }
    .gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform .6s ease; }
    .gallery-item:hover img { transform: scale(1.08); }

    /* ===== شريط القيم ===== */
    .values-strip {
        background: linear-gradient(135deg, var(--navy-dark), var(--navy));
        color: #fff;
        padding: 70px 0;
        text-align: center;
    }
    .values-strip h2 { font-size: 30px; font-weight: 800; margin: 0 0 42px; color: #fff; }
    .values-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 28px; }
    .value-item {
        padding: 32px 24px;
        border-radius: var(--radius);
        background: rgba(255,255,255,.06);
        border: 1px solid rgba(255,255,255,.1);
    }
    .value-icon {
        width: 66px; height: 66px; border-radius: 50%;
        background: rgba(201,169,110,.15);
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 24px; color: var(--gold-light); margin-bottom: 16px;
    }
    .value-item h4 { font-size: 19px; font-weight: 700; color: #fff; margin: 0 0 10px; }
    .value-item p { font-size: 14px; color: #cbd5e1; margin: 0; line-height: 1.8; }

    @media (max-width: 991px) {
        .services-box, .gallery-grid { grid-template-columns: repeat(2, 1fr); }
        .packages-grid, .values-grid { grid-template-columns: 1fr; }
        .hero-center-box h1 { font-size: 36px; }
    }

    @media (max-width: 575px) {
        .hero-section {
            min-height: 82vh;
            padding: 90px 18px 100px;
            background-attachment: scroll;
        }
        .hero-tag { font-size: 12px; padding: 7px 14px; }
        .hero-center-box h1 { font-size: 30px; line-height: 1.45; }
        .hero-center-box p { font-size: 15px; line-height: 1.8; }
        .hero-center-box div { display: flex; flex-direction: column; align-items: stretch; gap: 10px; }
        .hero-stats { grid-template-columns: repeat(3, 1fr); gap: 6px; margin-top: 24px; }
        .hero-stat { padding: 10px 5px; border-radius: 12px; }
        .hero-stat strong { font-size: 16px; }
        .hero-stat span { font-size: 10.5px; line-height: 1.5; }
        .btn-gold, .btn-outline-light { width: 100%; justify-content: center; margin: 0; }
        .container { padding-right: 18px; padding-left: 18px; }
        .section-pad { padding: 55px 0; }
        .section-head { align-items: flex-start; margin-bottom: 28px; }
        .section-head h2 { font-size: 26px; }
        .section-head p { width: 100%; }
        .services-box { grid-template-columns: repeat(2, 1fr); gap: 8px; padding: 18px 10px; }
        .service-item { padding: 14px 6px; }
        .service-item i { width: 54px; height: 54px; line-height: 54px; }
        .service-item h4 { font-size: 13.5px; line-height: 1.6; }
        .pkg-card { height: 330px; }
        .pkg-overlay { padding: 22px 18px; }
        .pkg-overlay h3 { font-size: 20px; }
        .pkg-footer { flex-wrap: wrap; }
        .pkg-footer .btn-gold { flex: 1 1 100%; justify-content: center; }
        .gallery-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
        .gallery-item { height: 150px; border-radius: 14px; }
        .values-strip { padding: 55px 0; }
        .values-strip h2 { font-size: 26px; }
        .value-item { padding: 26px 18px; }
    }

    .hero-tag,
    .hero-center-box h1,
    .hero-center-box p,
    .hero-center-box div {
        animation: heroEnter .8s ease both;
    }
    .hero-center-box h1 { animation-delay: .08s; }
    .hero-center-box p { animation-delay: .16s; }
    .hero-center-box div { animation-delay: .24s; }
    .hero-stats {
        max-width: 620px;
        margin: 34px auto 0;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }
    .hero-stat {
        background: rgba(255, 255, 255, 0.11);
        border: 1px solid rgba(255, 255, 255, 0.24);
        border-radius: 16px;
        padding: 15px 12px;
        backdrop-filter: blur(8px);
    }
    .hero-stat strong {
        display: block;
        color: var(--gold-light);
        font-size: 22px;
        line-height: 1.2;
    }
    .hero-stat span {
        display: block;
        margin-top: 4px;
        color: #edf5fb;
        font-size: 13px;
    }
    .reveal-on-scroll {
        opacity: 0;
        transform: translateY(22px);
        transition: opacity .65s ease, transform .65s ease;
    }
    .reveal-on-scroll.is-visible {
        opacity: 1;
        transform: translateY(0);
    }
    @keyframes heroEnter {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
        }
    }
</style>
</head>
<body>

<?php include('includes/header.php'); ?>

<!-- 1. الواجهة الرئيسية -->
<section class="hero-section">
    <div class="hero-center-box">
        <span class="hero-tag">✦ بورتسودان • سواكن • البحر الأحمر ✦</span>
        <h1>اكتشف سحر البحر الأحمر<br>بأسلوب يليق برحلتك</h1>
        <p>منصة <strong>بوابة البورت للسياحة والسفر</strong> تجمع لك أرقى المنتجعات، والرحلات البحرية في جزيرة سنقنيب، وتاريخ سواكن العريق في تجربة حجز سريعة وموثوقة.</p>
        <div>
            <a href="package-list.php" class="btn-gold">استكشف الباقات السياحية ←</a>
            <a href="page.php?type=aboutus" class="btn-outline-light">تعرّف علينا</a>
        </div>
        <div class="hero-stats">
            <div class="hero-stat">
                <strong>وجهات ساحلية</strong>
                <span>بورتسودان وسواكن</span>
            </div>
            <div class="hero-stat">
                <strong>حجز إلكتروني</strong>
                <span>خطوات سهلة وآمنة</span>
            </div>
            <div class="hero-stat">
                <strong>دعم متواصل</strong>
                <span>مساعدة أثناء الرحلة</span>
            </div>
        </div>
    </div>
</section>

<!-- 2. خدماتنا -->
<div class="container" style="margin-top: -35px; position: relative; z-index: 5;">
    <div class="services-box reveal-on-scroll">
        <div class="service-item">
            <i class="fa fa-ship"></i>
            <h4>رحلات بحرية وغوص</h4>
        </div>
        <div class="service-item">
            <i class="fa fa-building-o"></i>
            <h4>فنادق ومنتجعات فاخرة</h4>
        </div>
        <div class="service-item">
            <i class="fa fa-ticket"></i>
            <h4>تذكرة إلكترونية فورية</h4>
        </div>
        <div class="service-item">
            <i class="fa fa-headphones"></i>
            <h4>مرافقة ودعم 24/7</h4>
        </div>
    </div>
</div>

<!-- 3. أحدث الباقات السياحية -->
<section class="section-pad">
    <div class="container">
        <div class="section-head">
            <div>
                <h2>اشهر الوجهات والعروض</h2>
                <p>اختر وجهتك القادمة واحجز مقعدك بكل سهولة</p>
            </div>
            <a href="package-list.php" class="section-link">عرض جميع الباقات ←</a>
        </div>

        <div class="packages-grid reveal-on-scroll">
            <?php
            $sql = "SELECT * FROM tbltourpackages ORDER BY rand() LIMIT 4";
            $query = $dbh->prepare($sql);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);
            if ($query->rowCount() > 0) {
                foreach ($results as $result) {
            ?>
            <div class="pkg-card">
                <?php
                $packageImageName = basename((string)$result->PackageImage);
                $packageImagePath = __DIR__ . '/admin/pacakgeimages/' . $packageImageName;
                $packageImageUrl = is_file($packageImagePath)
                    ? 'admin/pacakgeimages/' . rawurlencode($packageImageName)
                    : 'images/1.jpg';
                ?>
                <img src="<?php echo htmlentities($packageImageUrl); ?>" alt="<?php echo htmlentities($result->PackageName); ?>" loading="lazy">
                <div class="pkg-overlay">
                    <span class="pkg-badge"><?php echo htmlentities($result->PackageType); ?></span>
                    <h3><?php echo htmlentities($result->PackageName); ?></h3>
                    <div class="pkg-meta"><i class="fa fa-map-marker"></i> <?php echo htmlentities($result->PackageLocation); ?></div>
                    <div class="pkg-footer">
                        <span class="pkg-price"><?php echo htmlentities($result->PackagePrice); ?> ج.س</span>
                        <a href="package-details.php?pkgid=<?php echo htmlentities($result->PackageId); ?>" class="btn-gold">التفاصيل والحجز</a>
                    </div>
                </div>
            </div>
            <?php } } ?>
        </div>
    </div>
</section>

<!-- 4. معرض صور البحر الأحمر -->
<section class="section-pad" style="padding-top: 10px;">
    <div class="container">
        <div class="section-head">
            <div>
                <h2>لقطات من وجهاتنا</h2>
                <p>جمال الطبيعة والتراث في ولاية البحر الأحمر</p>
            </div>
        </div>
        <div class="gallery-grid reveal-on-scroll">
            <div class="gallery-item"><img src="images/h1.jpg" alt="بورتسودان" loading="lazy"></div>
            <div class="gallery-item"><img src="images/h2.jpg" alt="البحر الأحمر" loading="lazy"></div>
            <div class="gallery-item"><img src="images/h3.jpg" alt="سواكن" loading="lazy"></div>
            <div class="gallery-item"><img src="images/h4.jpg" alt="منتجعات" loading="lazy"></div>
        </div>
    </div>
</section>

<!-- 5. لماذا بوابة البورت -->
<section class="values-strip">
    <div class="container">
        <h2>لماذا تختار بوابة البورت؟</h2>
        <div class="values-grid reveal-on-scroll">
            <div class="value-item">
                <div class="value-icon"><i class="fa fa-shield"></i></div>
                <h4>حجز مضمون وواضح</h4>
                <p>لا رسوم خفية، تفاصيل كاملة لكل رحلة، وتأكيد فوري لحجزك.</p>
            </div>
            <div class="value-item">
                <div class="value-icon"><i class="fa fa-star"></i></div>
                <h4>خبرة محلية أصيلة</h4>
                <p>فريق سوداني متخصص يعرف أجمل الوجهات وأفضل الفنادق في بورتسودان.</p>
            </div>
            <div class="value-item">
                <div class="value-icon"><i class="fa fa-print"></i></div>
                <h4>تذكرة جاهزة للطباعة</h4>
                <p>بمجرد تأكيد الحجز تحصل على تذكرة رسمية برقم حجزك جاهزة للطباعة.</p>
            </div>
        </div>
    </div>
</section>

<?php include('includes/footer.php'); ?>
<?php include('includes/signup.php'); ?>
<?php include('includes/signin.php'); ?>
<?php include('includes/write-us.php'); ?>

<script>
(function () {
    var items = document.querySelectorAll('.reveal-on-scroll');
    if (!('IntersectionObserver' in window)) {
        items.forEach(function (item) { item.classList.add('is-visible'); });
        return;
    }
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    items.forEach(function (item) { observer.observe(item); });
})();
</script>

</body>
</html>