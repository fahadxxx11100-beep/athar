<?php
include 'includes/config.php';
include 'includes/header.php';

// عرض الإعلانات المقبولة فقط
$stmt = $pdo->prepare("SELECT * FROM posts 
    WHERE category=? AND subcategory=? AND status=? AND status_admin='مقبول'
    ORDER BY id DESC");
$stmt->execute([$_GET['cat'], $_GET['sub'], $_GET['status']]);
$posts = $stmt->fetchAll();
?>

<h2>الإعلانات</h2>

<?php if(!$posts): ?>
<p style="text-align:center;color:#6b7280;">لا توجد إعلانات حالياً</p>
<?php endif; ?>

<?php foreach($posts as $p): ?>
<div class="post">
    <img src="uploads/<?= $p['image']; ?>" alt="<?= $p['title']; ?>" style="width:100%;max-width:300px;cursor:pointer" onclick="window.open(this.src,'_blank')">
    <h3><?= $p['title']; ?></h3>
    <small><?= $p['created_at']; ?></small>
    <p><?= $p['description']; ?></p>
</div>
<?php endforeach; ?>

<?php include 'includes/footer.php'; ?>
