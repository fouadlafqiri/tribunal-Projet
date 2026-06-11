@php
    $employee = $employee ?? null;
    $documentDate = $documentDate ?? now()->format('d/m/Y');
@endphp

<x-certificates.document :certificateNumber="$certificateNumber ?? null" :documentDate="$documentDate" :certificateType="$certificateType">
    <h2>ورقة الإرسال</h2>
    <p>إلى السيد/ة المعني/ة بالأمر،</p>
    <p>يرفق بهذه الورقة المستندات المتعلقة بالسيد/ة <strong>{{ $employee->nom_complet ?? '' }}</strong> برقم التأجير <strong>{{ $employee->matricule ?? '' }}</strong> إلى الجهة المختصة.</p>
    <p>تاريخ الإرسال: <strong>{{ $documentDate }}</strong>.</p>
</x-certificates.document>
