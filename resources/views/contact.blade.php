@extends('layouts.app')

@section('title', 'اتصل بنا - ايهاب ابراهيم سليمان')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-12 text-center mb-5">
            <h1 class="section-title">اتصل بنا</h1>
            <p class="lead">نحن هنا للإجابة على جميع استفساراتك</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-body p-4">
                    <h3 class="mb-4">أرسل لنا رسالة</h3>
                    <form>
                        <div class="mb-3">
                            <label for="name" class="form-label">الاسم</label>
                            <input type="text" class="form-control" id="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">البريد الإلكتروني</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">رقم الهاتف</label>
                            <input type="tel" class="form-control" id="phone">
                        </div>
                        <div class="mb-3">
                            <label for="subject" class="form-label">الموضوع</label>
                            <input type="text" class="form-control" id="subject" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">الرسالة</label>
                            <textarea class="form-control" id="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>إرسال الرسالة
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-4">
                        <i class="fas fa-map-marker-alt text-primary me-2"></i>معلومات الاتصال
                    </h5>
                    <p class="mb-3">
                        <i class="fas fa-envelope me-2 text-primary"></i>
                        <strong>البريد الإلكتروني:</strong><br>
                        info@accountant.com
                    </p>
                    <p class="mb-3">
                        <i class="fas fa-phone me-2 text-primary"></i>
                        <strong>الهاتف:</strong><br>
                        +966 50 123 4567
                    </p>
                    <p class="mb-0">
                        <i class="fas fa-clock me-2 text-primary"></i>
                        <strong>ساعات العمل:</strong><br>
                        الأحد - الخميس: 9 صباحاً - 5 مساءً
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-4">
                        <i class="fas fa-share-alt text-primary me-2"></i>تابعنا على
                    </h5>
                    <div class="d-flex flex-column">
                        <a href="#" class="btn btn-outline-primary mb-2">
                            <i class="fab fa-facebook me-2"></i>Facebook
                        </a>
                        <a href="#" class="btn btn-outline-info mb-2">
                            <i class="fab fa-twitter me-2"></i>Twitter
                        </a>
                        <a href="#" class="btn btn-outline-danger mb-2">
                            <i class="fab fa-instagram me-2"></i>Instagram
                        </a>
                        <a href="#" class="btn btn-outline-primary">
                            <i class="fab fa-linkedin me-2"></i>LinkedIn
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        e.preventDefault();
        alert('شكراً لك! سيتم التواصل معك قريباً.');
        this.reset();
    });
</script>
@endsection

