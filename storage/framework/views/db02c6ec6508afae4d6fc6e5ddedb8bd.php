<?php $__env->startSection('title', 'طبيبي | دليلك للأطباء في السويس'); ?>

<?php $__env->startSection('content'); ?>

<section class="hero" style="display:flex !important; flex-direction:row !important; align-items:center !important;">
    <div class="hero-content">
        <h1>صحتك تهمنا، <span>واختيار طبيبك أسهل</span></h1>

        <p>
            اكتشف أفضل الأطباء والعيادات في محافظة السويس.
            ابحث حسب التخصص أو المنطقة واعرف تفاصيل العيادة بسهولة.
        </p>

        <div class="search-box">
    <input type="text" placeholder="ابحث عن طبيب أو تخصص">
    <select id="areaFilter">
        <option value="">كل القائمة</option>
       <?php $__currentLoopData = \App\Models\Doctor::distinct()->pluck('area'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $area): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <option value="<?php echo e($area); ?>"><?php echo e($area); ?></option>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <button>ابحث</button>
</div>
    </div>
    <div class="hero-icon">🩺</div>
</section>

<section class="section" id="specialties">
    <h2>التخصصات الطبية</h2>
    <p>اختار التخصص اللي بتدور عليه</p>

    <div class="specialties">

        <a href="<?php echo e(route('home', ['specialty' => 'عيون'])); ?>#doctors" class="specialty">
            <div>👁️</div>
            <h3>طب العيون</h3>
        </a>

        <a href="<?php echo e(route('home', ['specialty' => 'عظام'])); ?>#doctors" class="specialty">
            <div>🦴</div>
            <h3>العظام</h3>
        </a>

        <a href="<?php echo e(route('home', ['specialty' => 'مخ وأعصاب'])); ?>#doctors" class="specialty">
            <div>🧠</div>
            <h3>المخ والأعصاب</h3>
        </a>

        <a href="<?php echo e(route('home', ['specialty' => 'سكر'])); ?>#doctors" class="specialty">
            <div>🩺</div>
            <h3>السكر</h3>
        </a>

    </div>
</section>
<section class="section" id="doctors">
    <h2>أطباء طبيبي</h2>
    <p>تعرّف على الأطباء المتاحين في محافظة السويس</p>
    <div class="doctors-grid">
        <?php $__empty_1 = true; $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="doctor-card">
                <div class="doctor-icon">
                    <?php echo e($doctor->letter ?? '⚕'); ?>

                </div>

                <h3><?php echo e($doctor->name); ?></h3>
                <p>التخصص: <?php echo e($doctor->specialty); ?></p>
                <p class="doctor-phone">📞 <?php echo e($doctor->phone??'غير متاح'); ?></p>
                <p>📍 <?php echo e($doctor->address); ?></p>
                <p>المنطقة: <?php echo e($doctor->area); ?></p>
                <p>⭐ <?php echo e($doctor->rating); ?></p>
                <a href="<?php echo e(route('doctors.show', $doctor->id)); ?>" class="details-btn">
    عرض التفاصيل
</a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p>لا يوجد أطباء مطابقون للبحث.</p>
        <?php endif; ?>
    </div>
</section>
<section class="section" id="about">
    <h2>عن طبيبي</h2>
    <p>
        طبيبي منصة تساعدك على الوصول إلى بيانات الأطباء والعيادات
        في محافظة السويس بطريقة سهلة ومنظمة.
    </p>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.querySelector('.search-box input');
    const areaFilter = document.getElementById('areaFilter');
    const searchButton = document.querySelector('.search-box button');

    searchButton.addEventListener('click', function () {

        const search = searchInput.value;
        const area = areaFilter.value;

        window.location.href =
            "<?php echo e(route('home')); ?>" +
            "?search=" + encodeURIComponent(search) +
            "&area=" + encodeURIComponent(area) +
            "#doctors";

    });

});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lap store\Desktop\tabiby\resources\views/welcome.blade.php ENDPATH**/ ?>