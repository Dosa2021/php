<!DOCTYPE html>
<html lang="ja">
<body>
  <?php
    echo 10 . PHP_EOL;
    echo 1_000_000 . PHP_EOL;
    // NOTE: 1.2 x 1,000
    echo 1.2e3 . PHP_EOL;
    echo 1.2e-3 . PHP_EOL;

    # コメント
    // コメント
    /*
     コメント
     */

    echo '演算' . PHP_EOL;
  ?>
  <br>
  <?php
    echo '演算' . PHP_EOL;
    echo 10 + 3 . PHP_EOL;
    echo 10 - 3 . PHP_EOL;
    echo 10 * 3 . PHP_EOL;
    echo 10 ** 3 . PHP_EOL;
    echo 10 / 3 . PHP_EOL;
    echo 10 % 3 . PHP_EOL;
    echo 10 + 3 . PHP_EOL;

  ?>
  <br>
  <?php
    echo '変数' . PHP_EOL;
    $price = 150;
    echo $price * 2 . PHP_EOL;
    echo $price * 3 . PHP_EOL;
    echo '変数の再代入' . PHP_EOL;
    $price = 151;
    echo $price * 2 . PHP_EOL;
    echo $price * 3 . PHP_EOL;


  ?>
  <br>
  <?php
    echo '変数の再代入' . PHP_EOL;
    $price = 150;
    echo $price * 2 . PHP_EOL;
    echo $price * 3 . PHP_EOL;
  ?>
  <br>
  <?php
    echo '定数' . PHP_EOL;
    $price = 150;
    const RATE = 1.1;
    echo $price * RATE . PHP_EOL;
  ?>
  <br>
  <?php
    echo '文字列' . PHP_EOL;
    echo 'Hello' . PHP_EOL;

    $name = 'Saburo';
    echo "Hello {$name}" . PHP_EOL;
  ?>

  <br>
  <?php
    /*
    echo 'fgets' . PHP_EOL;

    $name = fgets(STDIN);
    echo $name . PHP_EOL;
    */
  ?>

  <br>
  <?php
    echo 'debug' . PHP_EOL;

    $name = 'Saburo';
    var_dump($name);
    echo $name;
    print $name;
  ?>

  <br>
  <?php
    echo '文字列操作' . PHP_EOL;

    $name = 'Taro';
    echo "Hello {$name}" . PHP_EOL;
    echo "Hello " . $name . PHP_EOL;
  ?>

  <br>
  <?php
    echo 'キャスト' . PHP_EOL;

    $name = 'Taro';
    echo "Hello {$name}" . PHP_EOL;
    echo "Hello " . $name . PHP_EOL;
  ?>
</body>
</html>
