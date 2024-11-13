<?php
session_start();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = validation($_POST);   
    if (empty($errors)) {
        $_SESSION['form_data'] = $_POST;
        $_SESSION['from_confirmation'] = true;  //フラグ
      //   var_dump(4);
      // exit;
        header('Location: ./confirmation.php');
        exit;
        
    } else {
        $_SESSION['errors'] = $errors;
        $_SESSION['form_data'] = $_POST;
        header('Location: ./work.php#contact');   //id="contact"の位置に移動
        exit;
     }
}

$formData = $_SESSION['form_data'] ?? [];   
$errorMessages = $_SESSION['errors'] ?? [];
unset($_SESSION['errors'], $_SESSION['form_data']);   //リロード時にデータが残らないようにする

var_dump($_SERVER['REQUEST_METHOD']);
var_dump($_SESSION['form_data']);
// echo $_SERVER['REQUEST_METHOD'];
// exit;
?>

<!DOCTYPE html>
<html>
<head>
    <title>株式会社LWF</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0" />
    <link rel="stylesheet" href="./work.css" />
</head>
<body>
  <!-- ヘッダー〜メイン画像 -->
  <header>
      <div class="header">
        <h1>株式会社LWF</h1>
        <ul class="menuList">
          <li><a href="#fruitsLife">果物のある生活</a></li>
          <li><a href="#fruitsIntroduce">果物紹介</a></li>
          <li><a href="#contact">お問い合わせ</a></li>
        </ul>
      </div>
    </header>
    <!-- ハンバーガーメニュー -->
    <button class="hamburger" id="hamClick">
      <span></span>
      <span></span>
      <span></span>
    </button>
    <div class="hamburgerListContainer">
      <nav>
        <ul class="hamburgerList" id="hamLink">
          <li class="hamListClick"><a href="#fruitsLife">果物のある生活</a></li>
          <li class="hamListClick"><a href="#fruitsIntroduce">果物紹介</a></li>
          <li class="hamListClick"><a href="#contact">お問い合わせ</a></li>
        </ul>
      </nav>
    </div>
    <div class="hamMask" id="maskSpace"></div>

    <section>
      <div class="main">
        <div class="mainImage">
          <img src="img/main.jpg" />
          <div class="mainText">
            <p class="appearText">果物のある生活を</p>
          </div>
        </div>
      </div>
    </section>

    <!-- 果物のある生活 -->
    <section class="fruitsLife" id="fruitsLife">
      <h2 class="centerText">果物のある生活</h2>
      <div class="flexContainer">
        <div class="flexBox">
          <div class="circleOrange circleParent circleAppear">
            <div class="ciecleText"><h1>健康</h1></div>
          </div>

          <h3>健康的な生活の助けに</h3>
          <div class="textBox textBoxAppear">
            <p>いつの時代も、健康の悩みは尽きないものです。</p>
            <p>
              食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。
            </p>
            <p>
              そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。
            </p>
            <p>
              認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
            </p>
          </div>
        </div>
        <div class="flexBox">
          <div class="circlePink circleParent circleAppear">
            <div class="ciecleText"><h1>美容</h1></div>
          </div>

          <h3>内側からキレイに</h3>
          <div class="textBox textBoxAppear">
            <p>果物には美容効果もあります。</p>
            <p>
              酸化はシミ・シワ・たるみの原因になりますが、<strong
              ></strong>ぶどうに含まれるアントシアンは体の酸化を防ぎます。
            </p>
            <p>
              ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。
            </p>
            <p>
              知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。
            </p>
            <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
          </div>
        </div>
        <div class="flexBox">
          <div class="circleGreen circleParent circleAppear">
            <div class="ciecleText"><h1>贈品</h1></div>
          </div>

          <h3>友達から大切な人まで</h3>
          <div class="textBox textBoxAppear">
            <p>最近果物を食べましたか？</p>
            <p>
              お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。
            </p>
            <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
            <p>
              そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。
            </p>
            <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
          </div>
        </div>
      </div>
    </section>
    <!-- 果物紹介 -->
    <section class="fruitsIntroduce" id="fruitsIntroduce">
      <h2 class="centerText">果物紹介</h2>
      <div class="fruitsContainer orange" id="box1">
        <div class="fruitsBox fruitsBoxImg">
          <img src="img/orange.jpg" class="imageSize" />
        </div>
        <div class="fruitsBox fruitsBoxTxt">
          <p>オレンジ</p>
          <h1>効能</h1>
          <h2>豊富なビタミンCには美容効果がある</h2>
          <h2>
            ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑<br />え代謝を良くする
          </h2>
          <h2>抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</h2>
          <h1 class="lineHeight">良いオレンジの選び方</h1>
          <h2>濃いオレンジ色でツヤがある</h2>
          <h2>持つと重量感がある</h2>
          <h2>皮が薄めでなめらか</h2>
        </div>
      </div>
      <div class="fruitsContainer purple" id="box2">
        <div class="fruitsBox fruitsBoxImg">
          <img src="img/grape.jpg" class="imageSize" />
        </div>
        <div class="fruitsBox fruitsBoxTxt">
          <p>ぶどう</p>
          <h1>効能</h1>
          <h2>眼精疲労に効果があるアントシアンを多く含む</h2>
          <h2>
            赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる
          </h2>
          <h2>果実に多く含まれるブドウ糖には疲労回復効果がある</h2>
          <h1 class="lineHeight">良いブドウの選び方</h1>
          <h2>軸がきれいな緑色をしている</h2>
          <h2>皮にブルーム(白い粉)がついている</h2>
          <h2>ハリがある</h2>
        </div>
      </div>
      <div class="fruitsContainer red" id="box3">
        <div class="fruitsBox fruitsBoxImg">
          <img src="img/strawberry.jpg" class="imageSize" />
        </div>
        <div class="fruitsBox fruitsBoxTxt">
          <p>イチゴ</p>
          <h1>効能</h1>
          <h2>豊富なビタミンCには美容効果がある</h2>
          <h2>貧血予防になる葉酸を含む</h2>
          <h2>血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</h2>
          <h1 class="lineHeight">良いイチゴの選び方</h1>
          <h2>ヘタがピンとしている</h2>
          <h2>果実の先端まで赤い</h2>
          <h2>甘い香りがする</h2>
        </div>
      </div>
      <!-- ボタン -->
      <div class="btnContainer">
        <div onclick="showBox(1)" class="btnOrange"></div>
        <div onclick="showBox(2)" class="btnGrape"></div>
        <div onclick="showBox(3)" class="btnStrawberry"></div>
      </div>
    </section>
