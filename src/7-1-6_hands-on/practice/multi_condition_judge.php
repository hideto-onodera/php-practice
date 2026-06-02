<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>複数条件の判定</title>
</head>

<body>
    <div>
        <h1>割引の条件</h1>
        <?php
        //変数の定義
        $age = 70;
        $is_member = true;
        $is_student = false;

        //条件1.18歳以上かつ会員
        if ($age >= 18 && $is_member) {
            echo "割引が適用されます<br>";
        }

        //条件2.65歳以上または学生
        if ($age >= 65 || $is_student) {
            echo "シニア・学生割引が適用されます<br>";
        }
        ?>
    </div>

    <!--確認用パス：http://localhost:8000/7-1-6_hands-on/practice/multi_condition_judge.php-->

</body>

</html>