<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Hash;
use MoonShine\Laravel\Models\MoonshineUser;

require __DIR__.'/vendor/autoload.php';
$app = require __DIR__.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
if (! MoonshineUser::exists()) {
    $password = bin2hex(random_bytes(16));
    $email = 'admin@mtuci.test';
    $file = __DIR__.'/.admin.local';
    umask(0077);
    $handle = fopen($file, 'x');
    if (! $handle) {
        throw new RuntimeException('Credentials already exist');
    }
    fwrite($handle, $email.PHP_EOL.$password.PHP_EOL);
    fclose($handle);
    MoonshineUser::create(['name' => 'Администратор', 'email' => $email, 'password' => Hash::make($password), 'moonshine_user_role_id' => 1]);
}
