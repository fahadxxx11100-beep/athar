<?php
include '../includes/config.php';

$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    // جلب بيانات المستخدم من قاعدة البيانات
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ? AND password = ?");
    $stmt->execute([$_POST['username'], $_POST['password']]);
    $admin = $stmt->fetch();

    // التحقق
    if($admin){
        $_SESSION['admin'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "اسم المستخدم أو كلمة المرور غير صحيحة";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>لوحة الإدارة - دخول</title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>
form{
    max-width:400px;
    margin:60px auto;
    padding:24px;
    background:#fff;
    border-radius:16px;
    box-shadow:0 6px 20px rgba(0,0,0,0.1);
}
input, button{
    width:100%;
    padding:14px;
    margin-bottom:12px;
    border-radius:12px;
    border:1px solid #e5e7eb;
    font-size:16px;
}
button{
    background:#2563eb;
    color:#fff;
    font-weight:600;
    border:none;
    cursor:pointer;
}
.error{
    color:#ef4444;
    margin-bottom:12px;
    text-align:center;
}
h2{text-align:center;margin-bottom:20px;}
</style>
</head>
<body>

<form method="post">
    <h2>تسجيل دخول الإدارة</h2>

    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <input name="username" placeholder="اسم المستخدم" required>
    <input name="password" type="password" placeholder="كلمة المرور" required>
    <button type="submit">دخول</button>
</form>

</body>
</html>
