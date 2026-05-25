<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$columns = App\Models\Column::all();
foreach ($columns as $column) {
    echo "ID: " . $column->id . "\n";
    echo "Title: " . $column->title . "\n";
    echo "Slug: " . $column->slug . "\n";
    echo "Image: " . $column->image . "\n";
    echo "---------------------------\n";
}
