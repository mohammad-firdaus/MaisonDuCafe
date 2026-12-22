<?php
/*
 * DATABASE BACKUP AND RESTORE (coffee_shop_db)
 *
 * Run in a terminal, in the folder that holds this file. MySQL must be running.
 * If Windows says php is not recognized, use C:\xampp\php\php.exe instead of php.
 *
 * BACK UP
 *   1. php backup.php
 *   2. Check that the row counts look right.
 *   3. Copy the new file from the backups folder to a USB or external drive.
 *   Do this before every database change. Only the database is saved, not code or images.
 *
 * RESTORE (anything added after the backup was made will be lost from the live database)
 *   1. Stop Apache so no orders come in. Leave MySQL running.
 *   2. php backup.php restore            lists the backups
 *   3. php backup.php restore <file>     asks you to type the database name, saves the
 *                                        current data, then restores the backup
 *   4. Compare the row counts with those from the backup, then start Apache and log in.
 *   To undo, restore the "_before-restore" file the same way.
 *
 * TEST A BACKUP without touching the live database
 *   php backup.php restore <file> --into=coffee_shop_test
 *
 * IF THE CURRENT DATABASE IS TOO DAMAGED TO BACK UP
 *   Add --no-safety-backup to the restore. The current data cannot be recovered afterwards.
 *
 * SETTINGS
 *   Login: root with no password (XAMPP default). For any other login, create
 *   backups/mysql.cnf containing:
 *       [client]
 *       user="your_user"
 *       password="your_password"
 *   If mysqldump is not found, set MYSQL_BIN to the folder that contains it.
 *
 * Backups contain customer details. Do not commit or share them.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

const DB_NAME = 'coffee_shop_db';
const BACKUP_DIR = __DIR__ . DIRECTORY_SEPARATOR . 'backups';
const LOGIN_FILE = BACKUP_DIR . DIRECTORY_SEPARATOR . 'mysql.cnf'; // optional

date_default_timezone_set('Asia/Kuala_Lumpur'); // used in backup file names

function stop(string $message): void
{
    fwrite(STDERR, "\nFAILED: $message\n");
    exit(1);
}

// Backups hold customer data, so keep them out of the browser and out of Git
function prepare_folder(): void
{
    if (!is_dir(BACKUP_DIR) && !mkdir(BACKUP_DIR, 0700, true)) {
        stop('Could not create ' . BACKUP_DIR);
    }
    $protect = [
        '.htaccess' => "Require all denied\n",
        '.gitignore' => "*\n",
    ];
    foreach ($protect as $name => $content) {
        $path = BACKUP_DIR . DIRECTORY_SEPARATOR . $name;
        if (!file_exists($path) && file_put_contents($path, $content) === false) {
            stop("Could not create $path");
        }
    }
}

// Finds a MySQL/MariaDB program in MYSQL_BIN, PATH, or the usual XAMPP/Laragon/MAMP folders
function find_program(array $names): string
{
    $folders = array_merge(
        array_filter([(string) getenv('MYSQL_BIN')]),
        explode(PATH_SEPARATOR, (string) getenv('PATH')),
        ['C:/xampp/mysql/bin', '/Applications/XAMPP/xamppfiles/bin', '/opt/lampp/bin', '/Applications/MAMP/Library/bin'],
        glob('C:/laragon/bin/mysql/*/bin') ?: []
    );
    $extension = PHP_OS_FAMILY === 'Windows' ? '.exe' : '';
    foreach ($folders as $folder) {
        foreach ($names as $name) {
            $path = rtrim($folder, '/\\') . DIRECTORY_SEPARATOR . $name . $extension;
            if (is_file($path)) {
                return $path;
            }
        }
    }
    stop("Could not find $names[0]. Set MYSQL_BIN to the folder that contains it.");
}

// Runs a program and returns [exit code, output]. Errors go straight to the screen.
function run(array $names, array $arguments, ?string $inputFile = null): array
{
    // The login option has to come first
    $login = is_file(LOGIN_FILE) ? '--defaults-extra-file=' . LOGIN_FILE : '--user=root';
    $command = array_merge([find_program($names), $login, '--default-character-set=utf8mb4'], $arguments);
    $input = $inputFile === null ? ['pipe', 'r'] : ['file', $inputFile, 'r'];
    $process = proc_open($command, [0 => $input, 1 => ['pipe', 'w'], 2 => STDERR], $pipes);
    if (!is_resource($process)) {
        stop("Could not start $command[0]");
    }
    if (isset($pipes[0])) {
        fclose($pipes[0]);
    }
    $output = stream_get_contents($pipes[1]);
    fclose($pipes[1]);
    return [proc_close($process), $output];
}

function query(string $sql): string
{
    [$code, $output] = run(['mysql', 'mariadb'], ['--batch', '--skip-column-names', "--execute=$sql"]);
    if ($code !== 0) {
        stop('The database query failed. Is MySQL running, and is the login correct?');
    }
    return trim($output);
}

function database_exists(string $database): bool
{
    return query("SELECT COUNT(*) FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = '$database'") === '1';
}

