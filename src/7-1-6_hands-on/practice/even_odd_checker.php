<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>偶数・奇数判定プログラム</title>
</head>

<body>
    <div>
        <h1>偶数・奇数判定プログラム</h1>
        <?php
        //変数の定義
        $number = 50;

        //偶数・奇数判定及び結果の表示
        if ($number % 2 == 0) {
            echo "{$number}は偶数です";
        } else {
            echo "{$number}は奇数です";
        }
        ?>
    </div>
</body>

</html>