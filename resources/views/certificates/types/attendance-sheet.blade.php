@php
    $employee = $employee ?? null;
    $documentDate = $documentDate ?? now()->format('d/m/Y');
@endphp

<x-certificates.document :certificateNumber="$certificateNumber ?? null" :documentDate="$documentDate" :certificateType="$certificateType">
    <h2>ورقة الحضور</h2>
    <p>تم تسجيل حضور السيد/ة <strong>{{ $employee->nom_complet ?? '' }}</strong> برقم التأجير <strong>{{ $employee->matricule ?? '' }}</strong> بوظيفة <strong>{{ $employee->fonction ?? '' }}</strong> بمصلحة <strong>{{ $employee->service ?? '' }}</strong> بتاريخ <strong>{{ $documentDate }}</strong>.</p>
    <p>وهذا التسجيل صادر عن إدارة المحكمة.</p>
</x-certificates.document>
