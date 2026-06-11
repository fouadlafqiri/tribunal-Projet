<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طباعة الشهادة</title>
    @include('certificates.partials.styles')
</head>
<body>
    @include('certificates.document', [
        'content' => $certificate->content,
        'employee' => $certificate->employee,
        'certificateType' => $certificate->certificateType,
        'certificate' => $certificate,
        'documentDate' => $certificate->formatted_generated_date, // استخدام الـ accessor
        'logoPath' => asset('images/logo.webp'),
    ])

    <div class="no-print text-center">
        <button onclick="window.print()" class="btn btn-primary" style="padding: 10px 30px;">
            طباعة
        </button>
    </div>
</body>
</html>
