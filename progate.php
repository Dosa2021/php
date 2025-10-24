<!DOCTYPE html>
<html lang="ja">
  <body>

  <?php
    $name = 'Bob';
    echo $name;
  ?>
  <div></div>
  <?php
    $name = 'Bob';

    echo "こんにちは、{$name}さん";
  ?>
  <div></div>
  <?php
    $x = 19;
    if ($x > 10 && $x < 30) {
      echo 'xは10より大きい、かつ30より小さい';
      echo "-----{$x}";
    } elseif ($x >= 20) {
      echo 'xは30以下、20以上';
    } else {
      echo "xは20より小さい";
    }
  ?>
  <div></div>
  <?php 
    $y = 20;
    if (!($y == 30)) {
      echo 'yは30ではない';
    }
  ?>

  <!-- 関数 -->
  <div></div>
  <?php 
    function printHoge($radius) {
      echo 'radius-----';
      echo $radius;
    }
    printHoge(5);
  ?>

  </body>
</html>
