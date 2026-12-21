<?php

function analyzeComplaint(array $config, string $complaint): array
{
    if (($config['ai_enabled'] ?? true) === false) {
        return ['success' => false, 'message' => 'Fitur AI sedang dinonaktifkan. Gunakan mode manual.'];
    }
    if ($config['omniroute']['api_key'] === '' || $config['omniroute']['model'] === '') {
        return [
            'success' => false,
            'message' => 'Konfigurasi OmniRoute belum diatur di server.',
        ];
    }

    $payload = [
        'model' => $config['omniroute']['model'],
        'messages' => [
            [
                'role' => 'system',
                'content' => 'Anda membantu petugas klinik hewan. Ringkas keluhan menjadi satu atau dua kalimat dalam bahasa Indonesia. Usulkan hanya urgensi: rendah, sedang, atau darurat. Jangan memberi diagnosis, penyebab kepastian, resep, dosis, atau nama obat. Format respons berupa JSON valid: {"summary":"...","suggested_urgency":"rendah|sedang|darurat"}.',
            ],
            ['role' => 'user', 'content' => $complaint],
        ],
        'temperature' => 0.2,
        'response_format' => ['type' => 'json_object'],
    ];

    if (!function_exists('curl_init')) {
        return ['success' => false, 'message' => 'Ekstensi cURL PHP belum aktif di server.'];
    }

    $ch = curl_init($config['omniroute']['endpoint']);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => $config['omniroute']['timeout'],
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $config['omniroute']['api_key'],
            'Content-Type: application/json',
            'Accept: application/json',
        ],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
    ]);

    $raw = curl_exec($ch);
    $curlError = curl_error($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($raw === false || $curlError !== '') {
        return ['success' => false, 'message' => 'OmniRoute tidak dapat dijangkau atau waktu tunggu habis.'];
    }
    if ($httpCode < 200 || $httpCode >= 300) {
        return ['success' => false, 'message' => 'OmniRoute mengembalikan HTTP error ' . $httpCode . '.'];
    }

    $outer = json_decode($raw, true);
    if (!is_array($outer)) {
        return ['success' => false, 'message' => 'Respons OmniRoute bukan JSON yang valid.'];
    }
    $content = $outer['choices'][0]['message']['content'] ?? null;
    if (!is_string($content) || trim($content) === '') {
        return ['success' => false, 'message' => 'Respons AI tidak memuat hasil ringkasan.'];
    }

    $parsed = json_decode($content, true);
    if (!is_array($parsed)) {
        $start = strpos($content, '{');
        $end = strrpos($content, '}');
        if ($start !== false && $end !== false) {
            $parsed = json_decode(substr($content, $start, $end - $start + 1), true);
        }
    }
    if (!is_array($parsed)) {
        return ['success' => false, 'message' => 'Format respons AI tidak valid.'];
    }

    $summary = trim((string)($parsed['summary'] ?? ''));
    $urgency = trim((string)($parsed['suggested_urgency'] ?? ''));
    if (mb_strlen($summary) < 3 || mb_strlen($summary) > 500 || !in_array($urgency, ['rendah', 'sedang', 'darurat'], true)) {
        return ['success' => false, 'message' => 'Ringkasan atau tingkat urgensi AI tidak valid.'];
    }

    return [
        'success' => true,
        'summary' => $summary,
        'suggested_urgency' => $urgency,
    ];
}

function chatOmniroute(array $config, string $message): array
{
    if (($config['ai_enabled'] ?? true) === false) {
        return ['success' => false, 'message' => 'Fitur AI sedang dinonaktifkan.'];
    }
    if ($config['omniroute']['api_key'] === '' || $config['omniroute']['model'] === '') {
        return [
            'success' => false,
            'message' => 'Konfigurasi OmniRoute belum diatur di server. Isi OMNIROUTE_API_KEY dan OMNIROUTE_MODEL.',
        ];
    }

    $payload = [
        'model' => $config['omniroute']['model'],
        'messages' => [
            [
                'role' => 'system',
                'content' => 'Anda adalah asisten petugas klinik hewan. Jawab ringkas dalam bahasa Indonesia. Anda boleh membantu merangkum keluhan, menjelaskan alur aplikasi, dan membahas urgensi sebagai referensi. Jangan memberi diagnosis pasti, tidak boleh menyebut resep, dosis, obat, atau menggantikan keputusan dokter. Jika pertanyaan darurat atau gejala berat, sarankan petugas memanggil dokter segera.',
            ],
            ['role' => 'user', 'content' => $message],
        ],
        'temperature' => 0.3,
    ];

    if (!function_exists('curl_init')) {
        return ['success' => false, 'message' => 'Ekstensi cURL PHP belum aktif di server.'];
    }

    $ch = curl_init($config['omniroute']['endpoint']);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => $config['omniroute']['timeout'],
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $config['omniroute']['api_key'],
            'Content-Type: application/json',
            'Accept: application/json',
        ],
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
    ]);

    $raw = curl_exec($ch);
    $curlError = curl_error($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($raw === false || $curlError !== '') {
        return ['success' => false, 'message' => 'OmniRoute tidak dapat dijangkau atau waktu tunggu habis.'];
    }
    if ($httpCode < 200 || $httpCode >= 300) {
        return ['success' => false, 'message' => 'OmniRoute mengembalikan HTTP error ' . $httpCode . '.'];
    }

    $outer = json_decode($raw, true);
    $answer = $outer['choices'][0]['message']['content'] ?? null;
    if (!is_string($answer) || trim($answer) === '') {
        return ['success' => false, 'message' => 'Respons AI tidak memuat jawaban yang valid.'];
    }

    $answer = trim($answer);
    if (mb_strlen($answer) > 4000) {
        $answer = mb_substr($answer, 0, 4000);
    }

    return ['success' => true, 'answer' => $answer];
}