<!-- お問い合わせ -->

<section class="contact" id="contact">
<form action="./confirmation.php" method="POST" class="form">
    <h2 class="centerText">お問い合わせ</h2>
        <table>
            <tr>
                <th>お名前</th>
                <td>
                    <input type="text" class="name" name="user" maxlength="30" required value="<?= htmlspecialchars($formData['user'] ?? '', ENT_QUOTES) ?>" />
                    <?php if (isset($errorMessages['user'])): ?>
                        <p class="error"><?= htmlspecialchars($errorMessages['user'], ENT_QUOTES) ?></p>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th>ご年齢</th>
                <td>
                    <select class="age" name="age" required>
                        <?php
                        $ages = ["20歳未満", "20〜29歳", "30〜39歳", "40〜49歳", "50〜59歳", "60〜69歳", "70歳以上"];
                        foreach ($ages as $age) {
                            $selected = ($formData['age'] ?? '') === $age ? 'selected' : '';
                            echo "<option value='{$age}' {$selected}>{$age}</option>";
                        }
                        ?>
                    </select>
                    <?php if (isset($errorMessages['age'])): ?>
                        <p class="error"><?= htmlspecialchars($errorMessages['age'], ENT_QUOTES) ?></p>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th>性別</th>
                <td>
                    <input type="radio" name="gender" value="男性" required <?= (isset($formData['gender']) && $formData['gender'] === '男性') ? 'checked' : '' ?> />男性<br>
                    <input type="radio" name="gender" value="女性" required <?= (isset($formData['gender']) && $formData['gender'] === '女性') ? 'checked' : '' ?> />女性
                    <?php if (isset($errorMessages['gender'])): ?>
                        <p class="error"><?= htmlspecialchars($errorMessages['gender'], ENT_QUOTES) ?></p>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <th>お問い合わせ内容</th>
                <td>
                    <textarea name="contact" class="content" maxlength="1000" required><?= htmlspecialchars($formData['contact'] ?? '', ENT_QUOTES) ?></textarea>
                    <?php if (isset($errorMessages['contact'])): ?>
                        <p class="error"><?= htmlspecialchars($errorMessages['contact'], ENT_QUOTES) ?></p>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
        <div class="center">
            <p>上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <input type="submit" name="submit" value="送信" />
        </div>
    </form>
</section>

    <!-- フッター -->
    <footer>
      <div class="footerSpace">
        <small>2022 ©Carecon</small>
      </div>
    </footer>
    <script src="work.js"></script>
</body>
</html>