<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CourrierEntrant;

$count = 0;
CourrierEntrant::all()->each(function($c) use (&$count) {
    $parts = explode('-', $c->numero_auto);
    $c->num_ordre = (int) end($parts);
    $c->save();
    $count++;
});
echo "Fixed $count records.\n";
