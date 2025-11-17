<?php

$from_confirm = isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], 'confirm.php') !== false;

$is_refresh = isset($_SERVER['HTTP_CACHE_CONTROL']) && $_SERVER['HTTP_CACHE_CONTROL'] === 'max-age=0';
session_start();

if (!$from_confirm || $is_refresh) {
    unset($_SESSION['username'], $_SESSION['age'], $_SESSION['gender'], $_SESSION['content']);
}

$username = $_SESSION['username'] ?? '';
$age = $_SESSION['age'] ?? '';
$gender = $_SESSION['gender'] ?? '';
$content = $_SESSION['content'] ?? '';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'] ?? '';
    $age = $_POST['age'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $content = $_POST['content'] ?? '';


    if (empty($username)) {
        $errors['username'] = 'このフィールドに入力してください。';
    } elseif (mb_strlen($username) > 30) {
        $errors['username'] = 'お名前は30文字以内で入力してください';
    }

    if (empty($age)) {
    $errors['age'] = '年齢を選択してください。';
    }

    if (empty($gender)) {
        $errors['gender'] = 'これらのオプションから選んでください';
    }

    if(empty($content)) {
        $errors['content'] = 'このフィールドに入力してください。';
    } elseif (mb_strlen($content) > 1000) {
        $errors['content'] = 'お問い合わせ内容は1000文字以内で入力してください';
    }

    if (empty($errors)) {
        $_SESSION['username'] = $username;
        $_SESSION['age'] = $age;
        $_SESSION['gender'] = $gender;
        $_SESSION['content'] = $content;

        header('Location: confirm.php');
        exit;
    }
}
?>

<?php if (!empty($errors)): ?>
<script>
    window.addEventListener('DOMContentLoaded', () => {
        location.hash = "#inquiry-title";
    });
</script>

<?php endif; ?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <title>株式会社LWF</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work.css">
</head>

