@extends('layouts.app')

@section('title', 'من نحن - ايهاب ابراهيم سليمان')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="section-title">من نحن</h1>
        </div>
    </div>
    
    <div class="row mb-5">
        <div class="col-lg-6">
            <h3 class="mb-4">رؤيتنا</h3>
            <p class="lead">نهدف إلى تقديم أفضل الخدمات التعليمية والاستشارية في مجال المحاسبة والمالية للمهتمين والمحترفين في المنطقة العربية.</p>
        </div>
        <div class="col-lg-6">
            <h3 class="mb-4">مهمتنا</h3>
            <p class="lead">تطوير المهارات المحاسبية من خلال دورات تدريبية شاملة ومحتوى تعليمي عالي الجودة يواكب أحدث التطورات في عالم المحاسبة والمالية.</p>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-lg-12">
            <h2 class="section-title">قيمنا</h2>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center p-4">
                <div class="card-body">
                    <i class="fas fa-star fa-3x text-warning mb-3"></i>
                    <h4>الجودة</h4>
                    <p>نلتزم بأعلى معايير الجودة في جميع خدماتنا</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center p-4">
                <div class="card-body">
                    <i class="fas fa-handshake fa-3x text-success mb-3"></i>
                    <h4>الشفافية</h4>
                    <p>شفافية كاملة في جميع تعاملاتنا</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center p-4">
                <div class="card-body">
                    <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                    <h4>التفاني</h4>
                    <p>نكرس أنفسنا لنجاح طلابنا</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <h2 class="section-title">فريقنا</h2>
            <p class="lead mb-4">نفتخر بفريقنا المكون من محاسبين محترفين ومدربين ذوي خبرة واسعة في مجال المحاسبة والمالية. فريقنا ملتزم بتقديم أفضل تجربة تعليمية ممكنة.</p>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-user-tie fa-4x text-primary mb-3"></i>
                    <h5>محاسب معتمد</h5>
                    <p class="text-muted">خبرة أكثر من 15 عاماً</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-user-graduate fa-4x text-primary mb-3"></i>
                    <h5>مدرب محترف</h5>
                    <p class="text-muted">شهادات تدريب معتمدة</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-user-cog fa-4x text-primary mb-3"></i>
                    <h5>استشاري مالي</h5>
                    <p class="text-muted">خبرة في الاستشارات المالية</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

