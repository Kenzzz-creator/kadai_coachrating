<?php

// 1. POSTデータ取得
$name = $_POST["name"];
$coachname = $_POST["coach_name"];
$rating    = $_POST["rating"];
$comment   = $_POST["comment"];

// 2. 書き込み文字列の作成
$c   = ",";
// 最後を $comment にすることで、行末の余計なカンマを防げます
$str = $name . $c . $coachname . $c . $rating . $c . $comment;

// 3. File書き込み
// dataフォルダが存在することを確認してくださいね
$file = fopen("data/data.txt", "a"); 
fwrite($file, $str . "\n");
fclose($file);

// 4. 送信後の画面（真っ白にならないように）
echo "データを保存しました。";
echo '<br><a href="post.php">戻る</a>';
?>