<body>
  <?php if (!empty($errors)): ?>
  <script>
      window.addEventListener('DOMContentLoaded', () => {
      location.hash = "#inquiry-title";
    });
  </script>
  <?php endif; ?>

    <nav class="global-nav">
        <div class="logo-div">
            <p class="company-name">株式会社LWF</p>
        </div>

        <div class="inner-nav-ul">
            <ul class="li-collection">
                <li class="global-li">
                    <a href="#life" class="global-anchor">果物のある生活</a>
                </li>
                <li class="global-li">
                    <a href="#introduction" class="global-anchor">果物紹介</a>
                </li>
                <li class="global-li">
                    <a href="#inquiry-title" class="global-anchor">お問い合わせ</a>
                </li>
            </ul>
        </div>
    </nav>

    <div id="nav-drawer">
        <input id="nav-input" type="checkbox" class="nav-unshown">
            <label id="nav-open" for="nav-input">
                <span></span>
            </label>

            <label  id="nav-close" class="nav-unshown" for="nav-input"></label>

            <div id="nav-content">
              <ul class="li-collection">
                <li class="global-li">
                    <a href="#life" class="global-anchor">果物のある生活</a>
                </li>
                <li class="global-li">
                    <a href="#introduction" class="global-anchor">果物紹介</a>
                </li>
                <li class="global-li">
                    <a href="#inquiry-title" class="global-anchor">お問い合わせ</a>
                </li>
              </ul>
            </div>
    </div>
    <div class="main">
        <div class="top-area">
            <div class="text-box">
                <p class="top-text top-text-after">果物のある生活</p>
            </div>
        </div>

        <h2 id="life" class="sub-title">果物のある生活</h2>
        <div id="content-1">
            <div class="content-child">
                <div class="title-bg bg-color1">
                    <h2 class="circle-title">健康</h2>
                </div>
                <div class="explain-area">
                    <h3 class="content-h3">健康的な生活の助けに</h3>
                    <p class="content-text content-text-after">いつの時代も、健康の悩みは尽きないものです。</p>
                    <p class="content-text content-text-after">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                    <p class="content-text content-text-after">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                    <p class="content-text content-text-after">認知機能を向上させる<span>プラム</span>、がんを抑える<span>柑橘類</span>、胃腸の不快感を和らげる<span>キウイ</span>など挙げればきりがないほどです。</p>
                </div>
            </div>
           
            <div class="content-child">
                <div class="title-bg bg-color2">
                    <h2 class="circle-title">美容</h2>
                </div>
                <div class="explain-area">
                    <h3 class="content-h3">内側からキレイに</h3>
                    <p class="content-text content-text-after">果物には美容効果もあります。</p>
                    <p class="content-text content-text-after">酸化はシミ・シワ・たるみの原因になりますが、<span>ぶどう</span>に含まれるアントシアンは体の酸化を防ぎます。</p>
                    <p class="content-text content-text-after">ビタミンCたっぷりの<span>柿</span>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                    <p class="content-text content-text-after">知る人ぞ知る<span>カムカム</span>には、美白効果があるエラグ酸が含まれています。></p>
                    <p class="content-text content-text-after">色々な果物を調べてみるのも楽しめるかもしれません。</p>
                </div>
            </div>

            <div class="content-child">
                <div class="title-bg bg-color3">
                   <h2 class="circle-title">贈品</h2>
                </div>
                <div class="explain-area">
                    <h3 class="content-h3">友達から大切な人まで</h3>
                    <p class="content-text content-text-after">最近果物を食べましたか？</p>
                    <p class="content-text content-text-after">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                    <p class="content-text content-text-after">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                    <p class="content-text content-text-after">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                    <p class="content-text content-text-after">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                </div>
            </div>

        </div>    
    </div>

    <h2 id="introduction" class="sub-title">果物紹介</h2>
    <div class="fruit-div">
        <div class=orange-div>
            <div class="img-div">
                <img class="img"src="orange.jpg">
            </div>
            <div class="slider-div slider-div1">
                <h3 class="fruit-name">オレンジ</h3>
                <h4 class="content-subtitle">効能</h4>
                <ul class="content-ul">
                    <li class="li-text">豊富なビタミンCには美容効果がある</li>
                    <li class="li-text">ビタミンの１種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                    <li class="li-text">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                </ul>
                <h4 class="content-subtitle">良いオレンジの選び方</h4>
                <ul class="content-ul">
                    <li class="li-text">濃いオレンジ色でつやがある</li>
                    <li class="li-text">持つと重量感がある</li>
                    <li class="li-text">皮は薄めでなめらか</li>
                </ul>
            </div>
        </div>

        <div class="grape-div">
            <div class="img-div">
                <img class="img" src="grape.jpg">
            </div>
            <div class="slider-div slider-div2">
                <h3 class="fruit-name">ブドウ</h3>
                <h4 class="content-subtitle">効能</h4>
                <ul class="content-ul">
                    <li class="li-text">眼精疲労に効果があるアントシアニンを多く含む</li>
                    <li class="li-text">赤ブドウに含まれるヘスベラトロールは発がん抑制作用があるとされている</li>
                    <li class="li-text">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                </ul>
                <h4 class="content-subtitle">良いブドウの選び方</h4>
                <ul class="content-ul">
                    <li class="li-text">軸がきれいな緑色をしている</li>
                    <li class="li-text">皮にブルーム（白い粉）がついている</li>
                    <li class="li-text">ハリがある</li>
                </ul>
            </div>
        </div>

        <div class="strawberry-div">
            <div class="img-div">
                <img class="img" src="strawberry.jpg">
            </div>
            <div class="slider-div slider-div3">
                <h3 class="fruit-name">イチゴ</h3>
                <h4 class="content-subtitle">効能</h4>
                <ul class="content-ul">
                    <li class="li-text">豊富なビタミンCには美容効果がある</li>
                    <li class="li-text">貧血予防になる葉酸を含む</li>
                    <li class="li-text">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                </ul>
                <h4 class="content-subtitle">良いイチゴの選び方</h4>
                <ul class="content-ul">
                    <li class="li-text">ヘタがあピンとしている</li>
                    <li class="li-text">果実の先端まで赤い</li>
                    <li class="li-text">甘い香りがする</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="select-area">
        <div class="button-cover">
            <div class="select-botton select1"></div>
        </div>
        <div class="button-cover">
            <div class="select-botton select2"></div>
        </div>
        <div class="button-cover">
            <div class="select-botton select3"></div>
        </div>
    </div>
    
    <h2 id="inquiry-title" class="sub-title">お問い合わせ</h2>
    <div class="inquiry">
        <form class="main-form" action="" method="post">
            <div class="form-contents">
                <div class="form-row">
                    <div class="form-item">
                        <strong class="form-item-text">お名前</strong>
                    </div>
                    <div class="form-content">
                        <input class="form-input" type="text" name="username"required maxlength="30" 
                        value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>">

                        <?php if (isset($errors['username'])): ?>
                          <p class="error-text"><?php echo $errors['username']; ?></p>
                        <?php endif; ?>

                    </div>
                </div>

                <div class="form-row">
                    <div class="form-item">
                        <strong class="form-item-text">ご年齢</strong>
                    </div>
                    <div class="form-content">
                       <select class="form-select" name="age" type="select">
                         <?php
                          $ages = [
                          1 => '20歳未満',
                          2 => '20～29歳',
                          3 => '30～39歳',
                          4 => '40～49歳',
                          5 => '50～59歳',
                          6 => '60～69歳',
                          7 => '70～79歳',
                          ]; 

                         foreach($ages as $value => $label){
                          if ($age == $value){
                              $selected = 'selected';
                          } else {
                            $selected ='';
                          }
                          echo '<option value="' .$value .'" ' .$selected .'>' .$label .'</option>';
                          }
                          ?>
                      </select>
                       <?php if (isset($errors['age'])): ?>
                          <p class="error-text"><?php echo $errors['age']; ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-item">
                        <strong class="form-item-text">性別</strong>
                    </div>
                    <div class="form-content">
                        <label for="radio1" class="radio-label">
                            <input class="form-radio" id="radio1" type="radio" name="gender" value="1"required data-tip="これらのオプションから選んでください" <?php if ($gender == 1) echo 'checked';?>>男性
                        </label>

                        <label for="radio2" class="radio-label">
                            <input class="form-radio" id="radio2" type="radio" name="gender" value="2"required data-tip="これらのオプションから選んでください" <?php if ($gender == 2) echo 'checked';?>>女性
                        </label>
                        <?php if (isset($errors['gender'])): ?>
                          <p class="error-text"><?php echo $errors['gender']; ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-item">
                        <strong class="form-item-text">お問い合わせ内容</strong>
                    </div>
                    <div class="form-content">
                        <textarea class="form-textarea" name="content" required maxlength="1000" data-tip="このフィールドに入力してください。"><?php echo htmlspecialchars($content, ENT_QUOTES, 'UTF-8'); ?></textarea>
                        <?php if (isset($errors['content'])): ?>
                          <p class="error-text"><?php echo $errors['content']; ?></p>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

            <p class="confirm-text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>   

            <div class="button-div">
            <input class="form-button" type="submit" value="送信">
            </div>
        </form>
    </div>

    <script>
       window.addEventListener("pageshow", () => {
       if (location.hash === "#inquiry-title") {
        const el = document.getElementById("inquiry-title");
       if (el) el.scrollIntoView();
        }
       });
    </script>
    
    <footer class="footer-content">
        <p class="footer-text">2022©Carecon</p>
    </footer>
    <script src="work.js"></script>
</body>
</html>