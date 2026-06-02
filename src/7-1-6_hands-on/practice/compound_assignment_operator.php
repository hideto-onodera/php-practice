<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>複合代入演算子の練習</title>
</head>

<body>
    <div>
        <h1>ゲームのスコア計算シミュレート</h1>
        <?php
        //初期スコア
        $score = 100;
        echo "初期スコア: {$score}点<br>";

        //ボーナスステージクリアで獲得するスコア
        $score += 50;
        echo "ボーナス後: {$score}点<br>";

        //ダメージで減点されるスコア
        $score -= 30;
        echo "ダメージ後: {$score}点<br>";

        //2倍アイテムを取得した場合のスコア
        $score *= 2;
        echo "2倍アイテム取得: {$score}点<br>";

        //最終スコア
        echo "<strong>最終スコア: {$score}点</strng><br>";

        ?>
    </div>

    <!--確認用パス：http://localhost:8000/7-1-6_hands-on/practice/compound_assignment_operator.php-->

</body>

</html>