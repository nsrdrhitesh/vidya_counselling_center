<?php
declare(strict_types=1);
// Install only in private vidya-app, then execute through hPanel's PHP cron.
// No HTTP execution, shell, arbitrary migrations, reset or key generation.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$private = __DIR__;
$marker = $private.'/approved-upgrade-20261207-complete.json';
if (is_file($marker)) { echo "Approved upgrade already complete.\n"; exit; }
$lock = fopen($private.'/approved-upgrade-20261207.lock', 'c');
if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) exit;
chmod($private.'/approved-upgrade-20261207.lock', 0600);
try {
    $settingsFile = $private.'/deployment-settings.json';
    $settings = json_decode(file_get_contents($settingsFile), true, 512, JSON_THROW_ON_ERROR);
    $baseline = json_decode(file_get_contents($private.'/approved-schema-20261207.json'), true, 512, JSON_THROW_ON_ERROR);
    ksort($baseline);
    $fingerprint = hash('sha256', json_encode($baseline, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
    if (!hash_equals('4b586bc742a35afb199caa962b56886f420a8d338dfeca41ff69ec6d61896265', $fingerprint)) throw new RuntimeException('Unexpected upgrade fingerprint.');
    $approvedPath = 'database/migrations/2026_12_04_000001_add_iq_aptitude_service.php';
    if (count($baseline) !== 8 || !isset($baseline[$approvedPath]) || !hash_equals($baseline[$approvedPath], hash_file('sha256', $private.'/approved-iq-migration.php')))
        throw new RuntimeException('Approved migration integrity check failed.');
    if (!in_array($settings['schema_fingerprint'], ['5200a908b68e8596813c8d3d73fdcfb976c376a503ec39e12353a1c481672ee8', $fingerprint], true))
        throw new RuntimeException('Unexpected existing schema approval.');
    require $private.'/deployment-runtime/ManagedRelease.php';
    $selected = \VidyaDeployment\ManagedRelease::select($private);
    require $selected['root'].'/vendor/autoload.php';
    $app = require $selected['root'].'/bootstrap/app.php';
    $app->useEnvironmentPath($selected['environment']);
    $app->useStoragePath($selected['storage']);
    $app->usePublicPath(dirname($private).'/public_html');
    $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    if (\Illuminate\Support\Facades\DB::connection()->getDatabaseName() !== 'u414085280_vidyaapp' || !$app->environment('production'))
        throw new RuntimeException('Unexpected target environment or database.');
    $env = $selected['environment'].'/.env';
    $envHash = hash_file('sha256', $env);
    $tables = ['users','posts','comments','inquiries','reviews','media'];
    $counts = [];
    foreach ($tables as $table) $counts[$table] = \Illuminate\Support\Facades\DB::table($table)->count();
    \Illuminate\Support\Facades\DB::transaction(function () use ($private, $baseline, $approvedPath, $tables, $counts) {
        $done = \Illuminate\Support\Facades\DB::table('migrations')->pluck('migration')->all();
        foreach ($baseline as $path=>$hash) {
            $name = basename($path, '.php');
            if ($path !== $approvedPath && !in_array($name, $done, true)) throw new RuntimeException('Previous migration baseline incomplete.');
        }
        $name = basename($approvedPath, '.php');
        if (!in_array($name, $done, true)) {
            $migration = require $private.'/approved-iq-migration.php';
            $migration->up();
            \Illuminate\Support\Facades\DB::table('migrations')->insert(['migration'=>$name, 'batch'=>1+(int)\Illuminate\Support\Facades\DB::table('migrations')->max('batch')]);
        }
        foreach ($tables as $table) if (\Illuminate\Support\Facades\DB::table($table)->count() !== $counts[$table]) throw new RuntimeException('Unrelated record count changed.');
    });
    if (!hash_equals($envHash, hash_file('sha256', $env))) throw new RuntimeException('Environment changed unexpectedly.');
    copy($settingsFile, $private.'/deployment-settings-before-20261207.json');
    chmod($private.'/deployment-settings-before-20261207.json', 0600);
    $settings['schema_fingerprint'] = $fingerprint;
    $temporary = $settingsFile.'.approved.tmp';
    file_put_contents($temporary, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR), LOCK_EX);
    chmod($temporary, 0600);
    if (!rename($temporary, $settingsFile)) throw new RuntimeException('Schema approval could not be saved.');
    file_put_contents($marker, json_encode(['status'=>'complete','migration'=>basename($approvedPath,'.php'),'schema_fingerprint'=>$fingerprint,'environment_preserved'=>true,'unrelated_counts_preserved'=>true,'completed_at'=>gmdate('c')], JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR), LOCK_EX);
    chmod($marker, 0600);
    echo "Approved IQ/Aptitude data migration complete; existing content and environment preserved.\n";
} catch (Throwable $error) {
    file_put_contents($private.'/approved-upgrade-20261207-error.txt', get_class($error).': '.$error->getMessage());
    chmod($private.'/approved-upgrade-20261207-error.txt', 0600);
    throw $error;
} finally { flock($lock, LOCK_UN); fclose($lock); }
