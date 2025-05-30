<html>
  <head?>
    <title>お問い合わせ一覧画面
    </title>
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
    <?php
$servername = "localhost";
$username = "user";
$password = password;
$dbname = "contact_info";

$conn = new mysqli($age, $gender,$question);
$sql = "SELECT age, gender ,question FROM contact_info";

?>

<a href="work.php" class="main_page">メインページへ戻る</a>
  </body>
</html>