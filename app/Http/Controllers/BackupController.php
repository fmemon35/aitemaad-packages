<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Response;

class BackupController extends Controller
{
   public function backup()
{
    $dbHost = env('DB_HOST');
    $dbUser = env('DB_USERNAME');
    $dbPass = env('DB_PASSWORD');
    $dbName = env('DB_DATABASE');

    $mysqldumpPath = 'd:\\xampp\\mysql\\bin\\mysqldump.exe';

    $fileName = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
    $backupPath = storage_path('app/' . $fileName);

    // ===== COMMAND (FIXED VERSION) =====
    $command = "\"{$mysqldumpPath}\" "
        ."--user={$dbUser} "
        .($dbPass ? "--password={$dbPass} " : "")
        ."--host={$dbHost} "
        ."{$dbName} > \"{$backupPath}\" 2>&1";

    exec($command, $output, $result);

    if ($result !== 0 || !file_exists($backupPath) || filesize($backupPath)==0) {
        return back()->with('error','Backup failed.');
    }

    return response()->download($backupPath)->deleteFileAfterSend(true);
}
}
use Illuminate\Support\Facades\Artisan;

