<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Employee;

$employees = Employee::all();
echo "employees count: " . $employees->count() . PHP_EOL;
foreach ($employees as $e) {
    echo "id={$e->id} email={$e->email} qr_code=" . ($e->qr_code ?? 'NULL') . PHP_EOL;
}
