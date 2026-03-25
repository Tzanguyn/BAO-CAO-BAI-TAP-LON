<?php
header('Content-type: text/html; charset=utf-8');

function execPostRequest($url, $data)
{
    $method = 'curl';
    // Try cURL first with aggressive SSL override
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Content-Length: ' . strlen($data))
    );
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 15);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_SSLVERSION, 6);
    
    $result = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    $curl_errno = curl_errno($ch);
    curl_close($ch);
    
    // If cURL fails with SSL error, try PHP streams as fallback
    if ($curl_errno == 35 || $curl_errno == 60) {
        $method = 'stream_context';
        $streamError = '';
        $sslOptions = array(
            'verify_peer' => false,
            'verify_peer_name' => false
        );

        // Fallback: use stream context
        $context = stream_context_create(array(
            'http' => array(
                'method' => 'POST',
                'header' => "Content-Type: application/json\r\nContent-Length: " . strlen($data) . "\r\n",
                'content' => $data,
                'timeout' => 15
            ),
            'ssl' => $sslOptions
        ));

        $result = @file_get_contents($url, false, $context);
        $http_code = 0;
        if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $matches)) {
            $http_code = (int)$matches[1];
        }

        if ($result === false) {
            $lastErr = error_get_last();
            if ($lastErr && isset($lastErr['message'])) {
                $streamError = $lastErr['message'];
            }
            $curl_error = 'Stream context failed' . ($streamError ? (': ' . $streamError) : '');
            $curl_errno = 1;

            // Last fallback for old PHP/OpenSSL on Windows: use system curl.exe
            $tmpFile = tempnam(sys_get_temp_dir(), 'momo_');
            if ($tmpFile) {
                file_put_contents($tmpFile, $data);
                $cmd = 'curl.exe -sS -m 20 -H "Content-Type: application/json" --data-binary @"' . $tmpFile . '" "' . $url . '"';
                $externalResult = @shell_exec($cmd);
                @unlink($tmpFile);

                if ($externalResult !== null && trim($externalResult) !== '') {
                    $result = $externalResult;
                    $http_code = 200;
                    $curl_error = '';
                    $curl_errno = 0;
                    $method = 'system_curl';
                }
            }
        } else {
            $curl_error = '';
            $curl_errno = 0;
        }
    }
    
    return array(
        'result' => $result, 
        'http_code' => $http_code, 
        'error' => $curl_error,
        'errno' => $curl_errno,
        'method' => $method
    );
}

session_start();

if (!isset($_SESSION['id_user'])) {
    echo "<p>Bạn chưa đăng nhập!</p>";
    return;
}

if (!isset($_GET['dh_id'])) {
    echo "<p>Thiếu mã đơn hàng!</p>";
    return;
}


$id_user = (int)$_SESSION['id_user'];
$id_donhang = isset($_GET['dh_id']) ? (int)$_GET['dh_id'] : 0;

if ($id_donhang <= 0 && isset($_SESSION['dh_id_moi'])) {
    $id_donhang = (int)$_SESSION['dh_id_moi'];
}

if ($id_donhang <= 0) {
    $conn_tmp = new mysqli("localhost", "root", "", "baitaplon");
    if (!$conn_tmp->connect_error) {
        $query_latest = "SELECT dh_id FROM donhang WHERE user_id = '$id_user' AND dh_tongtien > 0 AND (dh_trangthai IS NULL OR dh_trangthai <> 'Da_thanh_toan') ORDER BY dh_id DESC LIMIT 1";
        $result_latest = $conn_tmp->query($query_latest);
        if ($result_latest && $result_latest->num_rows > 0) {
            $row_latest = $result_latest->fetch_assoc();
            $id_donhang = (int)$row_latest['dh_id'];
        } else {
            $query_any = "SELECT dh_id FROM donhang WHERE user_id = '$id_user' AND dh_tongtien > 0 ORDER BY dh_id DESC LIMIT 1";
            $result_any = $conn_tmp->query($query_any);
            if ($result_any && $result_any->num_rows > 0) {
                $row_any = $result_any->fetch_assoc();
                $id_donhang = (int)$row_any['dh_id'];
            }
        }
        $conn_tmp->close();
    } else {
        echo "<p class='error'>❌ Lỗi kết nối cơ sở dữ liệu (recovery): " . htmlspecialchars($conn_tmp->connect_error) . "</p>";
        exit();
    }
}

