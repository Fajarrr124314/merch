<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Submission;
use App\Models\StoreChecklist;

$user = User::where('store_name', 'like', '%Karawang%')->first();

if ($user) {
    $subCount = Submission::where('user_id', $user->id)->delete();
    $chkCount = StoreChecklist::where('user_id', $user->id)->delete();
    echo "BERHASIL MENGHAPUS DATA KARAWANG:\n";
    echo "- Submission dihapus: {$subCount}\n";
    echo "- Checklist dihapus: {$chkCount}\n";
} else {
    echo "User Yogya Karawang tidak ditemukan.\n";
}
