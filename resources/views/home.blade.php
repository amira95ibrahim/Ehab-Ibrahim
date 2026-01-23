@extends('layouts.app')

@section('title', 'الرئيسية - ايهاب ابراهيم سليمان')

@section('content')
<!-- Hero Section -->
<div class="hero-section" style="background: linear-gradient(135deg, rgba(102, 126, 234, 0.85) 0%, rgba(118, 75, 162, 0.85) 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4 text-white">مرحباً بك في موقع ايهاب ابراهيم سليمان</h1>
                <p class="lead mb-4 text-white">نقدم لك أفضل الخدمات المحاسبية والدورات التدريبية المتخصصة في المحاسبة والمالية</p>
                <a href="{{ route('courses') }}" class="btn btn-light btn-lg me-2">
                    <i class="fas fa-graduation-cap me-2"></i>استكشف الدورات
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-envelope me-2"></i>اتصل بنا
                </a>
            </div>
            <div class="col-lg-6 text-center">
                <img src="{{ asset('ehab.jpg') }}" alt="ايهاب ابراهيم سليمان" class="img-fluid rounded shadow-lg" style="max-height: 450px; width: 100%; object-fit: cover; border: 3px solid rgba(255, 255, 255, 0.3);">
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="container my-5">
    <h2 class="section-title text-center">لماذا نحن؟</h2>
    <div class="row">
        <div class="col-md-4">
            <div class="card text-center p-4">
                <div class="card-body">
                    <i class="fas fa-user-graduate fa-3x text-primary mb-3"></i>
                    <h4 class="card-title">دورات احترافية</h4>
                    <p class="card-text">دورات تدريبية شاملة تغطي جميع جوانب المحاسبة والمالية</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-4">
                <div class="card-body">
                    <i class="fas fa-chalkboard-teacher fa-3x text-primary mb-3"></i>
                    <h4 class="card-title">مدربون محترفون</h4>
                    <p class="card-text">فريق من الخبراء المحاسبين ذوي الخبرة الواسعة</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-4">
                <div class="card-body">
                    <i class="fas fa-certificate fa-3x text-primary mb-3"></i>
                    <h4 class="card-title">شهادات معتمدة</h4>
                    <p class="card-text">احصل على شهادات معتمدة بعد إتمام الدورات</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Popular Courses Section -->
<div class="container my-5">
    <div class="row">
        <div class="col-lg-12 text-center mb-5">
            <h2 class="section-title">الدورات الشائعة</h2>
            <p class="lead">اكتشف أكثر الدورات طلباً وشعبية</p>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-book fa-3x text-primary"></i>
                    </div>
                    <h4 class="card-title">المحاسبة المالية</h4>
                    <p class="card-text">دورة شاملة في أساسيات المحاسبة المالية والقوائم المالية</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>مدة الدورة: 40 ساعة</li>
                        <li><i class="fas fa-check text-success me-2"></i>شهادة معتمدة</li>
                        <li><i class="fas fa-check text-success me-2"></i>محتوى تفاعلي</li>
                    </ul>
                    <div class="mt-3 mb-3">
                        <strong class="text-primary fs-4">500 ر.س</strong>
                    </div>
                    <a href="{{ route('courses') }}" class="btn btn-primary w-100">
                        <i class="fas fa-info-circle me-2"></i>عرض التفاصيل
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-chart-bar fa-3x text-primary"></i>
                    </div>
                    <h4 class="card-title">المحاسبة الإدارية</h4>
                    <p class="card-text">تعلم المحاسبة الإدارية واتخاذ القرارات المالية</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>مدة الدورة: 35 ساعة</li>
                        <li><i class="fas fa-check text-success me-2"></i>شهادة معتمدة</li>
                        <li><i class="fas fa-check text-success me-2"></i>حالات عملية</li>
                    </ul>
                    <div class="mt-3 mb-3">
                        <strong class="text-primary fs-4">450 ر.س</strong>
                    </div>
                    <a href="{{ route('courses') }}" class="btn btn-primary w-100">
                        <i class="fas fa-info-circle me-2"></i>عرض التفاصيل
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-file-invoice fa-3x text-primary"></i>
                    </div>
                    <h4 class="card-title">الضرائب والزكاة</h4>
                    <p class="card-text">دورة متخصصة في الضرائب والزكاة في المملكة العربية السعودية</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>مدة الدورة: 30 ساعة</li>
                        <li><i class="fas fa-check text-success me-2"></i>شهادة معتمدة</li>
                        <li><i class="fas fa-check text-success me-2"></i>أمثلة واقعية</li>
                    </ul>
                    <div class="mt-3 mb-3">
                        <strong class="text-primary fs-4">400 ر.س</strong>
                    </div>
                    <a href="{{ route('courses') }}" class="btn btn-primary w-100">
                        <i class="fas fa-info-circle me-2"></i>عرض التفاصيل
                    </a>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-lg-12 text-center">
            <a href="{{ route('courses') }}" class="btn btn-outline-primary btn-lg">
                <i class="fas fa-graduation-cap me-2"></i>عرض جميع الدورات
            </a>
        </div>
    </div>
</div>

<!-- Services Section -->
<div class="container my-5">
    <h2 class="section-title text-center">خدماتنا</h2>
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-book text-primary me-2"></i>دورات محاسبية
                    </h5>
                    <p class="card-text">دورات متخصصة في المحاسبة المالية، المحاسبة الإدارية، والضرائب</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-laptop-code text-primary me-2"></i>دورات برمجية محاسبية
                    </h5>
                    <p class="card-text">تعلم استخدام البرامج المحاسبية الحديثة مثل QuickBooks و SAP</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-file-invoice-dollar text-primary me-2"></i>استشارات محاسبية
                    </h5>
                    <p class="card-text">استشارات محاسبية متخصصة للأفراد والشركات</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-blog text-primary me-2"></i>محتوى تعليمي
                    </h5>
                    <p class="card-text">مقالات ونصائح محاسبية في مدونتنا التعليمية</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

