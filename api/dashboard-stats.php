<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't let PHP errors break JSON

try {
    require_once __DIR__ . '/../config/database.php';

    $stats = [
        'total_balita' => 0,
        'status_waspada' => 0,
        'timbangan_persen' => 0,
        'jadwal_terdekat' => null,
        'chart_data' => [],
        'recent_quizzes' => [],
        'debug' => 'ok'
    ];

    // 1. Total Balita
    $res = $conn->query("SELECT COUNT(*) as total FROM balita");
    if ($row = $res->fetch_assoc()) {
        $stats['total_balita'] = (int)$row['total'];
    }

    // 2. Status Waspada
    $queryWaspada = "
        SELECT COUNT(*) as waspada FROM (
            SELECT p.id_balita, p.status_gizi
            FROM pemeriksaan p
            INNER JOIN (
                SELECT id_balita, MAX(tgl_periksa) as max_date
                FROM pemeriksaan
                GROUP BY id_balita
            ) max_p ON p.id_balita = max_p.id_balita AND p.tgl_periksa = max_p.max_date
        ) tmp WHERE (status_gizi LIKE '%Kurang%' OR status_gizi LIKE '%Buruk%' OR status_gizi LIKE '%Waspada%')
    ";
    $res2 = $conn->query($queryWaspada);
    if ($row2 = $res2->fetch_assoc()) {
        $stats['status_waspada'] = (int)$row2['waspada'];
    }

    // 3. Timbangan Bulan Ini (Simulation)
    $monthMay = '2026-05';
    $monthApril = '2026-04';
    $res3 = $conn->query("SELECT COUNT(DISTINCT id_balita) as hadir FROM pemeriksaan WHERE DATE_FORMAT(tgl_periksa, '%Y-%m') = '$monthMay'");
    $hadir = ($row3 = $res3->fetch_assoc()) ? (int)$row3['hadir'] : 0;
    if ($hadir === 0) {
        $res3 = $conn->query("SELECT COUNT(DISTINCT id_balita) as hadir FROM pemeriksaan WHERE DATE_FORMAT(tgl_periksa, '%Y-%m') = '$monthApril'");
        $hadir = ($row3 = $res3->fetch_assoc()) ? (int)$row3['hadir'] : 0;
    }
    $total = $stats['total_balita'];
    $stats['timbangan_persen'] = $total > 0 ? round(($hadir / $total) * 100) : 0;

    // 4. Jadwal Terdekat
    $res4 = $conn->query("SELECT nama_posyandu, lingkungan, tgl_pelaksanaan FROM jadwal_posyandu WHERE tgl_pelaksanaan >= CURDATE() ORDER BY tgl_pelaksanaan ASC LIMIT 1");
    if ($row4 = $res4->fetch_assoc()) {
        $stats['jadwal_terdekat'] = $row4;
    }

    // 5. Chart Data
    $res5 = $conn->query("
        SELECT DATE_FORMAT(tgl_periksa, '%b') as bulan, COUNT(DISTINCT id_balita) as jumlah 
        FROM pemeriksaan 
        WHERE tgl_periksa >= '2026-01-01' 
        GROUP BY DATE_FORMAT(tgl_periksa, '%Y-%m'), DATE_FORMAT(tgl_periksa, '%b') 
        ORDER BY MIN(tgl_periksa) ASC 
        LIMIT 5
    ");
    while($row5 = $res5->fetch_assoc()) {
        $stats['chart_data'][] = [
            'label' => $row5['bulan'],
            'value' => $total > 0 ? round(($row5['jumlah'] / $total) * 100) : 0
        ];
    }

    // 6. Recent Quizzes
    $res6 = $conn->query("SELECT u.username, p.judul, h.skor FROM kuis_hasil h JOIN users u ON h.id_user = u.id_user JOIN kuis_paket p ON h.id_paket = p.id_paket ORDER BY h.tgl_kuis DESC LIMIT 4");
    if ($res6) {
        while($row6 = $res6->fetch_assoc()) {
            $stats['recent_quizzes'][] = $row6;
        }
    }

    echo json_encode($stats);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
} catch (Error $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
?>
