<?php
// データベース接続設定
$dsn = 'mysql:host=localhost;dbname=karaoke_db;charset=utf8mb4';
$user = 'karaoke_user';       // 設定した専用ユーザー
$password = 'karaoke_pass';   // 設定したパスワード

try {
    // PDOを使ってデータベースに接続
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 【1. 参加申し込み機能】フォームからデータが送られてきたらデータベースに保存
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['name']) && !empty($_POST['song_title'])) {
        $stmt = $pdo->prepare("INSERT INTO participants (name, song_title) VALUES (:name, :song_title)");
        $stmt->execute([
            ':name' => $_POST['name'],
            ':song_title' => $_POST['song_title']
        ]);
        $message = "申し込みが完了しました！";
    }

    // 【2. 主催者用の表示機能】登録されている参加者データを全件取得
    $stmt = $pdo->query("SELECT * FROM participants ORDER BY created_at DESC");
    $participants = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // エラー時の処理
    die("データベース接続エラー: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>カラオケ大会 参加申し込み</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; max-width: 600px; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .success { color: green; font-weight: bold; }
    </style>
</head>
<body>
    <h1>カラオケ大会 参加申し込みフォーム</h1>
    
    <!-- 申し込み成功時のメッセージ表示 -->
    <?php if (!empty($message)): ?>
        <p class="success"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <!-- 申し込み用入力フォーム -->
    <form method="POST" action="">
        <p>
            <label for="name">お名前：</label><br>
            <input type="text" id="name" name="name" required>
        </p>
        <p>
            <label for="song_title">歌う曲名：</label><br>
            <input type="text" id="song_title" name="song_title" required>
        </p>
        <button type="submit">申し込む</button>
    </form>

    <hr style="margin: 30px 0;">

    <!-- 主催者用：参加者一覧表示 -->
    <h2>【主催者用】参加者一覧</h2>
    <?php if (!empty($participants)): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>お名前</th>
                <th>曲名</th>
                <th>申込日時</th>
            </tr>
            <?php foreach ($participants as $p): ?>
                <tr>
                    <td><?php echo htmlspecialchars($p['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($p['song_title'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($p['created_at'], ENT_QUOTES, 'UTF-8'); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>まだ申し込みはありません。</p>
    <?php endif; ?>
</body>
</html>