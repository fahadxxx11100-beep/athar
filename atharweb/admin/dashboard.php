<?php
include '../includes/config.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['admin'])){ header("Location: login.php"); exit; }

// معالجة قبول / رفض
if(isset($_GET['action'], $_GET['id'])){
    $id = intval($_GET['id']);
    if($_GET['action'] == 'accept'){
        $pdo->prepare("UPDATE posts SET status_admin='مقبول' WHERE id=?")->execute([$id]);
    } elseif($_GET['action'] == 'reject'){
        $pdo->prepare("UPDATE posts SET status_admin='مرفوض' WHERE id=?")->execute([$id]);
    }
    header("Location: dashboard.php");
    exit;
}

// جلب الإعلانات بحيث "قيد المراجعة" أولاً
$posts = $pdo->query("
    SELECT * FROM posts 
    ORDER BY 
        CASE 
            WHEN status_admin='قيد المراجعة' THEN 1
            ELSE 2
        END, created_at DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>لوحة التحكم - أثر</title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.container{max-width:960px;margin:30px auto;padding:0 16px;}
h2{text-align:center;margin-bottom:20px;color:#111827;font-size:24px;}
.logout{
    display:inline-block;
    background:#ef4444;
    color:#fff;
    padding:10px 20px;
    border-radius:12px;
    text-decoration:none;
    font-weight:600;
    float:right;
    margin-bottom:20px;
}
table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
    border-radius:16px;
    overflow:hidden;
    box-shadow:0 6px 20px rgba(0,0,0,0.08);
}
th, td{
    padding:14px;
    text-align:center;
    border-bottom:1px solid #e5e7eb;
}
th{background:#2563eb;color:#fff;}
tr:last-child td{border-bottom:none;}
tr:hover{background:#f3f4f6;}
img.thumbnail{
    width:60px;
    height:60px;
    object-fit:cover;
    border-radius:8px;
    cursor:pointer;
}
.status-label{
    padding:6px 10px;
    border-radius:12px;
    color:#fff;
    font-weight:600;
}
.status-pending{background:#f59e0b;}
.status-accepted{background:#16a34a;}
.status-rejected{background:#ef4444;}
a.action-btn{
    text-decoration:none;
    padding:6px 12px;
    border-radius:10px;
    color:#fff;
    margin:0 3px;
    font-weight:600;
}
a.accept{background:#16a34a;}
a.reject{background:#ef4444;}
.modal{display:none;position:fixed;z-index:1000;padding-top:60px;left:0;top:0;width:100%;height:100%;background-color: rgba(0,0,0,0.8);}
.modal-content{margin:auto;display:block;max-width:90%;max-height:90%;}
.modal:hover{cursor:pointer;}
</style>
</head>
<body>

<div class="container">
<h2>لوحة التحكم</h2>
<a href="logout.php" class="logout">تسجيل خروج</a>

<?php if(!$posts): ?>
<p style="text-align:center;color:#6b7280;">لا توجد إعلانات حالياً</p>
<?php else: ?>
<table>
<tr>
<th>العنوان</th>
<th>الفئة / الفرعية</th>
<th>الحالة</th>
<th>تاريخ الإضافة</th>
<th>الصورة</th>
<th>الإدارة</th>
</tr>
<?php foreach($posts as $p): ?>
<tr>
<td><?= htmlspecialchars($p['title']); ?></td>
<td><?= htmlspecialchars($p['category']) ?> / <?= htmlspecialchars($p['subcategory']); ?></td>
<td>
<?php 
if($p['status_admin']=='قيد المراجعة') echo '<span class="status-label status-pending">قيد المراجعة</span>';
elseif($p['status_admin']=='مقبول') echo '<span class="status-label status-accepted">مقبول</span>';
elseif($p['status_admin']=='مرفوض') echo '<span class="status-label status-rejected">مرفوض</span>';
?>
</td>
<td><?= $p['created_at'] ?></td>
<td>
<?php if($p['image']): ?>
<img src="../uploads/<?= $p['image']; ?>" class="thumbnail" onclick="openModal(this.src)">
<?php endif; ?>
</td>
<td>
<?php if($p['status_admin']=='قيد المراجعة'): ?>
<a href="?action=accept&id=<?= $p['id'] ?>" class="action-btn accept">قبول</a>
<a href="?action=reject&id=<?= $p['id'] ?>" class="action-btn reject">رفض</a>
<?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</div>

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

</body>
</html>
