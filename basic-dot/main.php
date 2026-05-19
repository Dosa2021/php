<?php
    // echo 10;
    // echo 200;

    // 改行
    // echo 10 . PHP_EOL;
    // echo 200 . PHP_EOL;


// echo 10 . PHP_EOL;
// echo -8 . PHP_EOL;
// echo 2.5 . PHP_EOL;
// echo 1_000_000 . PHP_EOL;
// echo 1.2e3 . PHP_EOL;

// コメント

/*
コメント複数
*/


#05 数値の演算をしてみよう

// echo 10 + 3 . PHP_EOL;
// echo 10 - 3 . PHP_EOL;
// echo 10 * 3 . PHP_EOL;
// echo 10 ** 3 . PHP_EOL;
// echo 10 / 3 . PHP_EOL;
// echo 10 % 3 . PHP_EOL;
// echo 10 + 2 * 3 . PHP_EOL;
// echo (10 + 2) * 3 . PHP_EOL;

// ---------------------------------------
#06 変数を使ってみよう

// echo 150 * 120 . PHP_EOL;
// echo 150 * 130 . PHP_EOL;
// echo 150 * 140 . PHP_EOL;

// $price = 150;
// echo $price * 120 . PHP_EOL;
// echo $price * 130 . PHP_EOL;
// echo $price * 140 . PHP_EOL;

// ---------------------------------------
#07 変数に値を再代入してみよう

// $price = 150;
// // $price = $price + 1;
// // $price += 1;
// $price ++;
// echo $price * 120 . PHP_EOL;
// echo $price * 130 . PHP_EOL;
// echo $price * 140 . PHP_EOL;

// ---------------------------------------
#08 定数を使ってみよう

// $price = 150;
// $rate = 1.1;
// const RATE = 1.1;
// echo $price * 120 * RATE . PHP_EOL;
// echo $price * 130 * RATE . PHP_EOL;
// echo $price * 140 * RATE . PHP_EOL;

// $price ++;
// echo $price * 120 * RATE . PHP_EOL;
// echo $price * 130 * RATE . PHP_EOL;
// echo $price * 140 * RATE . PHP_EOL;

// ---------------------------------------
#09 変数や定数の命名ルールを知っておこう
#10 文字列を扱ってみよう

// echo 'Hello Taro' . PHP_EOL;
// echo "Hello jiro" . PHP_EOL;

// $name = 'Saburo';
// echo "Hello {$name}" . PHP_EOL;

// ---------------------------------------
#11 fgetsでユーザーからの入力を受け取ろう
// echo "Your Name? ";
// // $name = fgets(STDIN);
// $name = trim(fgets(STDIN));

// var_dump($name);
// echo $name . PHP_EOL;

// ---------------------------------------
#13 文字列の操作をしてみよう

// echo "Your Name? ";
// $name = trim(fgets(STDIN));

// echo $name[0] . PHP_EOL;
// echo $name[1] . PHP_EOL;
// echo $name[2] . PHP_EOL;
// $name[0] = '*';
// $name[1] = '*';
// $name[2] = '*';
// echo $name . PHP_EOL;

// ---------------------------------------
#14 キャストでデータ型を変換してみよう

echo "Price? ";
// fgetsで受け取るのは文字列
// $price = trim(fgets(STDIN));
$price = (int) fgets(STDIN);
var_dump($price);


// ---------------------------------------
// echo "本当に削除を実行しますか？ (y/n): ";

// // ユーザーの入力を1行読み取る
// $input = fgets(STDIN);

// // 入力をトリム（改行コード除去）して小文字に統一
// $answer = strtolower(trim($input));

// if ($answer === 'y' || $answer === 'yes') {
//     echo "実行します...\n";
//     // ここに削除処理（$this->PiaCards->delete... など）を記述
// } else {
//     echo "キャンセルしました。\n";
//     exit; // 処理を中断
// }