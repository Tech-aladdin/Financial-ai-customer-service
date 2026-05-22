<?php

function app_config(): array
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/../config.php';
    }

    return $config;
}

function json_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function normalize_text(string $text): string
{
    $text = trim($text);
    $text = strtolower($text);
    $text = preg_replace('/[^\p{Han}a-z0-9]+/u', ' ', $text) ?: $text;

    return trim($text);
}

function match_faq(string $message): ?array
{
    $faqs = require __DIR__ . '/../data/faq.php';
    $normalized = normalize_text($message);
    $best = null;
    $bestScore = 0;

    foreach ($faqs as $faq) {
        $score = 0;

        foreach ($faq['keywords'] as $keyword) {
            if ($keyword !== '' && strpos($normalized, normalize_text($keyword)) !== false) {
                $score += 3;
            }
        }

        foreach ($faq['questions'] as $question) {
            similar_text($normalized, normalize_text($question), $percent);
            if ($percent >= 45) {
                $score += 2;
            }
        }

        if ($score > $bestScore) {
            $bestScore = $score;
            $best = $faq;
        }
    }

    if ($bestScore < 3) {
        return null;
    }

    $best['score'] = $bestScore;
    return $best;
}

function contains_any_keyword(string $message, array $keywords): bool
{
    $normalized = normalize_text($message);

    foreach ($keywords as $keyword) {
        if ($keyword !== '' && strpos($normalized, normalize_text($keyword)) !== false) {
            return true;
        }
    }

    return false;
}

function is_contact_question(string $message): bool
{
    return contains_any_keyword($message, [
        '联系', '电话', '手机', '邮箱', '微信', '二维码', '扫码',
        '办公地址', '办公位置', '你们在哪', '你们在哪里', '你们地址',
        '公司在哪', '公司在哪里', '你们公司地址', '怎么找你们',
    ]);
}

function is_human_service_request(string $message): bool
{
    return contains_any_keyword($message, [
        '转人工', '人工客服', '人工顾问', '人工咨询', '真人客服', '真人顾问',
        '找客服', '找顾问', '联系客服', '联系顾问', '客服帮忙', '顾问帮忙',
        '人工', '客服',
    ]);
}

function is_chitchat_question(string $message): bool
{
    $normalized = normalize_text($message);

    if ($normalized === '') {
        return true;
    }

    $exact = [
        '你好', '您好', '在吗', 'hello', 'hi', '谢谢', '感谢', '好的', '好', '行',
        '可以', '明白', '了解', '知道了', '再见', '拜拜', '不用了', '没事了',
    ];

    if (in_array($normalized, $exact, true)) {
        return true;
    }

    return contains_any_keyword($message, ['谢谢你', '辛苦了', '先这样', '回头联系']);
}

function is_reset_chat_request(string $message): bool
{
    $normalized = normalize_text($message);
    $exact = ['重置', '重新开始', '重新咨询', '新的咨询', '新问题', 'reset', 'restart'];

    if (in_array($normalized, $exact, true)) {
        return true;
    }

    return contains_any_keyword($message, ['重置会话', '清空计数', '重新开始咨询', '开始新的咨询']);
}

function is_company_fact_or_high_risk_question(string $message): bool
{
    return contains_any_keyword($message, [
        '老板是谁', '负责人是谁', '你们法人', '你们营业执照', '你们资质', '证书', '成立多久',
        '成立时间', '你们注册资本', '你们注册资金', '你们公司规模', '你们员工多少', '你们多少人',
        '客户名单', '具体报价', '最低多少钱', '能保证', '保证融资', '保证贷款',
        '保证成功', '包过',
        '承诺结果', '一定能', '百分百',
    ]);
}

