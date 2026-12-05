<?php
declare(strict_types=1);

const MAKS_SKS = 24;
const BOBOT = ['A'=>4.0,'A-'=>3.7,'B+'=>3.3,'B'=>3.0,'B-'=>2.7,'C+'=>2.3,'C'=>2.0,'D'=>1.0,'E'=>0.0];

function env(string $k, string $default = ''): string {
    $v = getenv($k);
    return ($v === false || $v === '') ? $default : $v;
}

function periode(): string { return env('PERIODE', '2026/2027 Ganjil'); }

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            env('MYSQLHOST', '127.0.0.1'), env('MYSQLPORT', '3306'), env('MYSQLDATABASE', 'siakad'));
        $pdo = new PDO($dsn, env('MYSQLUSER', 'root'), env('MYSQLPASSWORD'), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}

function q(string $sql, array $params = []): PDOStatement {
    $s = db()->prepare($sql);
    $s->execute($params);
    return $s;
}

function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function redirect(string $page, string $pesan = '', string $tipe = 'success'): never {
    if ($pesan !== '') $_SESSION['flash'] = [$tipe, $pesan];
    header('Location: ?p=' . $page);
    exit;
}

function csrf(): string {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function post(string $k): string {
    $v = $_POST[$k] ?? '';
    return is_string($v) ? trim($v) : '';
}

function wajib_role(string ...$roles): array {
    $u = $_SESSION['user'] ?? null;
    if (!$u) redirect('login');
    if (!in_array($u['role'], $roles, true)) { http_response_code(403); exit('Akses ditolak'); }
    return $u;
}

function ipk(array $baris): string {
    $sks = 0; $mutu = 0.0;
    foreach ($baris as $b) {
        if ($b['nilai'] === null) continue;
        $sks += (int)$b['sks'];
        $mutu += BOBOT[$b['nilai']] * (int)$b['sks'];
    }
    return $sks ? number_format($mutu / $sks, 2) : '-';
}
