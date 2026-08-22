<?php

require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = App\Support\EnvFile::get('LICENSE_ADMIN_EMAIL') ?: 'admin@hushmand.tech';
$password = App\Support\EnvFile::get('LICENSE_ADMIN_PASSWORD') ?: 'Farhad@P@ssw0rd@1161997';

$user = App\Models\User::query()->where('email', $email)->first();

echo 'email='.$email.PHP_EOL;
echo 'user='.($user ? 'yes' : 'no').PHP_EOL;
echo 'envfile_password_len='.strlen($password).PHP_EOL;
echo 'config_password_len='.strlen((string) config('license.admin_password')).PHP_EOL;

if ($user) {
    echo 'hash_check='.(Illuminate\Support\Facades\Hash::check($password, $user->password) ? 'yes' : 'no').PHP_EOL;
    echo 'auth_attempt='.(Illuminate\Support\Facades\Auth::attempt(['email' => $email, 'password' => $password]) ? 'yes' : 'no').PHP_EOL;
}