if ($id_donhang > 0) {
    $conn_check = new mysqli("localhost", "root", "", "baitaplon");
    if (!$conn_check->connect_error) {
        $query_owner = "SELECT dh_id FROM donhang WHERE dh_id = '$id_donhang' AND user_id = '$id_user' LIMIT 1";
        $result_owner = $conn_check->query($query_owner);
        if (!($result_owner && $result_owner->num_rows > 0)) {
            $id_donhang = 0;
        }
        $conn_check->close();
    }
}

if ($id_donhang <= 0) {
    $conn_tmp2 = new mysqli("localhost", "root", "", "baitaplon");
    if (!$conn_tmp2->connect_error) {
        $query_any2 = "SELECT dh_id FROM donhang WHERE user_id = '$id_user' AND dh_tongtien > 0 ORDER BY dh_id DESC LIMIT 1";
        $result_any2 = $conn_tmp2->query($query_any2);
        if ($result_any2 && $result_any2->num_rows > 0) {
            $row_any2 = $result_any2->fetch_assoc();
            $id_donhang = (int)$row_any2['dh_id'];
        }
        $conn_tmp2->close();
    }
}

// Additional validation
if ($id_donhang <= 0) {
    echo "<p class='error'>❌ Không tìm thấy đơn hàng hợp lệ để thanh toán.</p>";
    exit();
}

$conn = new mysqli("localhost", "root", "", "baitaplon");
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
$query = "SELECT dh_tongtien, dh_trangthai FROM donhang WHERE user_id = '$id_user' AND dh_id = '$id_donhang'";
$result = $conn->query($query);

$totalAmount = 0;

if ($result && $row = $result->fetch_assoc()) {
    if ($row['dh_trangthai'] == 'Da_thanh_toan') {
        header('Location: ../PHP/Camon.php');
        exit();
    }
    $totalAmount = $row['dh_tongtien'];
} else {
    echo "<p>Không tìm thấy đơn hàng!</p>";
    return;
}

if ((float)$totalAmount <= 0) {
    echo "<p>Số tiền đơn hàng không hợp lệ để thanh toán.</p>";
    return;
}

$endpoint = "https://test-payment.momo.vn/v2/gateway/api/create";
$partnerCode = 'MOMOBKUN20180529';
$accessKey = 'klm05TvNBzhg7h7j';
$secretKey = 'at67qH6mk8w5Y1nAyMoYKMWACiEi2bsa';
$orderInfo = "Thanh toán qua QR MoMo";
$amount = (int)round((float)$totalAmount);
$minAmount = 1000;
$maxAmount = 50000000;
if ($amount < $minAmount || $amount > $maxAmount) {
    echo "<p>Số tiền đơn hàng không nằm trong hạn mức MoMo cho phép.</p>";
    echo "<p>Giá trị hiện tại: " . number_format($amount, 0, ',', '.') . "đ</p>";
    echo "<p>Hạn mức MoMo: " . number_format($minAmount, 0, ',', '.') . "đ - " . number_format($maxAmount, 0, ',', '.') . "đ</p>";
    echo "<p>Vui lòng giảm giá trị đơn hàng hoặc chọn phương thức thanh toán khác.</p>";
    return;
}
$orderId = time() . "";
$requestId = time() . "";
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
$redirectUrl = $scheme . "://" . $host . "/BAO%20CAO%20BAI%20TAP%20LON/PHP/User_dsdonhang.php";
$ipnUrl = $redirectUrl;
$extraData = strval($id_donhang);
//loai thanh toan
$requestType = "captureWallet";

$rawHash = "accessKey=$accessKey&amount=$amount&extraData=$extraData&ipnUrl=$ipnUrl&orderId=$orderId&orderInfo=$orderInfo&partnerCode=$partnerCode&redirectUrl=$redirectUrl&requestId=$requestId&requestType=$requestType";
$signature = hash_hmac("sha256", $rawHash, $secretKey);

