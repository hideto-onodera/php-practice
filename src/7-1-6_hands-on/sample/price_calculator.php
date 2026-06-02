<?php
//商品情報の定義
$product_name = "ノートパソコン";
$price = 80000;
$quantity = 2;
$tax_rate = 0.1;

//計算処理
$sub_total = $price * $quantity;
$tax_amount = $sub_total * $tax_rate;
$total = $sub_total + $tax_amount;

//結果の表示
echo "商品名: " . $product_name . "<br>";
echo "単価: " . $price . "円<br>";
echo "数量: " . $quantity . "個<br>";
echo "小計: " . $sub_total . "円<br>";
echo "消費税(" . ($tax_rate * 100) . "%): " . $tax_amount . "円<br>";
echo "<strong>合計金額: " . $total . "円</strong><br>";

?>