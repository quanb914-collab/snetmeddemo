<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Phương thức không hợp lệ.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$pdo = db();
if (!$pdo) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Chưa kết nối được MySQL.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$raw  = file_get_contents('php://input');
$data = json_decode($raw ?: '', true);
if (!is_array($data)) {
    $data = $_POST;
}

$fullName = trim((string)($data['fullname'] ?? ''));
$phone    = trim((string)($data['phone'] ?? ''));
$email    = trim((string)($data['email'] ?? ''));
$specName = trim((string)($data['specialty'] ?? ''));
$date     = trim((string)($data['date'] ?? ''));
$time     = trim((string)($data['time'] ?? ''));
$note     = trim((string)($data['note'] ?? ''));

if ($fullName === '' || $phone === '') {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Vui lòng nhập họ tên và số điện thoại.'], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $specialtyId = null;
    if ($specName !== '') {
        $stmtSpec = $pdo->prepare('SELECT id FROM specialties WHERE name = :name LIMIT 1');
        $stmtSpec->execute([':name' => $specName]);
        $row = $stmtSpec->fetch();
        if ($row) {
            $specialtyId = (int)$row['id'];
        }
    }

    $stmt = $pdo->prepare(
        'INSERT INTO appointments (full_name, phone, email, specialty_id, appointment_date, appointment_time, note)
         VALUES (:full_name, :phone, :email, :specialty_id, :appointment_date, :appointment_time, :note)'
    );
    $stmt->execute([
        ':full_name'        => $fullName,
        ':phone'            => $phone,
        ':email'            => filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null,
        ':specialty_id'     => $specialtyId,
        ':appointment_date' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : null,
        ':appointment_time' => ($time !== '' && $time !== 'Chọn giờ') ? $time : null,
        ':note'             => $note !== '' ? $note : null,
    ]);

    echo json_encode([
        'ok'      => true,
        'id'      => (int)$pdo->lastInsertId(),
        'message' => "Đã lưu lịch khám của {$fullName}.",
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Không lưu được lịch khám.'], JSON_UNESCAPED_UNICODE);
}