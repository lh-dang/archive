<?php
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/* ===== CONFIG =====
   ML: 0=An toàn, 1=SQLi, 2=XSS
*/
const ML_API    = 'http://127.0.0.1:5000/predict';
const SMTP_USER = 'tbao95080@gmail.com';
const SMTP_PASS = 'attdrmedumhomnar';
const MAIL_TO   = 'tbao95080@gmail.com';

/* ===== Helper: gửi email cảnh báo ===== */
function send_alert_email(string $subject, string $html): void {
    $mail = new PHPMailer(true);
    $mail->CharSet = 'UTF-8';
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom(SMTP_USER, 'Attack Monitor');
        $mail->addAddress(MAIL_TO);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $html;
        $mail->AltBody = strip_tags($html);

        $mail->send();
    } catch (Exception $e) {
        error_log('[MAIL_ERROR] ' . $mail->ErrorInfo);
    }
}

/* ===== Helper: gọi ML API =====
   Trả về mảng: ['ok' => bool, 'label' => int, 'message' => string]
*/
function ml_check(string $text): array {
    $url = ML_API;
    $payload = json_encode(['text' => $text], JSON_UNESCAPED_UNICODE);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $payload,
        CURLOPT_TIMEOUT        => 2,
    ]);
    $res = curl_exec($ch);
    if ($res === false) {
        curl_close($ch);
        return ['ok' => true, 'label' => -1, 'message' => 'ML offline'];
    }
    curl_close($ch);

    $data = json_decode($res, true);
    if (!is_array($data)) return ['ok' => true, 'label' => -1, 'message' => 'bad json'];

    $ok     = isset($data['ok'])     ? (bool)$data['ok']   : ($data['label'] ?? 0) == 0;
    $label  = isset($data['label'])  ? (int)$data['label'] : 0;
    $message= isset($data['message'])? (string)$data['message'] : '';

    return ['ok' => $ok, 'label' => $label, 'message' => $message];
}

/* ===== Helper: ghi log & gửi mail khi vi phạm ===== */
function alert_violation(string $where, string $field, string $input, int $label): void {
    $ip   = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $ua   = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    $time = date('Y-m-d H:i:s');

    $labelText = ($label === 1 ? 'SQLi' : ($label === 2 ? 'XSS' : 'Unknown'));
    $subject   = "[$labelText] Blocked on $where ($field)";

    $input_html = htmlspecialchars($input, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

    $html = "
        <h3>Phát hiện tấn công: {$labelText}</h3>
        <ul>
          <li><b>Vị trí</b>: {$where}</li>
          <li><b>Trường</b>: {$field}</li>
          <li><b>Giá trị</b>: <code>{$input_html}</code></li>
          <li><b>Nhãn ML</b>: {$label}</li>
          <li><b>Thời gian</b>: {$time}</li>
          <li><b>IP</b>: {$ip}</li>
          <li><b>User-Agent</b>: {$ua}</li>
        </ul>
    ";

    // Gửi email
    send_alert_email($subject, $html);


    // Log server
	$logFile = __DIR__ . '/attack.log';
	$logLine = "[" . date('Y-m-d H:i:s') . "][$labelText][$where][$field][$ip] INPUT=" . str_replace(["\n","\r"], ' ', $input) . PHP_EOL;
	error_log($logLine, 3, $logFile);

}

/* ===== Helper: kiểm tra & chặn một input, có gửi mail =====
   - $where: 'index.php' hoặc 'home.php'... (để biết xảy ra ở đâu)
   - $field: 'username', 'password', 'new_task', 'search_task'...
   Trả về: ['ok'=>bool, 'label'=>int, 'message'=>string]
*/
function guard_input(string $where, string $field, string $value): array {
    $res = ml_check($value);
    if ($res['label'] === 1 || $res['label'] === 2) {
        alert_violation($where, $field, $value, $res['label']);
        $res['ok'] = false;
    }
    return $res;
}
