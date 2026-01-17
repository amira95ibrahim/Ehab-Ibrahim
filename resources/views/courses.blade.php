@extends('layouts.app')

@section('title', 'الدورات - ايهاب ابراهيم سليمان')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-12 text-center mb-5">
            <h1 class="section-title">الدورات التدريبية</h1>
            <p class="lead">اختر الدورة التي تناسبك وابدأ رحلتك في تعلم المحاسبة</p>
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
                    <div class="mt-3">
                        <strong class="text-primary fs-4">500 ر.س</strong>
                    </div>
                    <button class="btn btn-primary w-100 mt-3" disabled>
                        <i class="fas fa-shopping-cart me-2"></i>سيتم تفعيل الدفع قريباً
                    </button>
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
                    <div class="mt-3">
                        <strong class="text-primary fs-4">450 ر.س</strong>
                    </div>
                    <button class="btn btn-primary w-100 mt-3" disabled>
                        <i class="fas fa-shopping-cart me-2"></i>سيتم تفعيل الدفع قريباً
                    </button>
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
                    <div class="mt-3">
                        <strong class="text-primary fs-4">400 ر.س</strong>
                    </div>
                    <button class="btn btn-primary w-100 mt-3" disabled>
                        <i class="fas fa-shopping-cart me-2"></i>سيتم تفعيل الدفع قريباً
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-laptop fa-3x text-primary"></i>
                    </div>
                    <h4 class="card-title">QuickBooks</h4>
                    <p class="card-text">تعلم استخدام برنامج QuickBooks للمحاسبة</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>مدة الدورة: 25 ساعة</li>
                        <li><i class="fas fa-check text-success me-2"></i>شهادة معتمدة</li>
                        <li><i class="fas fa-check text-success me-2"></i>تدريب عملي</li>
                    </ul>
                    <div class="mt-3">
                        <strong class="text-primary fs-4">350 ر.س</strong>
                    </div>
                    <button class="btn btn-primary w-100 mt-3" disabled>
                        <i class="fas fa-shopping-cart me-2"></i>سيتم تفعيل الدفع قريباً
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-calculator fa-3x text-primary"></i>
                    </div>
                    <h4 class="card-title">المحاسبة المتوسطة</h4>
                    <p class="card-text">دورة متقدمة في المحاسبة للمحاسبين المبتدئين</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>مدة الدورة: 45 ساعة</li>
                        <li><i class="fas fa-check text-success me-2"></i>شهادة معتمدة</li>
                        <li><i class="fas fa-check text-success me-2"></i>تمارين شاملة</li>
                    </ul>
                    <div class="mt-3">
                        <strong class="text-primary fs-4">550 ر.س</strong>
                    </div>
                    <button class="btn btn-primary w-100 mt-3" disabled>
                        <i class="fas fa-shopping-cart me-2"></i>سيتم تفعيل الدفع قريباً
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-chart-pie fa-3x text-primary"></i>
                    </div>
                    <h4 class="card-title">التحليل المالي</h4>
                    <p class="card-text">تعلم تحليل القوائم المالية واتخاذ القرارات الاستثمارية</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>مدة الدورة: 35 ساعة</li>
                        <li><i class="fas fa-check text-success me-2"></i>شهادة معتمدة</li>
                        <li><i class="fas fa-check text-success me-2"></i>تحليل حالات حقيقية</li>
                    </ul>
                    <div class="mt-3">
                        <strong class="text-primary fs-4">500 ر.س</strong>
                    </div>
                    <button class="btn btn-primary w-100 mt-3" disabled>
                        <i class="fas fa-shopping-cart me-2"></i>سيتم تفعيل الدفع قريباً
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-lg-12">
            <div class="alert alert-info text-center">
                <h5><i class="fas fa-info-circle me-2"></i>ملاحظة</h5>
                <p class="mb-0">سيتم تفعيل نظام الدفع قريباً. يمكنك التواصل معنا للاستفسار عن الدورات والاشتراك.</p>
            </div>
        </div>
    </div>
</div>
@endsection