function is_finance_question(string $message): bool
{
    return contains_any_keyword($message, [
        '财务', '现金流', '预算', '利润', '毛利', '成本', '费用', '报表', '账',
        '账务', '做账', '应收', '应付', '回款', '库存', '税', '发票', '融资',
        '贷款', '投资人', '估值', '尽调', '财务模型', '经营分析', '内控',
        '审批', '制度', '老板', '公司', '企业', '收入', '支出', '亏损', '盈利',
        '诊断', '咨询', '管理', '注册公司', '注册个体户', '个体户', '工商注册',
        '营业执照', '注册资金', '注册资本', '经营地址', '注册地址', '网店注册',
    ]);
}

function consultant_handoff_payload(string $answer = ''): array
{
    $config = app_config();

    return [
        'answer' => $answer !== '' ? $answer : '你这个情况已经涉及不少细节了，继续在这里一问一答可能不够准确。建议直接扫码加顾问微信，把企业行业、规模和当前问题发过去，我们可以更快帮你判断。也可以输入“重新开始”开启一轮新的咨询。',
        'matched' => false,
        'wechat_qr_image' => $config['wechat_qr_image'],
    ];
}

function log_deepseek_error(string $message): void
{
    $config = app_config();
    $path = dirname($config['database_path']) . '/deepseek-error.log';
    $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
    @file_put_contents($path, $line, FILE_APPEND);
}

function local_ai_fallback_answer(string $question): string
{
    if (contains_any_keyword($question, ['个体户']) && contains_any_keyword($question, ['公司', '有限公司', '区别'])) {
        return '简单说：个体户适合个人或家庭小规模经营，注册和维护相对简单，但经营者通常要对债务承担更直接的责任；有限公司更适合后续扩张、雇人、融资、签大客户，责任边界和财务规范要求也更高。具体选哪种，要看你的业务规模、开票需求和风险承担能力。';
    }

    if (contains_any_keyword($question, ['注册资金', '注册资本', '资金写多少'])) {
        return '注册资金不要为了显得“实力强”写得过高。个体户通常不强调注册资本；有限公司一般按实际投入、业务规模和承担能力填写。写得越高不代表越好，后续可能影响责任预期和合作方判断，具体还要看当地登记要求。';
    }

    if (contains_any_keyword($question, ['经营地址', '注册地址', '家里运营', '没有实际经营地址', '家庭地址'])) {
        return '网店在家运营能不能用家庭地址登记，要看当地市场监管要求、房屋用途和平台/开票需求。有些地区允许电商用住宅或托管地址，有些会限制。建议注册前先确认当地登记口径，再决定个体户、有限公司或地址托管方案。';
    }

    if (contains_any_keyword($question, ['发票', '开票', '税', '报税', '纳税'])) {
        return '这类问题要先看主体类型、收入规模、客户是否要求发票、是否需要一般纳税人资格。个体户和有限公司在申报、开票、成本票和风险责任上不一样，建议先按实际业务流水和客户开票需求来设计。';
    }

    return '这个问题需要结合你的行业、地区和具体情况判断。你可以先按实际经营规模、开票需求、客户类型和风险承担能力来判断；涉及工商、税务或政策口径时，以当地市场监管和税务部门要求为准。';
}

function app_db(): PDO
{
    $config = app_config();
    $databasePath = $config['database_path'];
    $dir = dirname($databasePath);

    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $pdo = new PDO('sqlite:' . $databasePath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS missed_questions (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            question TEXT NOT NULL,
            ip TEXT,
            user_agent TEXT,
            status TEXT NOT NULL DEFAULT "pending",
            created_at TEXT NOT NULL,
            handled_at TEXT
        )'
    );

    return $pdo;
}

function log_missed_question(string $question): void
{
    $pdo = app_db();
    $stmt = $pdo->prepare(
        'INSERT INTO missed_questions (question, ip, user_agent, created_at)
         VALUES (:question, :ip, :user_agent, :created_at)'
    );

    $stmt->execute([
        ':question' => $question,
        ':ip' => $_SERVER['REMOTE_ADDR'] ?? '',
        ':user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500),
        ':created_at' => date('Y-m-d H:i:s'),
    ]);
}

