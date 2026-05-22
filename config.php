<?php

return [
    'site_name' => '澄衡财务咨询',
    'wechat_id' => getenv('CONSULTANT_WECHAT') ?: 'chengheng-finance',
    'wechat_qr_image' => getenv('CONSULTANT_WECHAT_QR') ?: 'assets/wechat-qr.png',
    'max_effective_questions' => (int)(getenv('MAX_EFFECTIVE_QUESTIONS') ?: 8),
    'chat_session_idle_reset_seconds' => (int)(getenv('CHAT_SESSION_IDLE_RESET_SECONDS') ?: 1800),
    'chat_counter_version' => '2026-05-15-v2',

    'deepseek_api_key' => getenv('DEEPSEEK_API_KEY') ?: '',
    'deepseek_base_url' => getenv('DEEPSEEK_BASE_URL') ?: 'https://api.deepseek.com',
    'deepseek_model' => getenv('DEEPSEEK_MODEL') ?: 'deepseek-chat',

    'admin_user' => getenv('ADMIN_USER') ?: 'admin',
    // Default password: admin123. Replace this hash before deploying.
    'admin_password_hash' => getenv('ADMIN_PASSWORD_HASH') ?: '$2b$10$ms6H8QTOPfLEGeFoskvLPOmOosH.x618Tmn..oNTH37uEj4SYQvpa',

    'database_path' => __DIR__ . '/storage/missed_questions.sqlite',
];
