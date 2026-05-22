<?php

require __DIR__ . '/../lib/app.php';
require_admin();

$pdo = app_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare('UPDATE missed_questions SET status = "handled", handled_at = :handled_at WHERE id = :id');
        $stmt->execute([':id' => $id, ':handled_at' => date('Y-m-d H:i:s')]);
    }

    header('Location: index.php');
    exit;
}

$questions = $pdo
    ->query('SELECT id, question, ip, status, created_at, handled_at FROM missed_questions ORDER BY id DESC LIMIT 200')
    ->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>未命中问题后台 | 澄衡财务咨询</title>
  <style>
    body { margin: 0; font-family: "Microsoft YaHei", Arial, sans-serif; background: #f4f7f6; color: #172026; }
    header { display: flex; justify-content: space-between; align-items: center; padding: 20px clamp(18px, 5vw, 64px); background: #fff; border-bottom: 1px solid #d9e0e4; }
    h1 { margin: 0; font-size: 24px; }
    a { color: #0e6b54; text-decoration: none; font-weight: 700; }
    main { padding: 28px clamp(18px, 5vw, 64px); }
    table { width: 100%; border-collapse: collapse; background: #fff; border: 1px solid #d9e0e4; border-radius: 8px; overflow: hidden; }
    th, td { padding: 14px; border-bottom: 1px solid #e7ecef; text-align: left; vertical-align: top; font-size: 14px; }
    th { background: #eef4f2; color: #3c4b52; }
    tr:last-child td { border-bottom: 0; }
    .badge { display: inline-flex; padding: 4px 8px; border-radius: 99px; background: #fff8ea; color: #7a561f; font-weight: 700; font-size: 12px; }
    .badge.done { background: #e8f5ef; color: #0e6b54; }
    button { border: 0; border-radius: 8px; padding: 8px 12px; background: #0e6b54; color: #fff; font: inherit; font-weight: 700; cursor: pointer; }
    .empty { padding: 28px; background: #fff; border: 1px solid #d9e0e4; border-radius: 8px; color: #66747f; }
    @media (max-width: 760px) {
      table, thead, tbody, tr, th, td { display: block; }
      thead { display: none; }
      tr { border-bottom: 1px solid #d9e0e4; }
      td { border-bottom: 0; }
      td::before { content: attr(data-label); display: block; margin-bottom: 4px; color: #66747f; font-size: 12px; font-weight: 700; }
    }
  </style>
</head>
<body>
  <header>
    <h1>未命中问题后台</h1>
    <a href="logout.php">退出</a>
  </header>
  <main>
    <?php if (!$questions): ?>
      <div class="empty">目前还没有未命中问题。</div>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>时间</th>
            <th>问题</th>
            <th>IP</th>
            <th>状态</th>
            <th>操作</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($questions as $question): ?>
            <tr>
              <td data-label="时间"><?= e($question['created_at']) ?></td>
              <td data-label="问题"><?= e($question['question']) ?></td>
              <td data-label="IP"><?= e($question['ip'] ?? '') ?></td>
              <td data-label="状态">
                <?php if ($question['status'] === 'handled'): ?>
                  <span class="badge done">已处理</span>
                <?php else: ?>
                  <span class="badge">待处理</span>
                <?php endif; ?>
              </td>
              <td data-label="操作">
                <?php if ($question['status'] !== 'handled'): ?>
                  <form method="post">
                    <input type="hidden" name="id" value="<?= (int)$question['id'] ?>">
                    <button type="submit">标记已处理</button>
                  </form>
                <?php else: ?>
                  <?= e($question['handled_at'] ?? '') ?>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </main>
</body>
</html>
