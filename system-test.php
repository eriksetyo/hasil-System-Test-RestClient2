<?php
/**
 * ============================================================
 * system-test.php
 * ------------------------------------------------------------
 * White Box Testing untuk REST Client PHP (NewsAPI.org)
 * Ditulis oleh: QA Software Tester
 * ------------------------------------------------------------
 * Pengujian:
 *   1️⃣ Valid API Key dan Parameter
 *   2️⃣ Invalid API Key
 *   3️⃣ Invalid Country Parameter
 * ============================================================
 */

 // ------------------------------------------------------------
 // 🧩 Fungsi Utama REST Client
 // ------------------------------------------------------------
function getTopHeadlines($apiKey, $country = 'us') {
    $url = "https://newsapi.org/v2/top-headlines?country={$country}&apiKey={$apiKey}";

    try {
        $response = @file_get_contents($url);

        // Cek koneksi API
        if ($response === FALSE) {
            throw new Exception("Tidak dapat menghubungi endpoint API.");
        }

        $data = json_decode($response, true);

        // Cek validitas format JSON
        if ($data === null) {
            throw new Exception("Format JSON tidak valid.");
        }

        // Cek status dari response
        if (!isset($data['status']) || $data['status'] !== 'ok') {
            throw new Exception("Response tidak berstatus OK.");
        }

        return $data;

    } catch (Exception $e) {
        throw new Exception("Terjadi kesalahan pada getTopHeadlines(): " . $e->getMessage());
    }
}

 // ------------------------------------------------------------
 // 🧪 TEST CASE 1: Valid Response Test
 // ------------------------------------------------------------
function test_validResponse() {
    $apiKey = "79b00afea2fc4ee1bb7b2ba1a70cb47b"; // Ganti dengan API key valid NewsAPI.org

    $result = [
        'name' => 'TC1 - Valid Response Test',
        'status' => '',
        'message' => ''
    ];

    try {
        $data = getTopHeadlines($apiKey, 'us');

        // Validator
        if (isset($data['articles']) && is_array($data['articles'])) {
            $result['status'] = 'PASS';
            $result['message'] = 'Response valid dan struktur data sesuai.';
        } else {
            $result['status'] = 'FAIL';
            $result['message'] = 'Field articles tidak ditemukan atau bukan array.';
        }

    } catch (Exception $e) {
        $result['status'] = 'FAIL';
        $result['message'] = $e->getMessage();
    }

    return $result;
}

 // ------------------------------------------------------------
 // 🧪 TEST CASE 2: Invalid API Key Test
 // ------------------------------------------------------------
function test_invalidApiKey() {
    $invalidKey = "invalid123"; // API key salah

    $result = [
        'name' => 'TC2 - Invalid API Key Test',
        'status' => '',
        'message' => ''
    ];

    try {
        $data = getTopHeadlines($invalidKey, 'us');

        // Validator
        if (isset($data['status']) && $data['status'] === 'ok') {
            $result['status'] = 'FAIL';
            $result['message'] = 'Response sukses meski API key salah.';
        } else {
            $result['status'] = 'PASS';
            $result['message'] = 'API menangani invalid key dengan benar.';
        }

    } catch (Exception $e) {
        $result['status'] = 'PASS';
        $result['message'] = 'Exception sesuai ekspektasi: ' . $e->getMessage();
    }

    return $result;
}

 // ------------------------------------------------------------
 // 🧪 TEST CASE 3: Invalid Country Parameter Test
 // ------------------------------------------------------------
function test_invalidCountryParameter() {
    $apiKey = "79b00afea2fc4ee1bb7b2ba1a70cb47b"; // Ganti dengan API key valid NewsAPI.org

    $result = [
        'name' => 'TC3 - Invalid Country Parameter Test',
        'status' => '',
        'message' => ''
    ];

    try {
        $data = getTopHeadlines($apiKey, 'xyz'); // parameter tidak valid

        if (isset($data['status']) && $data['status'] === 'ok' && !empty($data['articles'])) {
            $result['status'] = 'FAIL';
            $result['message'] = 'API menerima parameter country tidak valid.';
        } else {
            $result['status'] = 'PASS';
            $result['message'] = 'API menangani parameter invalid dengan benar.';
        }

    } catch (Exception $e) {
        $result['status'] = 'PASS';
        $result['message'] = 'Exception sesuai ekspektasi: ' . $e->getMessage();
    }

    return $result;
}

 // ------------------------------------------------------------
 // 🚀 EKSEKUSI SEMUA TEST CASE
 // ------------------------------------------------------------
$testCases = [
    test_validResponse(),
    test_invalidApiKey(),
    test_invalidCountryParameter()
];

 // ------------------------------------------------------------
 // 🧾 OUTPUT HASIL TEST
 // ------------------------------------------------------------
echo "============================================================\n";
echo "        WHITE BOX TEST REPORT - NewsAPI.org REST Client      \n";
echo "============================================================\n\n";

foreach ($testCases as $test) {
    echo "🧪 " . $test['name'] . "\n";
    echo "   ➤ Status   : " . $test['status'] . "\n";
    echo "   ➤ Keterangan: " . $test['message'] . "\n";
    echo "------------------------------------------------------------\n";
}

echo "✅ Pengujian selesai. Periksa hasil PASS/FAIL di atas.\n";
?>
