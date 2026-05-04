<?php
header("Content-Type: application/json");
require_once '../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];

// ==========================================
// HANDLE GET: FETCH CHAT HISTORY
// ==========================================
if ($method === 'GET') {
    $id_user = isset($_GET['id_user']) ? (int)$_GET['id_user'] : 0;
    try {
        $stmt = $conn->prepare("SELECT role, message FROM ai_chat_history WHERE id_user = ? ORDER BY id_chat ASC");
        $stmt->bind_param("i", $id_user);
        $stmt->execute();
        $result = $stmt->get_result();
        $history = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $history[] = $row;
            }
        }
        echo json_encode(["success" => true, "history" => $history]);
    } catch(Exception $e) {
        echo json_encode(["success" => false, "message" => "Gagal load history."]);
    }
    exit;
}

// ==========================================
// HANDLE POST: NEW CHAT MESSAGE
// ==========================================
if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $userMessage = $data['message'] ?? '';
    $id_user = $data['id_user'] ?? 0;
    
    if (!$userMessage) {
        echo json_encode(["success" => false, "error" => "Pesan kosong."]);
        exit;
    }

    // 1. Simpan pesan User ke Database
    try {
        $stmtUser = $conn->prepare("INSERT INTO ai_chat_history (id_user, role, message) VALUES (?, 'user', ?)");
        if ($stmtUser) {
            $stmtUser->bind_param("is", $id_user, $userMessage);
            $stmtUser->execute();
        }
    } catch(Exception $e) {}

    // 2. Hubungi Gemini API
    // Load API Key dari file .env (root project)
    $envFile = dirname(__DIR__) . '/.env';
    $GEMINI_API_KEY = '';
    if (file_exists($envFile)) {
        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) continue; // skip komentar
            if (strpos($line, '=') !== false) {
                [$key, $value] = explode('=', $line, 2);
                if (trim($key) === 'GEMINI_API_KEY') {
                    $GEMINI_API_KEY = trim($value);
                    break;
                }
            }
        }
    }

    if (empty($GEMINI_API_KEY) || $GEMINI_API_KEY === "MASUKKAN_API_KEY_GEMINI_ANDA_DISINI") {
        $reply = "**Sistem Belum Siap:**\nFile `.env` tidak ditemukan atau `GEMINI_API_KEY` belum diisi. Salin `.env.example` menjadi `.env` lalu isi dengan API Key Gemini Anda.";
        saveAndRespond($conn, $reply, $id_user);
        exit;
    }

    // Ambil histori 5 percakapan terakhir untuk konteks Gemini
    $historyContext = [];
    try {
        $stmtCtx = $conn->prepare("SELECT role, message FROM (SELECT id_chat, role, message FROM ai_chat_history WHERE id_user = ? ORDER BY id_chat DESC LIMIT 5) sub ORDER BY id_chat ASC");
        if($stmtCtx) {
            $stmtCtx->bind_param("i", $id_user);
            $stmtCtx->execute();
            $res = $stmtCtx->get_result();
            while($row = $res->fetch_assoc()) {
                $r = $row['role'] === 'user' ? 'user' : 'model';
                $historyContext[] = [
                    "role" => $r,
                    "parts" => [["text" => $row['message']]]
                ];
            }
        }
    } catch(Exception $e) {}

    $systemPrompt = "Anda adalah KASEP AI Assistant Gizi, spesialis kesehatan balita di Desa Windusengkahan. Berikan jawaban yang sangat profesional, klinis namun tetap mudah dimengerti oleh masyarakat awam. JANGAN PERNAH MENGGUNAKAN EMOJI APAPUN DALAM JAWABAN ANDA. Jaga nada bicara tetap formal selayaknya tenaga kesehatan medis sungguhan. Jika ditanya terkait rekomendasi menu MPASI, pastikan menyarankan resep menggunakan bahan pangan lokal pedesaan (ikan lele, telur ayam, sayuran daun pekarangan). Gunakan format markdown.";

    $contents = $historyContext;
    // Pesan terakhir sudah ada di historyContext karena baru saja disisipkan ke DB.
    
    $payload = json_encode([
        "system_instruction" => [
            "parts" => [["text" => $systemPrompt]]
        ],
        "contents" => $contents
    ]);

    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $GEMINI_API_KEY;

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Content-Length: ' . strlen($payload)
    ));
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpcode == 200 && $response) {
        $responseObj = json_decode($response, true);
        if (!empty($responseObj['candidates'])) {
            $replyText = $responseObj['candidates'][0]['content']['parts'][0]['text'];
            
            // Hapus emoji (instruksi strict user dari chat history)
            $replyText = preg_replace('/[\x{1F600}-\x{1F64F}]/u', '', $replyText);
            $replyText = preg_replace('/[\x{1F300}-\x{1F5FF}]/u', '', $replyText);
            $replyText = preg_replace('/[\x{1F680}-\x{1F6FF}]/u', '', $replyText);
            $replyText = preg_replace('/[\x{1F700}-\x{1F77F}]/u', '', $replyText);
            $replyText = preg_replace('/[\x{1F780}-\x{1F7FF}]/u', '', $replyText);
            $replyText = preg_replace('/[\x{1F800}-\x{1F8FF}]/u', '', $replyText);
            $replyText = preg_replace('/[\x{1F900}-\x{1F9FF}]/u', '', $replyText);
            $replyText = preg_replace('/[\x{1FA00}-\x{1FA6F}]/u', '', $replyText);
            $replyText = preg_replace('/[\x{1FA70}-\x{1FAFF}]/u', '', $replyText);
            $replyText = preg_replace('/[\x{2600}-\x{26FF}]/u', '', $replyText);
            $replyText = preg_replace('/[\x{2700}-\x{27BF}]/u', '', $replyText);
            
            saveAndRespond($conn, trim($replyText), $id_user);
        } else {
            triggerFallback($conn, $userMessage, $id_user);
        }
    } else {
        triggerFallback($conn, $userMessage, $id_user);
    }
}

