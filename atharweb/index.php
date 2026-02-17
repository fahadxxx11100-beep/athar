<?php
include 'includes/config.php';
include 'includes/header.php';
?>

<div class="container">

    <h2 style="text-align:center;margin-bottom:20px;">اختر الفئة</h2>

    <!-- زر نشر إعلان -->
    <div style="text-align:center;margin-bottom:20px;">
        <a href="add_post.php" class="btn-post">نشر إعلان جديد</a>
    </div>

    <!-- الفئات الرئيسية -->
    <div class="categories">
        <?php
        $categories = ['حيوانات','مقتنيات','مستندات','أجهزة','أخرى'];
        foreach($categories as $cat):
        ?>
        <a href="categories.php?cat=<?= urlencode($cat) ?>" class="category-box"><?= $cat ?></a>
        <?php endforeach; ?>
    </div>

</div>

<style>
/* عام */
body{
    background:#f4f6f8;
    font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Tahoma,Arial;
    margin:0;
    padding:0;
}
.container{
    max-width:960px;
    margin:30px auto;
    padding:0 16px;
}

/* زر النشر */
.btn-post {
    display:inline-block;
    background:#16a34a;
    color:#fff;
    padding:12px 24px;
    border-radius:12px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
}
.btn-post:hover {background:#15803d;}

/* الفئات */
.categories{
    display:flex;
    flex-wrap:wrap;
    gap:16px;
    justify-content:center;
}
.category-box{
    display:block;
    background:#2563eb;
    color:#fff;
    padding:40px 20px;
    border-radius:16px;
    text-decoration:none;
    font-size:20px;
    font-weight:600;
    flex:1 1 150px;
    min-width:150px;
    transition:0.3s;
    text-align:center;
}
.category-box:hover{background:#1d4ed8;}

/* Responsive للجوال */
@media screen and (max-width:640px){
    .category-box{flex:1 1 100%;padding:30px 10px;font-size:18px;}
    .btn-post{width:80%;padding:12px 0;}
}
</style>

<?php include 'includes/footer.php'; ?>
