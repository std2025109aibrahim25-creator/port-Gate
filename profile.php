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

if (isset($_POST['submit6'])) {
    $name = $_POST['name'];
    $mobileno = $_POST['mobileno'];
    $email = $_SESSION['login'];

    $sql = "UPDATE tblusers SET FullName=:name, MobileNumber=:mobileno WHERE EmailId=:email";
    $query = $dbh->prepare($sql);
    $query->bindParam(':name', $name, PDO::PARAM_STR);
    $query->bindParam(':mobileno', $mobileno, PDO::PARAM_STR);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->execute();
    $msg = "تم تحديث بيانات حسابك بنجاح!";
}
?>
<!DOCTYPE HTML>
<html lang="ar" dir="rtl">
<head>
<title>حسابي الشخصي | بوابة البورت للسياحة والسفر</title>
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

    .profile-hero {
        background: linear-gradient(135deg, var(--navy-dark), var(--navy));
        color: #fff;
        padding: 50px 20px;
        text-align: center;
    }
    .profile-hero h1 {
        font-size: 32px;
        font-weight: 900;
        margin: 0 0 8px;
        color: #fff;
    }
    .profile-hero p {
        color: #d9e6f2;
        font-size: 15px;
        margin: 0;
    }

    .profile-card {
        max-width: 620px;
        margin: 45px auto 75px;
        background: #fff;
        padding: 40px 36px;
        border-radius: 22px;
        box-shadow: 0 14px 40px rgba(14, 39, 66, 0.08);
        border: 1px solid rgba(22, 58, 95, 0.06);
    }

    .form-group-custom {
        margin-bottom: 20px;
    }
    .form-group-custom label {
        display: block;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 8px;
        font-size: 15px;
    }
    .input-custom {
        width: 100%;
        padding: 13px 16px;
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
    .input-readonly {
        background: #f1f5f9;
        color: #64748b;
        cursor: not-allowed;
    }

    .meta-dates {
        background: var(--cream);
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 24px;
        font-size: 13.5px;
        color: #475569;
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
    }

    .btn-save-gold {
        background: linear-gradient(135deg, var(--gold), var(--gold-hover));
        color: #fff;
        border: none;
        padding: 14px 32px;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        width: 100%;
        transition: .25s;
        box-shadow: 0 8px 22px rgba(201, 169, 110, 0.35);
    }
    .btn-save-gold:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(201, 169, 110, 0.5);
    }

    .alert-box {
        padding: 14px 20px;
        border-radius: 12px;
        margin-bottom: 22px;
        font-weight: 700;
        font-size: 14.5px;
    }
    .alert-ok { background: #eafaf1; color: #1e8449; border: 1px solid #a9dfbf; }
    .alert-err { background: #fdedec; color: #c0392b; border: 1px solid #f5b7b1; }
</style>
</head>
<body>

<?php include('includes/header.php'); ?>

<div class="profile-hero">
    <h1>حسابي الشخصي</h1>
    <p>عرض وتحديث بياناتك الشخصية المسجلة في بوابة البورت</p>
</div>

<div class="container">
    <div class="profile-card">
        <?php if ($error) { ?>
            <div class="alert-box alert-err"><i class="fa fa-times-circle"></i> <?php echo htmlentities($error); ?></div>
        <?php } elseif ($msg) { ?>
            <div class="alert-box alert-ok"><i class="fa fa-check-circle"></i> <?php echo htmlentities($msg); ?></div>
        <?php } ?>

        <?php
        $useremail = $_SESSION['login'];
        $sql = "SELECT * FROM tblusers WHERE EmailId=:useremail";
        $query = $dbh->prepare($sql);
        $query->bindParam(':useremail', $useremail, PDO::PARAM_STR);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);

        if ($query->rowCount() > 0) {
            foreach ($results as $result) {
        ?>
        <form name="chngpwd" method="post">
            <div class="form-group-custom">
                <label>الاسم الكامل</label>
                <input type="text" name="name" value="<?php echo htmlentities($result->FullName); ?>" class="input-custom" required>
            </div>

            <div class="form-group-custom">
                <label>رقم الهاتف</label>
                <input type="text" name="mobileno" maxlength="15" value="<?php echo htmlentities($result->MobileNumber); ?>" class="input-custom" required>
            </div>

            <div class="form-group-custom">
                <label>البريد الإلكتروني (معرّف الدخول)</label>
                <input type="email" name="email" value="<?php echo htmlentities($result->EmailId); ?>" class="input-custom input-readonly" readonly>
            </div>

            <div class="meta-dates">
                <span><i class="fa fa-calendar" style="color:var(--gold); margin-left:5px;"></i> <strong>تاريخ التسجيل:</strong> <?php echo htmlentities($result->RegDate); ?></span>
                <?php if (!empty($result->UpdationDate)) { ?>
                    <span><i class="fa fa-clock-o" style="color:var(--gold); margin-left:5px;"></i> <strong>آخر تحديث:</strong> <?php echo htmlentities($result->UpdationDate); ?></span>
                <?php } ?>
            </div>

            <button type="submit" name="submit6" class="btn-save-gold">حفظ التعديلات ←</button>
        </form>
        <?php } } ?>
    </div>
</div>

<?php include('includes/footer.php'); ?>
<?php include('includes/signup.php'); ?>
<?php include('includes/signin.php'); ?>
<?php include('includes/write-us.php'); ?>

</body>
</html>