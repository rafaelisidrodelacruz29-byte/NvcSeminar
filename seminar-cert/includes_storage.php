<?php
declare(strict_types=1);

const DATA_DIR = __DIR__ . '/data';
const REG_FILE = DATA_DIR . '/registrations.json';

const SESSIONS = [
    'morning' => [
        'label' => 'Morning Session',
        'time'  => '8:00 AM to 12:00 NN',
        'focus' => 'Food Safety',
    ],
    'afternoon' => [
        'label' => 'Afternoon Session',
        'time'  => '1:00 PM to 5:00 PM',
        'focus' => 'Cyber Hygiene',
    ],
];

const COURSES = [
    'Hospitality Management',
    'Tourism Management',
    'Hospitality Services Technology',
    'Hospitality Technology',
];

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function normalize_session(?string $session): string
{
    $key = strtolower(trim((string) $session));
    return array_key_exists($key, SESSIONS) ? $key : 'morning';
}

function load_registrations(): array
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0750, true);
    }

    if (!file_exists(REG_FILE)) {
        return [];
    }

    $fp = fopen(REG_FILE, 'rb');
    if ($fp === false) {
        return [];
    }

    flock($fp, LOCK_SH);
    $raw = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    if ($raw === false || trim($raw) === '') {
        return [];
    }

    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function save_registration(array $entry): bool
{
    if (!is_dir(DATA_DIR)) {
        mkdir(DATA_DIR, 0750, true);
    }

    $fp = fopen(REG_FILE, 'cb+');
    if ($fp === false) {
        return false;
    }

    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        return false;
    }

    rewind($fp);
    $raw = stream_get_contents($fp);
    $records = [];
    if ($raw !== false && trim($raw) !== '') {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            $records = $decoded;
        }
    }

    $records[$entry['id']] = $entry;
    $json = json_encode($records, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    ftruncate($fp, 0);
    rewind($fp);
    $written = fwrite($fp, (string) $json);
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    return $written !== false;
}

function find_registration_by_id(string $id): ?array
{
    if (!preg_match('/^[a-f0-9]{12}$/', $id)) {
        return null;
    }
    $records = load_registrations();
    return $records[$id] ?? null;
}

function find_existing_registration(string $name, string $course, string $session): ?array
{
    $normName = mb_strtolower((string) preg_replace('/\s+/', ' ', trim($name)));
    $records = load_registrations();

    foreach ($records as $row) {
        $rowName = mb_strtolower((string) preg_replace('/\s+/', ' ', trim((string) ($row['name'] ?? ''))));
        if (
            $rowName === $normName &&
            ($row['course'] ?? '') === $course &&
            ($row['session'] ?? '') === $session
        ) {
            return $row;
        }
    }
    return null;
}