$data = array(
    'partnerCode' => $partnerCode,
    'partnerName' => "Test",
    "storeId" => "MomoTestStore",
    'requestId' => $requestId,
    'amount' => $amount,
    'orderId' => $orderId,
    'orderInfo' => $orderInfo,
    'redirectUrl' => $redirectUrl,
    'ipnUrl' => $ipnUrl,
    'lang' => 'vi',
    'extraData' => $extraData,
    'requestType' => $requestType,
    'signature' => $signature
);

$result = execPostRequest($endpoint, json_encode($data));
$jsonResult = json_decode($result['result'], true);

echo "<style>
body { font-family: Arial, sans-serif; margin: 20px; }
.error { color: #d32f2f; margin: 10px 0; }
.debug { background: #f5f5f5; padding: 15px; margin: 10px 0; border-left: 4px solid #1976d2; }
.warning { background: #fff3cd; padding: 10px; margin: 10px 0; border-left: 4px solid #ffc107; color: #856404; }
</style>";

echo "<div class='debug'>";
echo "<p><strong>HTTP Status:</strong> " . $result['http_code'] . "</p>";
echo "<p><strong>Method Used:</strong> " . $result['method'] . "</p>";
if ($result['error']) {
    echo "<p class='error'>❌ <strong>Error (" . $result['errno'] . "):</strong> " . htmlspecialchars($result['error']) . "</p>";
}

$responseLen = strlen($result['result']);
echo "<p><strong>Response Length:</strong> " . $responseLen . " bytes</p>";

if ($responseLen == 0) {
    echo "<div class='warning'><strong>⚠️ Empty Response!</strong> MoMo API returned no data. Possible causes:
    <ul>
    <li>Signature mismatch - API rejected the request</li>
    <li>Invalid credentials (partnerCode, accessKey, secretKey)</li>
    <li>Request format error</li>
    <li>Amount or extraData validation issue</li>
    </ul>
    </div>";
    echo "<details open><summary style='cursor: pointer; font-weight: bold;'>📤 Request Sent (JSON):</summary><pre style='background: #f5f5f5; padding: 10px; border-radius: 4px;'>";
        echo json_encode($data);
    echo "</pre></details>";
} elseif ($jsonResult === null) {
    echo "<div class='warning'><strong>⚠️ Invalid JSON Response!</strong> MoMo returned non-JSON data.</div>";
    echo "<details open><summary style='cursor: pointer; font-weight: bold;'>📥 Raw Response:</summary><pre style='background: #f5f5f5; padding: 10px; border-radius: 4px;'>";
    echo htmlspecialchars(substr($result['result'], 0, 500));
    echo "</pre></details>";
}

echo "</div>";

if (!empty($jsonResult['payUrl'])) {
    header('Location: ' . $jsonResult['payUrl']);
    exit();
} else {
    $momoCode = 'N/A';
    if (isset($jsonResult['errorCode'])) {
        $momoCode = $jsonResult['errorCode'];
    } elseif (isset($jsonResult['resultCode'])) {
        $momoCode = $jsonResult['resultCode'];
    }

    echo "<div class='error'>";
    echo "<h3>❌ Không lấy được liên kết thanh toán từ MoMo</h3>";
    echo "<p><strong>Mã lỗi:</strong> " . $momoCode . "</p>";
    echo "<p><strong>Thông báo:</strong> " . (isset($jsonResult['message']) ? htmlspecialchars($jsonResult['message']) : 'Không có thông báo') . "</p>";
    echo "</div>";
    
    echo "<details open><summary style='cursor: pointer; font-weight: bold;'>📋 Chi tiết từ MoMo API:</summary><pre style='background: #f5f5f5; padding: 10px; border-radius: 4px;'>";
    print_r($jsonResult);
    echo "</pre></details>";
    
    echo "<details><summary style='cursor: pointer; font-weight: bold;'>🔧 Debug Info:</summary><pre style='background: #f5f5f5; padding: 10px; border-radius: 4px;'>";
    echo "Endpoint: " . $endpoint . "\n";
    echo "Amount: " . $amount . "\n";
    echo "Order ID: " . $orderId . "\n";
    echo "Extra Data: " . $extraData . "\n";
    echo "Signature: " . $signature . "\n";
    echo "Raw Response: " . htmlspecialchars($result['result']) . "\n";
    echo "</pre></details>";
}
?>
