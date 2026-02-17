<?php
include 'includes/config.php';

$image = time().'_'.$_FILES['image']['name'];
move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/'.$image);

// حفظ الإعلان مع حالة إدارية "قيد المراجعة"
$stmt = $pdo->prepare("INSERT INTO posts (title, category, subcategory, status, description, image, status_admin)
VALUES (?,?,?,?,?,?,?)");

$stmt->execute([
    $_POST['title'],
    $_POST['category'],
    $_POST['subcategory'],
    $_POST['status'],          // مفقود / موجود
    $_POST['description'],
    $image,
    'قيد المراجعة'           // الحالة الإدارية الافتراضية
]);

header("Location: index.php");
exit;