// Fungsi bantu untuk simpan balasan AI dan mengirim respons ke client
function saveAndRespond($conn, $reply, $id_user = 0) {
    try {
        $stmt = $conn->prepare("INSERT INTO ai_chat_history (id_user, role, message) VALUES (?, 'assistant', ?)");
        if ($stmt) {
            $stmt->bind_param("is", $id_user, $reply);
            $stmt->execute();
        }
    } catch(Exception $e) {}
    
    echo json_encode(["success" => true, "reply" => $reply]);
    exit;
}

// Fallback lokal jika Gemini down
function triggerFallback($conn, $msg, $id_user = 0) {
    $msg = strtolower($msg);
    $reply = "Sistem asisten medis sedang mengalami kendala jaringan. Silakan sampaikan keluhan spesifik (co: demam, mencret) untuk diagnosis sementara.";

    if (strpos($msg, "demam") !== false || strpos($msg, "panas") !== false) {
        $reply = "**INDIKASI DEMAM:**\nSuhu tubuh di atas normal dapat mengindikasikan infeksi. Prosedur penanganan pertama: berikan air putih atau ASI secara rutin untuk hidrasi jaringan perifer. Aplikasikan kompres hangat. Apabila suhu menembus 38.5°C, segera rujuk ke fasilitas posyandu atau bidan desa terdekat.";
    } else if (strpos($msg, "mencret") !== false || strpos($msg, "diare") !== false || strpos($msg, "muntah") !== false) {
        $reply = "**INDIKASI DIARE:**\nKondisi ini masuk dalam kategori berisiko dehidrasi hipertonik. Langkah pertama: berikan oralit atau larutan gula garam secukupnya setiap kali buang air besar. Tidak disarankan menghentikan asupan ASI atau makanan pendamping dasar.";
    } else if (strpos($msg, "mpasi") !== false || strpos($msg, "makan") !== false || strpos($msg, "lele") !== false) {
        $reply = "**REKOMENDASI GIZI KLINIS (MPASI):**\nBerdasarkan komoditas lokal Windusengkahan, Bubur Lele Cincang Bayam sangat disarankan. Kandungan asam lemak basal dan protein hewani dari lumbung lokal ini dinilai sangat efektif merangsang perkembangan jaringan saraf pusat untuk menekan angka stunting.";
    } else if (strpos($msg, "stunting") !== false || strpos($msg, "pendek") !== false) {
        $reply = "**PENCEGAHAN STUNTING:**\nIntervensi gizi optimal wajib dimaksimalkan pada Fase 1000 Hari Pertama Kehidupan (HPK). Hal ini mencakup pemenuhan makronutrien protein hewani dan pengecekan pengukuran antropometri (TB/BB) berkala di Posyandu.";
    } else if (strpos($msg, "halo") !== false || strpos($msg, "hai") !== false) {
        $reply = "Selamat datang. Saya merupakan sistem asisten pakar gizi KASEP. Silakan kemukakan data klinis atau pertanyaan administratif kesehatan balita Anda.";
    }
    
    saveAndRespond($conn, $reply, $id_user);
}
?>
