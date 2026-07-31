<?php
// データベース接続設定の例
$dsn = 'mysql:host=localhost;dbname=karaoke_db;charset=utf8mb4';
$user = 'karaoke_user';       // ここを root から変更
$password = 'karaoke_pass';   // ここをパスワードに変更

try {
    // PDOを使ってデータベースに接続
    $pdo = new PDO($dsn, $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // グルメと旅行のスポット情報を取得するSQL
    $sql = "SELECT spot_name, category, description FROM participants WHERE category IN ('gourmet', 'travel') ORDER BY created_at DESC LIMIT 3";
    $stmt = $pdo->query($sql);
    
    // 結果を配列として取得
    $spots = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    // エラー時の処理
    die("データベース接続エラー: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>らくたび - 新着スポット</title>
</head>
<body>
    <h1>らくたび 新着スポット情報</h1>
    
    <?php if (!empty($spots)): ?>
        <ul>
            <?php foreach ($spots as $spot): ?>
                <li>
                    <!-- htmlspecialcharsで安全にエスケープ処理 -->
                    <strong><?php echo htmlspecialchars($spot['spot_name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                    (<?php echo htmlspecialchars($spot['category'], ENT_QUOTES, 'UTF-8'); ?>)
                    <p><?php echo htmlspecialchars($spot['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>現在登録されているスポットはありません。</p>
    <?php endif; ?>
</body>
</html>