// mysqldump writes this line last, so a file without it was cut short
function is_complete(string $file): bool
{
    $handle = fopen($file, 'rb');
    fseek($handle, -min(200, filesize($file)), SEEK_END);
    $end = stream_get_contents($handle);
    fclose($handle);
    return strpos($end, '-- Dump completed') !== false;
}

function create_backup(string $database, string $label = ''): string
{
    prepare_folder();
    $base = BACKUP_DIR . DIRECTORY_SEPARATOR . $database . '_' . date('Y-m-d_His') . $label;
    $file = "$base.sql";
    for ($i = 2; file_exists($file); $i++) { // never overwrite an earlier backup
        $file = "{$base}_$i.sql";
    }
    $partial = $file . '.partial';
    [$code] = run(['mysqldump', 'mariadb-dump'], [
        '--single-transaction', // consistent copy while the shop stays online
        '--no-tablespaces',
        '--hex-blob',
        "--result-file=$partial",
        $database,
    ]);
    if ($code !== 0 || !is_file($partial) || !is_complete($partial)) {
        if (is_file($partial)) {
            unlink($partial);
        }
        stop('The backup was not created.');
    }
    if (!rename($partial, $file)) {
        stop("Could not rename $partial");
    }
    chmod($file, 0600);
    return $file;
}

function print_row_counts(string $database): void
{
    $tables = query("SELECT TABLE_NAME FROM information_schema.TABLES
        WHERE TABLE_SCHEMA = '$database' AND TABLE_TYPE = 'BASE TABLE' ORDER BY TABLE_NAME");
    echo "Rows in $database:\n";
    foreach (preg_split('/\R/', $tables, -1, PREG_SPLIT_NO_EMPTY) as $table) {
        echo '  ' . str_pad($table, 20) . query("SELECT COUNT(*) FROM `$database`.`$table`") . "\n";
    }
}

function make_backup(): void
{
    $file = create_backup(DB_NAME);
    echo "Backup saved: $file (" . number_format(filesize($file) / 1024, 1) . " KB)\n";
    print_row_counts(DB_NAME);
}

function restore(array $arguments): void
{
    $name = null;
    $target = DB_NAME;
    $safetyBackup = true;
    foreach ($arguments as $argument) {
        if (strpos($argument, '--into=') === 0) {
            $target = substr($argument, 7);
        } elseif ($argument === '--no-safety-backup') {
            $safetyBackup = false;
        } elseif ($argument[0] !== '-' && $name === null) {
            $name = $argument;
        } else {
            stop("Unknown option: $argument");
        }
    }

    if ($name === null) {
        $files = glob(BACKUP_DIR . '/*.sql') ?: [];
        echo $files ? "Backups:\n" : "No backups yet. Run: php backup.php\n";
        foreach ($files as $path) {
            echo '  ' . basename($path) . "\n";
        }
        return;
    }

    $systemDatabases = ['mysql', 'sys', 'information_schema', 'performance_schema', 'phpmyadmin'];
    if (!preg_match('/^[A-Za-z0-9_]{1,64}$/', $target) || in_array(strtolower($target), $systemDatabases, true)) {
        stop("Not an allowed database name: $target");
    }

    $file = is_file($name) ? $name : BACKUP_DIR . DIRECTORY_SEPARATOR . $name;
    if (!is_file($file)) {
        stop("Backup not found: $name");
    }
    if (!is_complete($file)) {
        stop('This backup file is incomplete. Nothing was changed. Choose another one.');
    }

    $exists = database_exists($target);
    echo "Backup:   $file\nDatabase: $target\n";
    echo $exists ? "Everything now in $target will be REPLACED.\n" : "$target will be created.\n";
    echo "Type the database name to continue: ";
    if (trim((string) fgets(STDIN)) !== $target) {
        stop('The name did not match. Nothing was changed.');
    }

    $safetyFile = null;
    $charset = 'utf8mb4';
    if ($exists) {
        if ($safetyBackup) {
            $safetyFile = create_backup($target, '_before-restore');
            echo "Current data saved first: $safetyFile\n";
        }
        $charset = query("SELECT CONCAT(DEFAULT_CHARACTER_SET_NAME, ' COLLATE ', DEFAULT_COLLATION_NAME)
            FROM information_schema.SCHEMATA WHERE SCHEMA_NAME = '$target'");
    }

    query("DROP DATABASE IF EXISTS `$target`; CREATE DATABASE `$target` CHARACTER SET $charset");
    [$code] = run(['mysql', 'mariadb'], [$target], $file);
    if ($code !== 0) {
        stop("The restore did not finish, so $target is incomplete."
            . ($safetyFile ? "\nTo go back to the data from before, run:\n  php backup.php restore " . basename($safetyFile)
                . ($target === DB_NAME ? '' : " --into=$target") : ''));
    }

    echo "Restore finished.\n";
    print_row_counts($target);
}

$command = $argv[1] ?? 'backup';
if ($command === 'backup' && $argc <= 2) {
    make_backup();
} elseif ($command === 'restore') {
    restore(array_slice($argv, 2));
} else {
    stop('Use "php backup.php" or "php backup.php restore <file>".');
}
