<?php include 'includes/header.php'; ?>

<h2>أضف إعلانك</h2>

<form action="save_post.php" method="post" enctype="multipart/form-data">
  <input name="title" placeholder="عنوان الإعلان" required>

  <!-- الفئة الرئيسية -->
  <select name="category" id="category" required>
    <option value="">اختر الفئة</option>
    <option value="حيوانات">حيوانات</option>
    <option value="مقتنيات">مقتنيات</option>
    <option value="مستندات">مستندات</option>
    <option value="أجهزة">أجهزة</option>
    <option value="أخرى">أخرى</option>
  </select>

  <!-- الفئة الفرعية -->
  <select name="subcategory" id="subcategory" required>
    <option value="">اختر الفئة الفرعية</option>
  </select>

  <select name="status" required>
    <option value="مفقود">مفقود</option>
    <option value="موجود">موجود</option>
  </select>

  <textarea name="description" placeholder="الوصف"></textarea>
  <input type="file" name="image" accept="image/*" required>
  <button class="btn">نشر الإعلان</button>
</form>

<script>
// الفئات الفرعية لكل فئة رئيسية
const subcats = {
    'حيوانات':['كلاب','قطط','طيور'],
    'مقتنيات':['ساعات','شنط','نظارات'],
    'مستندات':['هوية','جواز','رخصة'],
    'أجهزة':['جوال','لابتوب'],
    'أخرى':['أخرى']
};

const categorySelect = document.getElementById('category');
const subcatSelect = document.getElementById('subcategory');

categorySelect.addEventListener('change', function(){
    const cat = this.value;
    subcatSelect.innerHTML = '<option value="">اختر الفئة الفرعية</option>';
    if(subcats[cat]){
        subcats[cat].forEach(sc=>{
            const opt = document.createElement('option');
            opt.value = sc;
            opt.textContent = sc;
            subcatSelect.appendChild(opt);
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
