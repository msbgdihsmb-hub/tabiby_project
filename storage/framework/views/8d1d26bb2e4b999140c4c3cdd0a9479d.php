

<?php $__env->startSection('title', 'الأطباء | طبيبي'); ?>

<?php $__env->startSection('content'); ?>

<section class="hero">
    <h1>ابحث عن طبيبك بسهولة</h1>
    <p>اعثر على أفضل الأطباء والعيادات في محافظة السويس</p>

    <form action="<?php echo e(route('doctors.index')); ?>" method="GET" class="search-box">

        <input
            type="text"
            name="search"
            placeholder="ابحث بالاسم أو التخصص أو المنطقة"
            value="<?php echo e(request('search')); ?>"
        >

        <select name="specialty">
            <option value="">كل التخصصات</option>
            <option value="عيون" <?php echo e(request('specialty') == 'عيون' ? 'selected' : ''); ?>>عيون</option>
            <option value="عظام" <?php echo e(request('specialty') == 'عظام' ? 'selected' : ''); ?>>عظام</option>
            <option value="مخ وأعصاب" <?php echo e(request('specialty') == 'مخ وأعصاب' ? 'selected' : ''); ?>>مخ وأعصاب</option>
            <option value="سكر" <?php echo e(request('specialty') == 'سكر' ? 'selected' : ''); ?>>سكر</option>
        </select>

        <button type="submit">ابحث</button>

    </form>
</section>

<section class="doctors-grid">

    <?php $__empty_1 = true; $__currentLoopData = $doctors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doctor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

        <div class="doctor-card">

            <div class="doctor-icon">
                <?php echo e($doctor->letter?? mb_substr($doctor->name,0,1)); ?>

            </div>

            <h3><?php echo e($doctor->name); ?></h3>

            <p>التخصص: <?php echo e($doctor->specialty); ?></p>
           <?php if($doctor->phone): ?>
    <?php
        $phone = preg_replace('/[^0-9]/', '', $doctor->phone);
        $whatsapp = str_starts_with($phone, '0')
            ? '20' . substr($phone, 1)
            : $phone;
    ?>

    <p>
        📞 <a href="tel:<?php echo e($phone); ?>">
            <?php echo e($doctor->phone); ?>

        </a>
    </p>

    <a href="https://wa.me/<?php echo e($whatsapp); ?>"
       target="_blank"
       class="whatsapp-btn">
        تواصل عبر واتساب
    </a>
<?php else: ?>
    <p>📞 غير متاح</p>
<?php endif; ?>
            <p>📍 <?php echo e($doctor->address); ?></p>
            <p>المنطقة: <?php echo e($doctor->area); ?></p>
            <p>⭐ <?php echo e($doctor->rating); ?></p>
            <a href="<?php echo e(route('doctors.show', $doctor->id)); ?>" class="details-btn">
    عرض التفاصيل
</a>

        </div>

    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

        <div class="empty">
            <h3>لا يوجد أطباء حاليًا</h3>
            <p>سيتم إضافة بيانات الأطباء قريبًا.</p>
        </div>

    <?php endif; ?>

</section>
<style>
.doctors-grid .doctor-card {
    padding: 22px 15px;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    text-align: center;
    transition: 0.3s ease;
}

.doctors-grid .doctor-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 22px rgba(0, 0, 0, 0.12);
}

.doctors-grid .doctor-card h3 {
    font-size: 18px;
    color: #183447;
    margin: 12px 0;
    text-align: center;
}

.doctors-grid .doctor-card p {
    font-size: 14px;
    line-height: 1.8;
    color: #526575;
    margin: 5px 0;
    text-align: center;
}

.doctors-grid .doctor-icon {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    font-weight: bold;
    margin: 0 auto 15px;
}
.whatsapp-btn {
    display: inline-block;
    background: #25D366;
    color: white;
    padding: 9px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    margin: 8px 0;
    transition: 0.3s;
}

.whatsapp-btn:hover {
    background: #1da851;
    color: white;
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\lap store\Desktop\tabiby\resources\views/doctors/index.blade.php ENDPATH**/ ?>