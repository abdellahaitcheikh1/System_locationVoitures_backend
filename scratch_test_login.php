<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$req = new Illuminate\Http\Request();
$req->replace(['email' => 'adminyassin@gmail.com', 'password' => 'aaa']);

$controller = new App\Http\Controllers\AdminController();
$res = $controller->Login($req);

echo "Status Code: " . $res->getStatusCode() . "\n";
echo "Response: " . json_encode($res->getData()) . "\n\n";

// Test manager
$reqManager = new Illuminate\Http\Request();
$reqManager->replace(['email' => 'manager@gmail.com', 'password' => 'aaa']);
$resManager = $controller->Login($reqManager);

echo "Manager Status Code: " . $resManager->getStatusCode() . "\n";
echo "Manager Response: " . json_encode($resManager->getData()) . "\n\n";

// Test inactive manager
$managerUser = App\Models\Utilisateur::where('email', 'manager@gmail.com')->first();
$managerUser->status = 'non actif';
$managerUser->save();

$resInactive = $controller->Login($reqManager);
echo "Inactive Manager Status Code: " . $resInactive->getStatusCode() . "\n";
echo "Inactive Manager Response: " . json_encode($resInactive->getData()) . "\n\n";

// Restore active status
$managerUser->status = 'actif';
$managerUser->save();




