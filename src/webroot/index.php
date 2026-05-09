<?php
declare(strict_types=1);

$host = getenv('MYSQL_HOST') ?: 'try-db';
$port = (int) (getenv('MYSQL_PORT') ?: '3306');
$database = getenv('MYSQL_DATABASE') ?: 'app';
$user = getenv('MYSQL_USER') ?: 'user';
$password = getenv('MYSQL_PASSWORD') ?: 'pass';

$dsn = sprintf('mysql:host=%s;port=%d;dbname=%s', $host, $port, $database);
$connectionError = null;
$serverVariables = [];
$databaseVariables = [];

$runtimeVersions = [
    'php_version' => PHP_VERSION,
];

if (function_exists('shell_exec')) {
    $composerVersion = shell_exec('composer --version --no-ansi 2>&1');

    if ($composerVersion === null) {
        $runtimeVersions['composer_version'] = 'unknown';
    } elseif (preg_match('/Composer version\s+([^\s]+)/i', $composerVersion, $matches) === 1) {
        $runtimeVersions['composer_version'] = $matches[1];
    } else {
        $runtimeVersions['composer_version'] = trim($composerVersion);
    }
} else {
    $runtimeVersions['composer_version'] = 'unknown';
}

$xdebugLoaded = extension_loaded('xdebug');
$xdebugModes = function_exists('xdebug_info') ? xdebug_info('mode') : [];

$runtimeVersions['xdebug_version'] = $xdebugLoaded
    ? (string) phpversion('xdebug')
    : 'not installed';
$runtimeVersions['xdebug_status'] = !$xdebugLoaded
    ? 'disabled'
    : ($xdebugModes === [] ? 'loaded (off)' : 'enabled');
$runtimeVersions['xdebug_mode'] = !$xdebugLoaded || $xdebugModes === []
    ? 'off'
    : implode(', ', $xdebugModes);

try {
    $pdo = new PDO(
        $dsn,
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );

    $serverVariables = $pdo
        ->query(
            "SHOW VARIABLES WHERE Variable_name IN (
                'character_set_server',
                'collation_server',
                'character_set_database',
                'collation_database'
            )"
        )
        ->fetchAll();

    $databaseVariables = $pdo
        ->query(
            "SELECT
                DATABASE() AS current_database,
                @@character_set_connection AS character_set_connection,
                @@collation_connection AS collation_connection,
                @@version AS mysql_version"
        )
        ->fetch() ?: [];
} catch (PDOException $e) {
    $connectionError = $e->getMessage();
}

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$databaseSummary = [
    'dsn' => $dsn,
    'connection_status' => $connectionError === null ? 'succeeded' : 'failed',
];

if ($connectionError !== null) {
    $databaseSummary['connection_error'] = $connectionError;
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>PHP Runtime and MySQL Check</title>
  <style>
    body { font-family: sans-serif; margin: 2rem; line-height: 1.5; }
    table { border-collapse: collapse; width: 100%; max-width: 720px; margin-bottom: 1.5rem; }
    th, td { border: 1px solid #ccc; padding: 0.5rem 0.75rem; text-align: left; }
    th { background: #f5f5f5; }
    .ok { color: #0a7a2f; }
    .ng { color: #b00020; }
    code { background: #f5f5f5; padding: 0.1rem 0.3rem; }
  </style>
</head>
<body>
  <h1>PHP Runtime and MySQL Check</h1>

  <h2>Runtime versions</h2>
  <table>
    <tbody>
      <?php foreach ($runtimeVersions as $key => $value): ?>
        <tr>
          <th><?= h((string) $key) ?></th>
          <td><?= h((string) $value) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <h2>Database</h2>
  <table>
    <tbody>
      <?php foreach ($databaseSummary as $key => $value): ?>
        <tr>
          <th><?= h((string) $key) ?></th>
          <td><?= h((string) $value) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <?php if ($connectionError === null): ?>
    <h2>Server variables</h2>
    <table>
      <thead>
        <tr>
          <th>Variable</th>
          <th>Value</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($serverVariables as $row): ?>
          <tr>
            <td><?= h((string) $row['Variable_name']) ?></td>
            <td><?= h((string) $row['Value']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <h2>Connection info</h2>
    <table>
      <tbody>
        <?php foreach ($databaseVariables as $key => $value): ?>
          <tr>
            <th><?= h((string) $key) ?></th>
            <td><?= h((string) $value) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>
</body>
</html>
