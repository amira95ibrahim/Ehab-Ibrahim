@extends('layouts.app')

@section('title', 'المدونة - ايهاب ابراهيم سليمان')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-12 text-center mb-5">
            <h1 class="section-title">المدونة</h1>
            <p class="lead">مقالات ونصائح محاسبية مفيدة</p>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="mb-3">
                        <span class="badge bg-primary">محاسبة</span>
                        <span class="badge bg-secondary">مالية</span>
                    </div>
                    <h4 class="card-title">أساسيات المحاسبة المالية</h4>
                    <p class="card-text text-muted">
                        تعرف على أساسيات المحاسبة المالية والمبادئ المحاسبية الأساسية التي يجب على كل محاسب معرفتها...
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>15 يناير 2024
                        </small>
                        <a href="#" class="btn btn-sm btn-primary">اقرأ المزيد</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="mb-3">
                        <span class="badge bg-success">ضرائب</span>
                        <span class="badge bg-secondary">زكاة</span>
                    </div>
                    <h4 class="card-title">دليل شامل للضرائب والزكاة</h4>
                    <p class="card-text text-muted">
                        دليل شامل يشرح كيفية حساب الضرائب والزكاة في المملكة العربية السعودية...
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>10 يناير 2024
                        </small>
                        <a href="#" class="btn btn-sm btn-primary">اقرأ المزيد</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="mb-3">
                        <span class="badge bg-info">برامج</span>
                        <span class="badge bg-secondary">تقنية</span>
                    </div>
                    <h4 class="card-title">أفضل البرامج المحاسبية لعام 2024</h4>
                    <p class="card-text text-muted">
                        استعراض لأفضل البرامج المحاسبية المتاحة في السوق وأهم مميزاتها...
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>5 يناير 2024
                        </small>
                        <a href="#" class="btn btn-sm btn-primary">اقرأ المزيد</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="mb-3">
                        <span class="badge bg-warning">تحليل</span>
                        <span class="badge bg-secondary">مالية</span>
                    </div>
                    <h4 class="card-title">كيفية تحليل القوائم المالية</h4>
                    <p class="card-text text-muted">
                        تعلم كيفية تحليل القوائم المالية واتخاذ القرارات المالية الصحيحة...
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>28 ديسمبر 2023
                        </small>
                        <a href="#" class="btn btn-sm btn-primary">اقرأ المزيد</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="mb-3">
                        <span class="badge bg-danger">نصائح</span>
                        <span class="badge bg-secondary">محاسبة</span>
                    </div>
                    <h4 class="card-title">نصائح للمحاسبين المبتدئين</h4>
                    <p class="card-text text-muted">
                        مجموعة من النصائح المهمة للمحاسبين المبتدئين لبدء مسيرتهم المهنية بنجاح...
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>20 ديسمبر 2023
                        </small>
                        <a href="#" class="btn btn-sm btn-primary">اقرأ المزيد</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="mb-3">
                        <span class="badge bg-primary">محاسبة إدارية</span>
                        <span class="badge bg-secondary">إدارة</span>
                    </div>
                    <h4 class="card-title">المحاسبة الإدارية وأهميتها</h4>
                    <p class="card-text text-muted">
                        تعرف على أهمية المحاسبة الإدارية في اتخاذ القرارات الإدارية الصحيحة...
                    </p>
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i>15 ديسمبر 2023
                        </small>
                        <a href="#" class="btn btn-sm btn-primary">اقرأ المزيد</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-12 text-center">
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">السابق</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">التالي</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>
@endsection

