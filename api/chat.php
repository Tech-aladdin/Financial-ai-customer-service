<?php

require __DIR__ . '/../lib/app.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['error' => 'Method not allowed'], 405);
}

$input = json_decode(file_get_contents('php://input'), true);
$message = trim((string)($input['message'] ?? ''));

if ($message === '') {
    json_response(['error' => '请输入想咨询的问题。'], 422);
}

if (strlen($message) > 1000) {
    json_response(['error' => '问题太长了，请精简后再发送。'], 422);
}

$config = app_config();

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$now = time();

if (($_SESSION['chat_counter_version'] ?? '') !== $config['chat_counter_version']) {
    $_SESSION['effective_question_count'] = 0;
    $_SESSION['chat_counter_version'] = $config['chat_counter_version'];
}

if (
    isset($_SESSION['last_chat_at']) &&
    ($now - (int)$_SESSION['last_chat_at']) > $config['chat_session_idle_reset_seconds']
) {
    $_SESSION['effective_question_count'] = 0;
}

$_SESSION['last_chat_at'] = $now;
$_SESSION['effective_question_count'] = (int)($_SESSION['effective_question_count'] ?? 0);

if (is_reset_chat_request($message)) {
    $_SESSION['effective_question_count'] = 0;

    json_response([
        'answer' => '好的，已经重新开始。你可以继续问工商注册、财税、现金流、报表或融资资料相关问题。',
        'matched' => false,
        'effective_question_count' => $_SESSION['effective_question_count'],
    ]);
}

if (is_chitchat_question($message)) {
    json_response([
        'answer' => '好的，有财务咨询、现金流、报表、融资资料这些问题，随时发我就行。',
        'matched' => false,
        'effective_question_count' => $_SESSION['effective_question_count'],
    ]);
}

if (is_human_service_request($message)) {
    json_response(consultant_handoff_payload('可以，建议直接扫码添加顾问微信，把你的企业行业、规模和当前问题发过去，我们会尽快安排人工回复。'));
}

if (is_contact_question($message)) {
    json_response([
        'answer' => '可以通过电话 400-816-9028、邮箱 hello@chengheng-finance.com 或添加顾问微信联系。扫码添加客服微信，沟通会更快。',
        'matched' => false,
        'wechat_qr_image' => $config['wechat_qr_image'],
        'effective_question_count' => $_SESSION['effective_question_count'],
    ]);
}

if ($_SESSION['effective_question_count'] >= $config['max_effective_questions']) {
    $_SESSION['effective_question_count'] = 0;
    json_response(consultant_handoff_payload());
}

$_SESSION['effective_question_count']++;
log_missed_question($message);

json_response([
    'answer' => answer_with_deepseek($message),
    'matched' => false,
    'source' => 'deepseek',
    'effective_question_count' => $_SESSION['effective_question_count'],
]);
