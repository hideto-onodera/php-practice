<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>割引価格計算</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: aquamarine;
        }

        .result {
            background-color: brown;
            padding: 30px;
            border-radius: 45px;
            box-shadow: 0 2px 16px rgba(0, 0, 0, 0.5);
        }

        h1 {
            color: mediumvioletred;
            text-align: center;
        }

        .line {
            margin: 10px 10px;
            font-size: 18px;
            color: green;
        }

        .discount_price {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #0066cc;
            font-size: 20px;
            font-weight: bold;
            color: #0066cc;
        }
    </style>
</head>

<body>
    <div class="result">
        <h1>商品割引価格計算</h1>
        <?php
        //変数の定義
        $original_price = 5000;
        $discount_rate = 0.20;

        //計算処理
        $discount_amount = $original_price * $discount_rate;
        $discount_price = $original_price - $discount_amount;
        $discount_percent = $discount_rate * 100;

        // 結果の表示
        echo "<div class='line'>割引計算</div>";
        echo "<div class='line'>元の価格: {$original_price}円</div>";
        echo "<div class='line'>割引率: {$discount_percent}%</div>";
        echo "<div class='discount_price'><strong>割引価格: {$discount_price}円</strong></div>";

        ?>
    </div>

</body>

</html>