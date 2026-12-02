<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'طبيبي'); ?></title>

    <style>
        /* الإعدادات العامة */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Tahoma, Arial, sans-serif;
        }

        body {
            background: #f5f9fc;
            color: #183447;
            overflow-x: hidden;
        }

        /* الهيدر */
        header {
            background: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            box-shadow: 0 2px 12px #0000000a;
        }

        .logo {
            color: #087e8b;
            font-size: 28px;
            font-weight: bold;
        }

        nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        nav a {
            text-decoration: none;
            color: #405568;
            font-size: 15px;
        }

        nav a:hover {
            color: #087e8b;
        }

        /* القسم الرئيسي */
        .hero {
            padding: 65px 8%;
            background: linear-gradient(135deg, #e2f6f5, #edf3ff);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 20px;
        }

        /* الهيرو الخاص بالصفحة الرئيسية */
        .hero:has(.hero-icon) {
            flex-direction: row;
            justify-content: space-between;
            text-align: right;
        }

        .hero-content {
            flex: 1;
            min-width: 0;
            max-width: 600px;
        }

        .hero h1 {
            font-size: 38px;
            line-height: 1.5;
            margin-bottom: 15px;
            width: 100%;
        }

        .hero h1 span {
            color: #078b91;
        }

        .hero p {
            color: #647887;
            line-height: 2;
            margin-bottom: 20px;
            width: 100%;
        }

        .hero-icon {
            width: 200px;
            height: 200px;
            flex: 0 0 200px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 95px;
            box-shadow: 0 15px 40px #087e8b20;
        }

        /* البحث */
        .search-box {
            background: white;
            padding: 12px;
            border-radius: 12px;
            display: flex;
            gap: 10px;
            width: 90%;
            max-width: 750px;
            margin: 20px auto;
            box-shadow: 0 5px 20px #0000000d;
        }

        .search-box input {
            flex: 1;
            min-width: 0;
            border: none;
            outline: none;
            padding: 12px;
        }

        .search-box select {
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            min-width: 150px;
            background: white;
            color: #333;
        }

        .search-box button {
            background: #078b91;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 12px 22px;
            cursor: pointer;
        }

        /* الأقسام */
        .section {
            width: 90%;
            max-width: 1200px;
            margin: 50px auto;
            padding: 30px 0;
            text-align: center;
        }

        .section h2 {
            font-size: 30px;
            margin-bottom: 20px;
        }

        .section > p {
            color: #71818d;
            margin-bottom: 30px;
            line-height: 1.8;
        }

        /* التخصصات */
        .specialties {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .specialties a {
            text-decoration: none;
            color: inherit;
            display: block;
            min-width: 0;
        }

        .specialty {
            background: white;
            padding: 20px 12px;
            min-height: 130px;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000014;
            text-align: center;
            color: #263746;
            cursor: pointer;
            transition: 0.3s;
        }

        .specialty:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px #00000015;
        }

        .specialty div {
            font-size: 35px;
            margin-bottom: 12px;
        }

        .specialty h3 {
            font-size: 16px;
            white-space: nowrap;
        }

        /* كروت الأطباء */
        .doctors-grid {
            width: 98%;
            max-width: 1500px;
            margin: 30px auto;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .doctor-card {
            width: 100%;
            min-width: 0;
            background: white;
            padding: 20px 18px;
            border-radius: 16px;
            box-shadow: 0 4px 15px #00000014;
            text-align: center;
            transition: 0.3s;
        }

        .doctor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 22px #00000020;
        }

        .doctor-icon {
            width: 70px;
            height: 70px;
            background: #d9f2ef;
            color: #087e8b;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            font-weight: bold;
            margin: 0 auto 15px;
        }

        .doctor-card h3 {
            font-size: 18px;
            color: #183447;
            margin: 12px 0;
            text-align: center;
        }

        .doctor-card p {
            font-size: 14px;
            line-height: 1.8;
            color: #526575;
            margin: 7px 0;
            text-align: center;
            overflow-wrap: anywhere;
        }

        /* زرار التفاصيل */
        .details-btn {
            display: inline-block;
            background: #087e8b;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            margin-top: 12px;
            transition: 0.3s;
        }

        .details-btn:hover {
            background: #06636d;
            color: white;
            transform: translateY(-2px);
        }

        /* لا توجد نتائج */
        .empty {
            text-align: center;
            padding: 30px;
            grid-column: 1 / -1;
        }

        /* الفوتر */
        footer {
            width: 100%;
            text-align: center;
            padding: 20px;
            background: #0d9488;
            color: white;
            margin-top: 50px;
        }

        /* التابلت */
        @media (max-width: 800px) {
            .doctors-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .specialties {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* الموبايل */
        @media (max-width: 650px) {
            header {
                padding: 15px 12px;
            }

            .logo {
                font-size: 23px;
            }

            nav {
                gap: 12px;
            }

            nav a {
                font-size: 13px;
            }

            .hero {
                padding: 25px 12px;
            }

            .hero:has(.hero-icon) {
                flex-direction: row;
                flex-wrap: nowrap;
                justify-content: space-between;
                text-align: right;
                gap: 12px;
            }

            .hero-content {
                flex: 1 1 0;
                min-width: 0;
            }

            .hero h1 {
                font-size: 21px;
            }

            .hero p {
                font-size: 13px;
            }

            .hero-icon {
                width: 90px;
                height: 90px;
                flex: 0 0 90px;
                font-size: 45px;
            }

            .section {
                width: 95%;
                margin: 30px auto;
                padding: 20px 0;
            }

            .section h2 {
                font-size: 24px;
            }

            .specialties {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .specialty {
                padding: 15px 8px;
                min-width: 0;
            }

            .specialty h3 {
                font-size: 14px;
            }

            .doctors-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
                width: 96%;
            }

            .doctor-card {
                padding: 15px 10px;
                border-radius: 12px;
            }

            .doctor-icon {
                width: 55px;
                height: 55px;
                font-size: 23px;
                margin-bottom: 10px;
            }

            .doctor-card h3 {
                font-size: 14px;
                line-height: 1.5;
            }

            .doctor-card p {
                font-size: 12px;
                line-height: 1.7;
                margin: 6px 0;
            }

            .details-btn {
                display: block;
                width: 100%;
                font-size: 11px;
                padding: 8px 4px;
                margin-top: 8px;
            }

            .search-box {
                width: 100%;
                flex-direction: column;
            }

            .search-box select {
                width: 100%;
            }
        }

        /* الشاشات الصغيرة جدًا */
        @media (max-width: 380px) {
            .doctors-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">✚ طبيبي</div>

        <nav>
            <a href="<?php echo e(route('home')); ?>">الرئيسية</a>
            <a href="<?php echo e(route('specialties')); ?>">التخصصات</a>
            <a href="<?php echo e(route('doctors.index')); ?>">الأطباء</a>
            <a href="<?php echo e(route('about')); ?>">عن الموقع</a>
        </nav>
    </header>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer>
        جميع الحقوق محفوظة © 2026 - طبيبي
    </footer>

</body>
</html><?php /**PATH C:\Users\lap store\Desktop\tabiby\resources\views/layouts/app.blade.php ENDPATH**/ ?>