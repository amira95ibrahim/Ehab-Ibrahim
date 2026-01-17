@extends('layouts.app')

@section('title', 'الرئيسية - ايهاب ابراهيم سليمان')

@section('content')
<!-- Hero Section -->
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">مرحباً بك في موقع ايهاب ابراهيم سليمان</h1>
                <p class="lead mb-4">نقدم لك أفضل الخدمات المحاسبية والدورات التدريبية المتخصصة في المحاسبة والمالية</p>
                <a href="{{ route('courses') }}" class="btn btn-light btn-lg me-2">
                    <i class="fas fa-graduation-cap me-2"></i>استكشف الدورات
                </a>
                <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-envelope me-2"></i>اتصل بنا
                </a>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-chart-line" style="font-size: 200px; opacity: 0.3;"></i>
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

