@php
    $certificateNumber = $certificateNumber ?? ($certificate->id ?? '----');
    $documentDate = $documentDate ?? ($certificate->generated_at ? $certificate->generated_at->format('d/m/Y') : now()->format('d/m/Y'));
    $logoPath = $logoPath ?? public_path('images/logo.webp');
@endphp

<div class="a4-container certificate-page">
    <div class="doc-header certificate-header">
        <div class="header-right header-block">
            <p style="margin:0; font-weight:700">المملكة المغربية</p>
            <p style="margin:0">وزارة العدل</p>
            <p style="margin:0">المحكمة الابتدائية بـ {{ \App\Models\Setting::get('court_name', 'سيدي قاسم') }}</p>
            <p style="margin:0">النيابة العامة</p>
        </div>

        <div class="header-center">
            <div class="logo-wrapper">
                <img src="{{ $logoPath }}" alt="شعار المملكة المغربية">
            </div>
            <p class="date" style="margin-top:8px; font-size:12px">{{ $documentDate }}</p>
        </div>

        <div class="header-left header-block">
            <p style="margin:0">ⵜⴰⴳⵍⴷⵉⵜ ⵏ ⵍⵎⵖⵔⵉⴱ</p>
            <p style="margin:0; font-weight:700">ROYAUME DU MAROC</p>
            <p style="margin:0">MINISTÈRE DE LA JUSTICE</p>
            <p style="margin:0">TRIBUNAL DE PREMIÈRE INSTANCE</p>
        </div>

        <hr>
    </div>

    <div class="certificate-info doc-info">
        <div class="info-right">رقم الشهادة: <strong>{{ $certificateNumber }}</strong></div>
        <div class="info-center"><h2 style="margin:0">{{ $certificateType->name ?? 'شهادة' }}</h2></div>
        <div class="info-left">التاريخ: <strong>{{ $documentDate }}</strong></div>
    </div>

    <div class="certificate-body doc-body">
        {!! $content ?? ($slot ?? '') !!}
    </div>

    <div class="certificate-footer">
        <div class="signature-box">
            <span class="signature-label">إمضاء رئيس كتابة الضبط:</span>
            <div class="signature-line">{{ \App\Models\Setting::get('chief_name', 'رئيس كتابة الضبط') }}</div>
        </div>
        <div></div>
        <div class="stamp-box">مكان الختم</div>
    </div>

    <div class="certificate-note">
        نسخة أصلية صالحة للاستخدام الإداري.
    </div>
</div>
