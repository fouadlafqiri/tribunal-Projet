@php
    $employee = $employee ?? null;
    $documentDate = $documentDate ?? now()->format('d/m/Y');
@endphp

<x-certificates.document :certificateNumber="$certificateNumber ?? null" :documentDate="$documentDate" :certificateType="$certificateType">
    <h2>إشعار بالتغيب</h2>
    <p>إلى من يهمه الأمر،</p>
    <p>يُعلم أن السيد/ة <strong>{{ $employee->nom_complet ?? '' }}</strong> برقم التأجير <strong>{{ $employee->matricule ?? '' }}</strong> تغيب عن عمله بتاريخ <strong>{{ $documentDate }}</strong> من دون ترخيص سابق.</p>
    <p>ويقدم هذا الإشعار لاتخاذ الإجراءات الإدارية اللازمة.</p>
</x-certificates.document>
