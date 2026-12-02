<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل الطبيب | طبيبي</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f8fa;
            margin: 0;
            padding: 40px 15px;
            color: #263746;
        }

        .doctor-details {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 18px;
            box-shadow: 0 5px 20px #00000012;
            text-align: center;
        }

        .doctor-icon {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: #d9f2ef;
            color: #087e8b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            margin: 0 auto 20px;
        }

        h1 {
            color: #087e8b;
        }

        p {
            font-size: 17px;
            margin: 18px 0;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background: #087e8b;
            color: white;
            text-decoration: none;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="doctor-details">

    <div class="doctor-icon">
    <?php echo e($doctor->letter ?: mb_substr($doctor->name, 0, 1)); ?>

</div>

    <h1><?php echo e($doctor->name); ?></h1>

    <p>التخصص: <?php echo e($doctor->specialty); ?></p>
    <p>المنطقة: <?php echo e($doctor->area); ?></p>
    <p>العنوان: <?php echo e($doctor->address); ?></p>
   <?php
    $phone = preg_replace('/[^0-9]/', '', $doctor->phone ?? '');

    $whatsapp = str_starts_with($phone, '0')
        ? '20' . substr($phone, 1)
        : $phone;
?>

<?php if($phone): ?>

    <p>رقم الهاتف: <?php echo e($doctor->phone); ?></p>

    <a href="tel:<?php echo e($phone); ?>">
        📞 اتصل بالطبيب
    </a>

    <?php if(str_starts_with($phone, '01')): ?>
        <a href="https://wa.me/<?php echo e($whatsapp); ?>"
           target="_blank"
           rel="noopener noreferrer"
           style="background:#25D366;">
            💬 تواصل عبر واتساب
        </a>
    <?php endif; ?>

<?php else: ?>

    <p>رقم الهاتف غير متاح للاتصال</p>

<?php endif; ?>
    <p>سعر الكشف: <?php echo e($doctor->price ?? 'غير محدد'); ?> جنيه</p>
    <div style="margin: 20px 0;">

    <h3>تقييم الطبيب</h3>

    <?php
        $rating = (float) ($doctor->rating ?? 0);
        $fullStars = (int) floor($rating);
        $halfStar = ($rating - $fullStars) >= 0.5;
    ?>

    <div style="color: #f5b400; font-size: 25px;">

        <?php for($i = 0; $i < $fullStars; $i++): ?>
            ★
        <?php endfor; ?>

        <?php if($halfStar): ?>
            ☆
        <?php endif; ?>

        <?php for($i = $fullStars + ($halfStar ? 1 : 0); $i < 5; $i++): ?>
            ☆
        <?php endfor; ?>

    </div>

    <p>التقييم: <?php echo e($doctor->rating ?? 'لا يوجد تقييم'); ?> / 5</p>

    <p>عدد المراجعات: <?php echo e($doctor->reviews ?? 'غير متاح'); ?></p>

</div>
    </div>
    <p>التقييم: <?php echo e($doctor->rating ?? 'لا يوجد تقييم'); ?> / 5</p>
    <p>عدد المراجعات: <?php echo e($doctor->reviews ?? 'غير متاح'); ?></p>
</div>

    <a href="<?php echo e(route('home')); ?>#doctors">العودة إلى قائمة الأطباء</a>

</div>

</body>
</html><?php /**PATH C:\Users\lap store\Desktop\tabiby\resources\views/doctors/show.blade.php ENDPATH**/ ?>