<?php
include 'includes/config.php';
include 'includes/header.php';

// التحقق من وجود الفئة
if(!isset($_GET['cat'])){
    echo "<p style='text-align:center;color:#ef4444;margin-top:50px;'>الفئة غير محددة!</p>";
    include 'includes/footer.php';
    exit;
}

$category = $_GET['cat'];

// جلب الإعلانات المقبولة للفئة
$stmt = $pdo->prepare("SELECT * FROM posts WHERE category=? AND status_admin='مقبول' ORDER BY created_at DESC");
$stmt->execute([$category]);
$posts = $stmt->fetchAll();

// جلب الفئات الفرعية المتوفرة لهذه الفئة
$subStmt = $pdo->prepare("SELECT DISTINCT subcategory FROM posts WHERE category=?");
$subStmt->execute([$category]);
$subcategories = $subStmt->fetchAll(PDO::FETCH_COLUMN);

// إذا تم اختيار الفئة الفرعية
if(isset($_GET['sub'])){
    $sub = $_GET['sub'];
    $stmt = $pdo->prepare("SELECT * FROM posts WHERE category=? AND subcategory=? AND status_admin='مقبول' ORDER BY created_at DESC");
    $stmt->execute([$category, $sub]);
    $posts = $stmt->fetchAll();
}
?>

<div class="container">
    <h2 style="text-align:center;margin-bottom:20px;">فئة: <?= htmlspecialchars($category) ?></h2>

    <?php if($subcategories): ?>
        <div class="subcategories">
            <?php foreach($subcategories as $sub): ?>
                <a href="?cat=<?= urlencode($category) ?>&sub=<?= urlencode($sub) ?>" class="subcat-box"><?= htmlspecialchars($sub) ?></a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if(!$posts): ?>
        <p style="text-align:center;color:#6b7280;margin-top:20px;">لا توجد إعلانات حالياً</p>
    <?php else: ?>
        <?php foreach($posts as $p): ?>
        <div class="post">
            <?php if($p['image']): ?>
                <img src="uploads/<?= $p['image']; ?>" alt="<?= htmlspecialchars($p['title']); ?>" onclick="openModal(this.src)">
            <?php endif; ?>
            <div class="post-content">
                <h3><?= htmlspecialchars($p['title']); ?></h3>
                <small><?= htmlspecialchars($p['created_at']); ?> | <?= htmlspecialchars($p['category']) ?> / <?= htmlspecialchars($p['subcategory']) ?></small>
                <p><?= htmlspecialchars($p['description']); ?></p>
                <span class="status-label <?= $p['status']=='مفقود'?'status-missing':'status-found' ?>"><?= $p['status'] ?></span>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Modal لتكبير الصورة -->
<div id="imgModal" class="modal" onclick="this.style.display='none'">
    <img class="modal-content" id="modalImg">
</div>

<script>
function openModal(src){
    var modal=document.getElementById('imgModal');
    var modalImg=document.getElementById('modalImg');
    modal.style.display='block';
    modalImg.src=src;
}
</script>

<style>
.container{max-width:960px;margin:30px auto;padding:0 16px;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Tahoma,Arial;}
h2{color:#111827;margin-bottom:20px;text-align:center;}
.subcategories{display:flex;flex-wrap:wrap;gap:12px;justify-content:center;margin-bottom:20px;}
.subcat-box{display:block;padding:10px 20px;background:#2563eb;color:#fff;border-radius:12px;text-decoration:none;font-weight:600;transition:0.3s;}
.subcat-box:hover{background:#1d4ed8;}
.post{background:#fff;border-radius:16px;box-shadow:0 6px 20px rgba(0,0,0,0.08);padding:12px;margin-bottom:12px;display:flex;flex-direction:row;align-items:center;gap:12px;transition:0.2s;}
.post:hover{transform:translateY(-2px);}
.post img{width:100px;height:100px;object-fit:cover;border-radius:12px;cursor:pointer;flex-shrink:0;}
.post-content{flex:1;}
.post-content h3{margin:0 0 6px 0;font-size:17px;color:#111827;}
.post-content small{display:block;color:#6b7280;margin-bottom:6px;}
.post-content p{margin:0;font-size:14px;color:#374151;line-height:1.4;}
.status-label{padding:4px 8px;border-radius:12px;font-weight:600;color:#fff;font-size:12px;}
.status-missing{background:#ef4444;}
.status-found{background:#16a34a;}
.modal{display:none;position:fixed;z-index:1000;padding-top:60px;left:0;top:0;width:100%;height:100%;background-color: rgba(0,0,0,0.8);}
.modal-content{margin:auto;display:block;max-width:90%;max-height:90%;}
.modal:hover{cursor:pointer;}
@media screen and (max-width:640px){
    .post{flex-direction:column;align-items:flex-start;}
    .post img{width:100%;height:auto;}
    .subcat-box{flex:1 1 100%;text-align:center;}
}
</style>

<?php include 'includes/footer.php'; ?>
