<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>شهادة PDF</title>
    @include('certificates.partials.styles')
</head>
<body>
    @php
        $content = preg_replace('/<h2[^>]*>.*?<\/h2>/s', '', $certificate->content);
    @endphp

    @include('certificates.document', [
        'content' => $content,
        'employee' => $certificate->employee,
        'certificateType' => $certificate->certificateType,
        'certificate' => $certificate,
        'documentDate' => optional($certificate->generated_at)->format('d/m/Y'),
        'logoPath' => public_path('images/logo.webp'),
    ])
</body>
</html>
