@php
    $employee = $employee ?? null;
    $documentDate = $documentDate ?? now()->format('d/m/Y');
@endphp

<x-certificates.document :certificateNumber="$certificateNumber ?? null" :documentDate="$documentDate" :certificateType="$certificateType">
    <h2>طلب إذن بالتغيب</h2>
    <p>أتقدم أنا السيد/ة <strong>{{ $employee->nom_complet ?? '' }}</strong> برقم التأجير <strong>{{ $employee->matricule ?? '' }}</strong> بطلب إذن للتغيب عن العمل بتاريخ <strong>{{ $documentDate }}</strong> لأسباب خاصة.</p>
    <p>وأتعهد بتقديم الوثائق المطلوبة عند طلبها.</p>
</x-certificates.document>
