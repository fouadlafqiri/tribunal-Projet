<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$request = Illuminate\Http\Request::create('/certificates/preview', 'POST', [
    'employee_id' => 1,
    'certificate_type_id' => 5,
]);

$controller = app(App\Http\Controllers\CertificateController::class);
$response = $controller->preview($request);
if (method_exists($response, 'getContent')) {
    echo $response->getContent();
} else {
    echo (string) $response;
}
