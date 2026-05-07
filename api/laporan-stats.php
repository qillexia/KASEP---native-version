<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../config/database.php';

$lingkungan = $_GET['lingkungan'] ?? 'all';
$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

$period = "$tahun-$bulan";

try {
    $stats = [
        'count_ditimbang' => 0,
        'count_bermasalah' => 0,
        'cakupan_layanan' => 0,
        'status_dist' => [
            'Normal' => 0,
            'Kurang' => 0,
            'Buruk' => 0
        ],
        'trend' => [],
        'table_data' => []
    ];

    // 1. Filter condition for neighborhood
    $addrFilter = "";
    if ($lingkungan !== 'all') {
        $addrFilter = " AND b.lingkungan = '" . $conn->real_escape_string($lingkungan) . "' ";
    }

    // 2. Total Balita in Neighborhood for coverage calculation
    $queryTotalBalita = "SELECT COUNT(*) as total FROM balita b WHERE 1=1 $addrFilter";
    $resTotal = $conn->query($queryTotalBalita);
    $totalBalita = ($row = $resTotal->fetch_assoc()) ? (int)$row['total'] : 0;

    // 3. Table Data & Summary Stats for the selected period
    $queryTable = "
        SELECT 
            b.nama_balita, 
            b.nama_ortu,
            b.alamat, 
            p.status_gizi, 
            p.berat_badan, 
            p.tinggi_badan, 
            p.tgl_periksa,
            TIMESTAMPDIFF(MONTH, b.tgl_lahir, p.tgl_periksa) as umur_bulan
        FROM pemeriksaan p
        JOIN balita b ON p.id_balita = b.id_balita
        INNER JOIN (
            SELECT id_balita, MAX(tgl_periksa) as max_date
            FROM pemeriksaan
            WHERE DATE_FORMAT(tgl_periksa, '%Y-%m') = ?
            GROUP BY id_balita
        ) latest ON p.id_balita = latest.id_balita AND p.tgl_periksa = latest.max_date
        WHERE 1=1 $addrFilter
    ";
    
    $stmt = $conn->prepare($queryTable);
    $stmt->bind_param("s", $period);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        // Logika Stunting & Status Waspada
        $isStunting = (strpos($row['status_gizi'], 'Pendek') !== false || strpos($row['status_gizi'], 'Buruk') !== false) ? 'Ya' : 'Tidak';
        $isWaspada = (strpos($row['status_gizi'], 'Kurang') !== false || strpos($row['status_gizi'], 'Buruk') !== false) ? true : false;
        
        $row['stunting'] = $isStunting;
        $stats['table_data'][] = $row;
        $stats['count_ditimbang']++;
        
        if ($isWaspada) {
            $stats['count_bermasalah']++;
        }
        
        if (strpos($row['status_gizi'], 'Normal') !== false) {
            $stats['status_dist']['Normal']++;
        } elseif (strpos($row['status_gizi'], 'Kurang') !== false) {
            $stats['status_dist']['Kurang']++;
        } elseif (strpos($row['status_gizi'], 'Buruk') !== false) {
            $stats['status_dist']['Buruk']++;
        }
    }

    // 4. Cakupan Layanan
    if ($totalBalita > 0) {
        $stats['cakupan_layanan'] = round(($stats['count_ditimbang'] / $totalBalita) * 100);
    }

    // 5. Monthly Trend (Last 5 months leading up to selected month)
    // For simplicity, we just fetch counts for each month in the selected year
    $queryTrend = "
        SELECT DATE_FORMAT(p.tgl_periksa, '%b') as label, COUNT(DISTINCT p.id_balita) as value
        FROM pemeriksaan p
        JOIN balita b ON p.id_balita = b.id_balita
        WHERE YEAR(p.tgl_periksa) = ? $addrFilter
        GROUP BY MONTH(p.tgl_periksa), DATE_FORMAT(p.tgl_periksa, '%b')
        ORDER BY MONTH(p.tgl_periksa) ASC
    ";
    $stmtTrend = $conn->prepare($queryTrend);
    $stmtTrend->bind_param("s", $tahun);
    $stmtTrend->execute();
    $resTrend = $stmtTrend->get_result();
    while ($rowTrend = $resTrend->fetch_assoc()) {
        $stats['trend'][] = $rowTrend;
    }

    echo json_encode($stats);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
