<?php

require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = App\Models\User::query()->where('email', 'admin@hushmand.tech')->first();
$ok = $user && Illuminate\Support\Facades\Hash::check('Farhad@P@ssw0rd@1161997', $user->password);
echo $ok ? "password ok\n" : "password fail\n";
