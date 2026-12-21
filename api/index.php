<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/response.php';
require_once dirname(__DIR__) . '/includes/auth.php';
require_once dirname(__DIR__) . '/includes/validation.php';
require_once dirname(__DIR__) . '/includes/omniroute.php';

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
if ($method === 'POST' && isset($_POST['_method'])) {
    $method = strtoupper((string)$_POST['_method']);
}
$route = trim((string)($_GET['route'] ?? ''), '/');
if ($route === '') {
    $route = trim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
    $marker = 'api/';
    $pos = strpos($route, $marker);
    $route = $pos !== false ? substr($route, $pos + strlen($marker)) : '';
    $route = preg_replace('#^index\.php/#', '', $route);
}
$segments = $route === '' ? [] : explode('/', $route);

$rawBody = file_get_contents('php://input');
$body = $rawBody ? json_decode($rawBody, true) : [];
if (!is_array($body)) {
    json_error('Body JSON tidak valid.', 400);
}
$input = array_merge($_POST, $body);

try {
    if ($segments === ['auth', 'login'] && $method === 'POST') {
        $username = cleanText($input['username'] ?? '');
        $password = (string)($input['password'] ?? '');
        if (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username) || mb_strlen($password) < 8 || mb_strlen($password) > 255) {
            json_error('Nama pengguna atau kata sandi tidak valid.', 422);
        }
        $stmt = $pdo->prepare('SELECT id, username, password_hash, full_name, role, is_active FROM users WHERE username = ?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if (!$user || !(int)$user['is_active'] || !password_verify($password, $user['password_hash'])) {
            json_error('Nama pengguna atau kata sandi salah.', 401);
        }
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'username' => $user['username'],
            'full_name' => $user['full_name'],
            'role' => $user['role'],
        ];
        json_response(['success' => true, 'message' => 'Login berhasil.', 'user' => $_SESSION['user']]);
    }

    if ($segments === ['auth', 'logout'] && $method === 'POST') {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        json_response(['success' => true, 'message' => 'Logout berhasil.']);
    }

    requireLogin();

    if ($segments === ['ai', 'status'] && $method === 'GET') {
        json_response([
            'success' => true,
            'data' => [
                'enabled' => (bool)($config['ai_enabled'] ?? true),
                'endpoint_configured' => trim((string)$config['omniroute']['endpoint']) !== '',
                'api_key_configured' => trim((string)$config['omniroute']['api_key']) !== '',
                'model_configured' => trim((string)$config['omniroute']['model']) !== '',
                'model' => trim((string)$config['omniroute']['model']),
            ],
        ]);
    }

    if ($segments === ['ai', 'toggle'] && $method === 'POST') {
        $enabled = ($input['enabled'] ?? false) === true;
        $envPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . '.env';
        $lines = is_readable($envPath) ? file($envPath, FILE_IGNORE_NEW_LINES) : [];
        $found = false;
        $updated = [];
        foreach ($lines as $line) {
            if (str_starts_with(trim($line), 'AI_ENABLED=')) {
                $updated[] = 'AI_ENABLED=' . ($enabled ? 'true' : 'false');
                $found = true;
            } else {
                $updated[] = $line;
            }
        }
        if (!$found) {
            $updated[] = 'AI_ENABLED=' . ($enabled ? 'true' : 'false');
        }
        if (!is_writable($envPath) && file_exists($envPath)) {
            json_error('Konfigurasi AI tidak dapat ditulis.', 500);
        }
        if (file_put_contents($envPath, implode(PHP_EOL, $updated) . PHP_EOL, LOCK_EX) === false) {
            json_error('Konfigurasi AI tidak dapat disimpan.', 500);
        }
        json_response([
            'success' => true,
            'message' => $enabled ? 'AI berhasil diaktifkan.' : 'AI berhasil dinonaktifkan.',
            'data' => ['enabled' => $enabled],
        ]);
    }

    if ($segments === ['dashboard'] && $method === 'GET') {
        $today = $pdo->query("SELECT COUNT(*) FROM visits WHERE DATE(arrived_at) = CURDATE()")->fetchColumn();
        $active = $pdo->query("SELECT COUNT(*) FROM visits WHERE status IN ('menunggu','diperiksa')")->fetchColumn();
        $emergency = $pdo->query("SELECT COUNT(*) FROM visits WHERE status='menunggu' AND urgency='darurat'")->fetchColumn();
        $queue = $pdo->query("SELECT v.id, p.name AS pet_name, o.name AS owner_name, o.phone, v.urgency, v.status, v.arrived_at
            FROM visits v JOIN pets p ON p.id=v.pet_id JOIN owners o ON o.id=p.owner_id
            WHERE v.status IN ('menunggu','diperiksa')
            ORDER BY FIELD(v.urgency,'darurat','sedang','rendah'), v.arrived_at ASC LIMIT 10")->fetchAll();
        json_response([
            'success' => true,
            'data' => [
                'today_visits' => (int)$today,
                'active_visits' => (int)$active,
                'emergency_waiting' => (int)$emergency,
                'queue' => $queue,
            ],
        ]);
    }

    if ($segments === ['owners'] && $method === 'GET') {
        $q = cleanText($_GET['q'] ?? '');
        if ($q === '') {
            $stmt = $pdo->query('SELECT id,name,phone FROM owners ORDER BY name ASC');
            json_response(['success' => true, 'data' => $stmt->fetchAll()]);
        }
        $stmt = $pdo->prepare('SELECT id,name,phone FROM owners WHERE name LIKE ? OR phone LIKE ? ORDER BY name ASC LIMIT 30');
        $like = '%' . $q . '%';
        $stmt->execute([$like, $like]);
        json_response(['success' => true, 'data' => $stmt->fetchAll()]);
    }

    if ($segments === ['pets'] && $method === 'GET') {
        $q = cleanText($_GET['q'] ?? '');
        $sql = 'SELECT p.id,p.name,p.species,p.age_years,p.owner_id,o.name AS owner_name,o.phone
                FROM pets p JOIN owners o ON o.id=p.owner_id';
        $params = [];
        if ($q !== '') {
            $sql .= ' WHERE p.name LIKE ? OR o.phone LIKE ? OR o.name LIKE ?';
            $like = '%' . $q . '%';
            $params = [$like, $like, $like];
        }
        $sql .= ' ORDER BY p.name ASC LIMIT 100';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        json_response(['success' => true, 'data' => $stmt->fetchAll()]);
    }

    if (count($segments) === 2 && $segments[0] === 'pets' && ctype_digit($segments[1]) && $method === 'GET') {
        $stmt = $pdo->prepare('SELECT p.id,p.name,p.species,p.age_years,p.owner_id,o.name AS owner_name,o.phone
            FROM pets p JOIN owners o ON o.id=p.owner_id WHERE p.id=?');
        $stmt->execute([(int)$segments[1]]);
        $pet = $stmt->fetch();
        if (!$pet) {
            json_error('Data hewan tidak ditemukan.', 404);
        }
        json_response(['success' => true, 'data' => $pet]);
    }

    if ($segments === ['pets'] && $method === 'POST') {
        $ownerName = requiredText($input['owner_name'] ?? '', 2, 100);
        $phone = requiredText($input['phone'] ?? '', 8, 20);
        $petName = requiredText($input['pet_name'] ?? '', 1, 100);
        $species = requiredText($input['species'] ?? '', 2, 50);
        $ageRaw = $input['age_years'] ?? null;
        $age = $ageRaw !== '' && $ageRaw !== null ? (float)$ageRaw : null;
        $errors = [];
        if (!$ownerName) $errors['owner_name'] = 'Nama pemilik wajib 2-100 karakter.';
        if (!$phone || !preg_match('/^[0-9 +()-]{8,20}$/', $phone)) $errors['phone'] = 'Nomor HP tidak valid.';
        if (!$petName) $errors['pet_name'] = 'Nama hewan wajib 1-100 karakter.';
        if (!$species) $errors['species'] = 'Jenis hewan wajib diisi.';
        if ($age !== null && ($age < 0 || $age > 100)) $errors['age_years'] = 'Umur tidak valid.';
        if ($errors) json_error('Validasi gagal.', 422, $errors);

        $pdo->beginTransaction();
        $stmt = $pdo->prepare('SELECT id FROM owners WHERE phone = ? LIMIT 1');
        $stmt->execute([$phone]);
        $owner = $stmt->fetch();
        if ($owner) {
            $ownerId = (int)$owner['id'];
            $stmt = $pdo->prepare('UPDATE owners SET name=? WHERE id=?');
            $stmt->execute([$ownerName, $ownerId]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO owners(name,phone) VALUES (?,?)');
            $stmt->execute([$ownerName, $phone]);
            $ownerId = (int)$pdo->lastInsertId();
        }
        $stmt = $pdo->prepare('INSERT INTO pets(owner_id,name,species,age_years) VALUES (?,?,?,?)');
        $stmt->execute([$ownerId, $petName, $species, $age]);
        $petId = (int)$pdo->lastInsertId();
        $pdo->commit();
        json_response(['success' => true, 'message' => 'Data hewan berhasil disimpan.', 'data' => ['id' => $petId]], 201);
    }

    if ($segments === ['ai', 'analyze'] && $method === 'POST') {
        $complaint = requiredText($input['complaint'] ?? '', 3, 5000);
        if (!$complaint) json_error('Keluhan wajib diisi antara 3-5000 karakter.', 422);
        $result = analyzeComplaint($config, $complaint);
        if (!$result['success']) json_error($result['message'], 502);
        json_response([
            'success' => true,
            'message' => 'Hasil AI perlu ditinjau pengguna sebelum disimpan.',
            'data' => [
                'summary' => $result['summary'],
                'suggested_urgency' => $result['suggested_urgency'],
                'review_required' => true,
            ],
        ]);
    }

    if ($segments === ['ai', 'chat'] && $method === 'POST') {
        $message = requiredText($input['message'] ?? '', 3, 2000);
        if (!$message) json_error('Pesan wajib diisi antara 3-2000 karakter.', 422);
        $result = chatOmniroute($config, $message);
        if (!$result['success']) json_error($result['message'], 502);
        json_response([
            'success' => true,
            'data' => ['answer' => $result['answer']],
        ]);
    }

    if ($segments === ['visits'] && $method === 'GET') {
        $status = cleanText($_GET['status'] ?? '');
        $q = cleanText($_GET['q'] ?? '');
        $allowedStatus = ['menunggu','diperiksa','selesai','batal'];
        $where = [];
        $params = [];
        if ($status !== '' && in_array($status, $allowedStatus, true)) {
            $where[] = 'v.status = ?';
            $params[] = $status;
        }
        if ($q !== '') {
            $where[] = '(p.name LIKE ? OR o.name LIKE ? OR o.phone LIKE ?)';
            $like = '%' . $q . '%';
            $params = array_merge($params, [$like, $like, $like]);
        }
        $sql = 'SELECT v.id,v.pet_id,p.name AS pet_name,p.species,o.name AS owner_name,o.phone,
                v.complaint,v.urgency,v.ai_summary,v.ai_suggested_urgency,v.ai_reviewed,
                v.status,v.cancellation_reason,v.arrived_at,v.status_updated_at
                FROM visits v JOIN pets p ON p.id=v.pet_id JOIN owners o ON o.id=p.owner_id';
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
        $sql .= " ORDER BY CASE WHEN v.status IN ('menunggu','diperiksa') THEN 0 ELSE 1 END,
                 FIELD(v.urgency,'darurat','sedang','rendah'), v.arrived_at ASC LIMIT 200";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        json_response(['success' => true, 'data' => $stmt->fetchAll()]);
    }

    if ($segments === ['visits'] && $method === 'POST') {
        $petId = filter_var($input['pet_id'] ?? null, FILTER_VALIDATE_INT);
        $complaint = requiredText($input['complaint'] ?? '', 3, 5000);
        $urgency = cleanText($input['urgency'] ?? '');
        $aiSummaryInput = cleanText($input['ai_summary'] ?? '');
        $aiSummary = $aiSummaryInput !== '' && mb_strlen($aiSummaryInput) <= 500 ? $aiSummaryInput : null;
        $aiSuggested = cleanText($input['ai_suggested_urgency'] ?? '');
        $aiReviewed = filter_var($input['ai_reviewed'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $allowedUrgency = ['rendah','sedang','darurat'];
        $errors = [];
        if (!$petId || $petId < 1) $errors['pet_id'] = 'Hewan wajib dipilih.';
        if (!$complaint) $errors['complaint'] = 'Keluhan wajib 3-5000 karakter.';
        if (!in_array($urgency, $allowedUrgency, true)) $errors['urgency'] = 'Urgensi harus rendah, sedang, atau darurat.';
        if ($aiSummaryInput !== '' && mb_strlen($aiSummaryInput) > 500) $errors['ai_summary'] = 'Ringkasan AI maksimal 500 karakter.';
        if (!$aiReviewed) $errors['ai_reviewed'] = 'Hasil AI harus ditinjau pengguna sebelum disimpan.';
        if ($errors) json_error('Validasi gagal.', 422, $errors);

        $stmt = $pdo->prepare('SELECT id FROM pets WHERE id=?');
        $stmt->execute([(int)$petId]);
        if (!$stmt->fetch()) json_error('Hewan tidak ditemukan.', 404);
        $stmt = $pdo->prepare('INSERT INTO visits(pet_id,complaint,urgency,ai_summary,ai_suggested_urgency,ai_reviewed,status,created_by)
                               VALUES (?,?,?,?,?,1,\'menunggu\',?)');
        $stmt->execute([
            (int)$petId,
            $complaint,
            $urgency,
            $aiSummary ?: null,
            in_array($aiSuggested, $allowedUrgency, true) ? $aiSuggested : null,
            (int)$_SESSION['user']['id'],
        ]);
        json_response(['success' => true, 'message' => 'Kunjungan berhasil didaftarkan.', 'data' => ['id' => (int)$pdo->lastInsertId()]], 201);
    }

    if (count($segments) === 3 && $segments[0] === 'visits' && ctype_digit($segments[1]) && $segments[2] === 'status' && $method === 'PATCH') {
        $status = cleanText($input['status'] ?? '');
        if (!in_array($status, ['menunggu','diperiksa','selesai'], true)) {
            json_error('Status harus menunggu, diperiksa, atau selesai.', 422);
        }
        $check = $pdo->prepare('SELECT id FROM visits WHERE id=? AND status<>\'batal\'');
        $check->execute([(int)$segments[1]]);
        if (!$check->fetch()) json_error('Kunjungan tidak ditemukan atau sudah dibatalkan.', 404);
        $stmt = $pdo->prepare('UPDATE visits SET status=?,status_updated_at=NOW() WHERE id=? AND status<>\'batal\'');
        $stmt->execute([$status, (int)$segments[1]]);
        json_response(['success' => true, 'message' => 'Status kunjungan diperbarui.']);
    }

    if (count($segments) === 3 && $segments[0] === 'visits' && ctype_digit($segments[1]) && $segments[2] === 'cancel' && $method === 'POST') {
        $reason = requiredText($input['reason'] ?? '', 3, 255);
        if (!$reason) json_error('Alasan pembatalan wajib 3-255 karakter.', 422);
        $stmt = $pdo->prepare('UPDATE visits SET status=\'batal\',cancellation_reason=?,cancelled_at=NOW(),cancelled_by=?,status_updated_at=NOW()
                               WHERE id=? AND status<>\'batal\'');
        $stmt->execute([$reason, (int)$_SESSION['user']['id'], (int)$segments[1]]);
        if ($stmt->rowCount() === 0) json_error('Kunjungan tidak ditemukan atau sudah dibatalkan.', 404);
        json_response(['success' => true, 'message' => 'Kunjungan ditandai batal dan tetap tersimpan.']);
    }

    json_error('Endpoint tidak ditemukan.', 404);
} catch (PDOException $e) {
    json_error('Terjadi kesalahan pada basis data.', 500);
}
