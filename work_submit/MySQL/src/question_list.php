<?php
echo htmlspecialchars($age); 

$result = array("$age" , "$gender" , "$question");
	foreach ($result as $result_after) {
	  echo $result_after . "\n";
	}

?>
<html>
  <head?>
    <title>お問い合わせ一覧画面
    </title>
    <link rel="stylesheet" href="work.css">
  </head>
  <body>

<a href="work.php" class="main_page">メインページへ戻る</a>
  </body>
</html>