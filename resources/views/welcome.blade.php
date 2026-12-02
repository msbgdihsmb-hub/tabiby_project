@extends('layouts.app')

@section('title', 'طبيبي | دليلك للأطباء في السويس')

@section('content')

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
       @foreach(\App\Models\Doctor::distinct()->pluck('area') as $area)
    <option value="{{ $area }}">{{ $area }}</option>
@endforeach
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

        <a href="{{ route('home', ['specialty' => 'عيون']) }}#doctors" class="specialty">
            <div>👁️</div>
            <h3>طب العيون</h3>
        </a>

        <a href="{{ route('home', ['specialty' => 'عظام']) }}#doctors" class="specialty">
            <div>🦴</div>
            <h3>العظام</h3>
        </a>

        <a href="{{ route('home', ['specialty' => 'مخ وأعصاب']) }}#doctors" class="specialty">
            <div>🧠</div>
            <h3>المخ والأعصاب</h3>
        </a>

        <a href="{{ route('home', ['specialty' => 'سكر']) }}#doctors" class="specialty">
            <div>🩺</div>
            <h3>السكر</h3>
        </a>

    </div>
</section>
<section class="section" id="doctors">
    <h2>أطباء طبيبي</h2>
    <p>تعرّف على الأطباء المتاحين في محافظة السويس</p>
    <div class="doctors-grid">
        @forelse($doctors as $doctor)
            <div class="doctor-card">
                <div class="doctor-icon">
                    {{ $doctor->letter ?? '⚕' }}
                </div>

                <h3>{{ $doctor->name }}</h3>
                <p>التخصص: {{ $doctor->specialty }}</p>
                <p class="doctor-phone">📞 {{ $doctor->phone??'غير متاح' }}</p>
                <p>📍 {{ $doctor->address }}</p>
                <p>المنطقة: {{ $doctor->area }}</p>
                <p>⭐ {{ $doctor->rating }}</p>
                <a href="{{ route('doctors.show', $doctor->id) }}" class="details-btn">
    عرض التفاصيل
</a>
            </div>
        @empty
            <p>لا يوجد أطباء مطابقون للبحث.</p>
        @endforelse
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
            "{{ route('home') }}" +
            "?search=" + encodeURIComponent(search) +
            "&area=" + encodeURIComponent(area) +
            "#doctors";

    });

});
</script>
@endsection