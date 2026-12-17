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

if (isset($_POST['submit5'])) {
    $password = $_POST['password'];
    $newpassword = password_hash($_POST['newpassword'], PASSWORD_DEFAULT);
    $email = $_SESSION['login'];

    if ($_POST['newpassword'] !== $_POST['confirmpassword']) {
        $error = "كلمة المرور الجديدة وتأكيدها غير متطابقين!";
    } else {
        $sql = "SELECT Password FROM tblusers WHERE EmailId=:email";
        $query = $dbh->prepare($sql);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->execute();
        $stored = $query->fetch(PDO::FETCH_OBJ);
        $validPassword = $stored && (
            password_verify($password, $stored->Password)
            || hash_equals(md5($password), $stored->Password)
        );

        if ($validPassword) {
            $con = "UPDATE tblusers SET Password=:newpassword WHERE EmailId=:email";
            $chngpwd1 = $dbh->prepare($con);
            $chngpwd1->bindParam(':email', $email, PDO::PARAM_STR);
            $chngpwd1->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
            $chngpwd1->execute();
            $msg = "تم تغيير كلمة المرور بنجاح!";
        } else {
            $error = "كلمة المرور الحالية غير صحيحة.";
        }
    }
}
?>
<!DOCTYPE HTML>
<html lang="ar" dir="rtl">
<head>
<title>تغيير كلمة المرور | بوابة البورت للسياحة والسفر</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<link href="css/bootstrap.css" rel='stylesheet' type='text/css' />
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link href="css/font-awesome.css" rel="stylesheet">
<script src="js/jquery-1.12.0.min.js"></script>
<script src="js/bootstrap.min.js"></script>

<script type="text/javascript">
function valid() {
    if (document.chngpwd.newpassword.value != document.chngpwd.confirmpassword.value) {
        alert("كلمة المرور الجديدة وتأكيدها غير متطابقين!");
        document.chngpwd.confirmpassword.focus();
        return false;
    }
    return true;
}
</script>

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

    .pwd-hero {
        background: linear-gradient(135deg, var(--navy-dark), var(--navy));
        color: #fff;
        padding: 50px 20px;
        text-align: center;
    }
    .pwd-hero h1 {
        font-size: 32px;
        font-weight: 900;
        margin: 0 0 8px;
        color: #fff;
    }
    .pwd-hero p {
        color: #d9e6f2;
        font-size: 15px;
        margin: 0;
    }

    .pwd-card {
        max-width: 580px;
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

<div class="pwd-hero">
    <h1>تغيير كلمة المرور</h1>
    <p>حافظ على أمان حسابك بتحديث كلمة المرور بشكل دوري</p>
</div>

<div class="container">
    <div class="pwd-card">
        <?php if ($error) { ?>
            <div class="alert-box alert-err"><i class="fa fa-times-circle"></i> <?php echo htmlentities($error); ?></div>
        <?php } elseif ($msg) { ?>
            <div class="alert-box alert-ok"><i class="fa fa-check-circle"></i> <?php echo htmlentities($msg); ?></div>
        <?php } ?>

        <form name="chngpwd" method="post" onSubmit="return valid();">
            <div class="form-group-custom">
                <label>كلمة المرور الحالية</label>
                <input type="password" name="password" class="input-custom" placeholder="أدخل كلمة المرور الحالية" required>
            </div>

            <div class="form-group-custom">
                <label>كلمة المرور الجديدة</label>
                <input type="password" name="newpassword" class="input-custom" placeholder="أدخل كلمة المرور الجديدة" required>
            </div>

            <div class="form-group-custom">
                <label>تأكيد كلمة المرور الجديدة</label>
                <input type="password" name="confirmpassword" class="input-custom" placeholder="أعد إدخال كلمة المرور الجديدة" required>
            </div>

            <button type="submit" name="submit5" class="btn-save-gold">حفظ كلمة المرور الجديدة ←</button>
        </form>
    </div>
</div>

<?php include('includes/footer.php'); ?>
<?php include('includes/signup.php'); ?>
<?php include('includes/signin.php'); ?>
<?php include('includes/write-us.php'); ?>

</body>
</html>