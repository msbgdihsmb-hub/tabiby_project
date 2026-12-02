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
    {{ $doctor->letter ?: mb_substr($doctor->name, 0, 1) }}
</div>

    <h1>{{ $doctor->name }}</h1>

    <p>التخصص: {{ $doctor->specialty }}</p>
    <p>المنطقة: {{ $doctor->area }}</p>
    <p>العنوان: {{ $doctor->address }}</p>
   @php
    $phone = preg_replace('/[^0-9]/', '', $doctor->phone ?? '');

    $whatsapp = str_starts_with($phone, '0')
        ? '20' . substr($phone, 1)
        : $phone;
@endphp

@if($phone)

    <p>رقم الهاتف: {{ $doctor->phone }}</p>

    <a href="tel:{{ $phone }}">
        📞 اتصل بالطبيب
    </a>

    @if(str_starts_with($phone, '01'))
        <a href="https://wa.me/{{ $whatsapp }}"
           target="_blank"
           rel="noopener noreferrer"
           style="background:#25D366;">
            💬 تواصل عبر واتساب
        </a>
    @endif

@else

    <p>رقم الهاتف غير متاح للاتصال</p>

@endif
    <p>سعر الكشف: {{ $doctor->price ?? 'غير محدد' }} جنيه</p>
    <div style="margin: 20px 0;">

    <h3>تقييم الطبيب</h3>

    @php
        $rating = (float) ($doctor->rating ?? 0);
        $fullStars = (int) floor($rating);
        $halfStar = ($rating - $fullStars) >= 0.5;
    @endphp

    <div style="color: #f5b400; font-size: 25px;">

        @for($i = 0; $i < $fullStars; $i++)
            ★
        @endfor

        @if($halfStar)
            ☆
        @endif

        @for($i = $fullStars + ($halfStar ? 1 : 0); $i < 5; $i++)
            ☆
        @endfor

    </div>

    <p>التقييم: {{ $doctor->rating ?? 'لا يوجد تقييم' }} / 5</p>

    <p>عدد المراجعات: {{ $doctor->reviews ?? 'غير متاح' }}</p>

</div>
    </div>
    <p>التقييم: {{ $doctor->rating ?? 'لا يوجد تقييم' }} / 5</p>
    <p>عدد المراجعات: {{ $doctor->reviews ?? 'غير متاح' }}</p>
</div>

    <a href="{{ route('home') }}#doctors">العودة إلى قائمة الأطباء</a>

</div>

</body>
</html>