function polish_with_deepseek(string $question, string $baseAnswer): string
{
    $config = app_config();

    if ($config['deepseek_api_key'] === '') {
        return $baseAnswer;
    }

    $payload = [
        'model' => $config['deepseek_model'],
        'messages' => [
            [
                'role' => 'system',
                'content' => '你是澄衡财务咨询官网的AI客服。只基于给定标准答案回复，语气专业、温和、简洁。不要编造价格、承诺结果或不存在的服务。结尾可以自然引导用户预约或添加人工微信。',
            ],
            [
                'role' => 'user',
                'content' => "用户问题：{$question}\n\n标准答案：{$baseAnswer}\n\n请润色为一段适合网站客服直接发送的中文回答，控制在120字以内。",
            ],
        ],
        'temperature' => 0.4,
        'stream' => false,
    ];

    $url = rtrim($config['deepseek_base_url'], '/') . '/chat/completions';
    $headers = [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $config['deepseek_api_key'],
    ];

    $response = null;

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            CURLOPT_TIMEOUT => 12,
        ]);
        $response = curl_exec($ch);
        curl_close($ch);
    } else {
        $response = @file_get_contents($url, false, stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => implode("\r\n", $headers),
                'content' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'timeout' => 12,
            ],
        ]));
    }

    if (!$response) {
        return $baseAnswer;
    }

    $decoded = json_decode($response, true);
    $answer = trim($decoded['choices'][0]['message']['content'] ?? '');

    return $answer !== '' ? $answer : $baseAnswer;
}

function answer_with_deepseek(string $question): string
{
    $config = app_config();
    $fallback = local_ai_fallback_answer($question);

    if ($config['deepseek_api_key'] === '') {
        log_deepseek_error('Missing DEEPSEEK_API_KEY');
        return $fallback;
    }

    $payload = [
        'model' => $config['deepseek_model'],
        'messages' => [
            [
                'role' => 'system',
                'content' => '你是澄衡财务咨询官网的AI客服。请直接回答用户关于工商注册、个体户/公司选择、财税、现金流、预算、报表、融资资料、成本利润、财务制度和经营管理的问题。语气像真人客服，专业、温和、简洁，控制在180字以内。涉及政策、工商注册、税务、注册地址、注册资本等内容时，提醒以当地市场监管、税务或银行要求为准。不要编造澄衡公司的地址、价格、资质、客户案例、承诺结果，也不要保证融资、贷款、注册或税务结果。用户问无关问题时，简短说明只能解答企业财税和经营相关问题。必要时自然引导用户联系顾问。',
            ],
            [
                'role' => 'user',
                'content' => $question,
            ],
        ],
        'temperature' => 0.35,
        'stream' => false,
    ];

    $url = rtrim($config['deepseek_base_url'], '/') . '/chat/completions';
    $headers = [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $config['deepseek_api_key'],
    ];

    $response = null;
    $error = '';
    $httpCode = 0;

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            CURLOPT_TIMEOUT => 12,
        ]);
        $response = curl_exec($ch);
        $error = curl_error($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
    } else {
        $response = @file_get_contents($url, false, stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => implode("\r\n", $headers),
                'content' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'timeout' => 12,
            ],
        ]));
    }

    if (!$response) {
        log_deepseek_error('No response. HTTP ' . $httpCode . '. ' . $error);
        return $fallback;
    }

    $decoded = json_decode($response, true);
    $answer = trim($decoded['choices'][0]['message']['content'] ?? '');

    if ($answer === '') {
        log_deepseek_error('Empty answer. HTTP ' . $httpCode . '. Body: ' . substr($response, 0, 500));
        return $fallback;
    }

    return $answer;
}

function require_admin(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['admin_logged_in'])) {
        header('Location: login.php');
        exit;
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
