<?php
session_start();
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['form'] ?? [];
session_unset();

function escapeHtml($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

$age_number = [
    "1" => "20歳未溶",
    "2" => "20~29歳",
    "3" => "30~39歳",
    "4" => "40~49歳",
    "5" => "50~59歳",
    "6" => "60~69歳",
    "7" => "70歳以上"
];

$gender_number = [
    "1" => "男性",
    "2" => "女性"
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $content = $_POST['content'] ?? '';
    $request = $_POST['request'] ?? '';

    $errors = [];

    if (trim($name) === '') {
        $errors['name'] = 'この項目は必須です。';
    } elseif (mb_strlen($name) > 30) {
        $errors['name'] = '30文字以内で入力してください。';
    }

    if ($age === '') {
        $errors['age'] = 'この項目は必須です。';
    } elseif (!array_key_exists($age, $age_number)) {
        $errors['age'] = '値が不正です。';
    }

    if ($gender === '') {
        $errors['gender'] = 'この項目は必須です。';
    } elseif (!array_key_exists($gender, $gender_number)) {
        $errors['gender'] = '値が不正です。';
    }

    if (trim($content) === '') {
        $errors['content'] = 'この項目は必須です。';
    } elseif (mb_strlen($content) > 1000) {
        $errors['content'] = '1000文字以内で入力してください。';
    }

    if (mb_strlen($request) > 1000) {
      $errors['request'] = '1000文字以内で入力してください。';
    }

    if (!empty($errors)) {
        $_SESSION['errors'] = $errors;
        $_SESSION['form'] = $_POST;
        header('Location: work.php#inquiry_link');
        exit();
    }

    $_SESSION['form'] = [
    'name' => $name,
    'age' => $age,
    'gender' => $gender,
    'content' => $content,
    'request' => $request,
    'display_flg' => isset($_POST['display_flg']) && $_POST['display_flg'] === '1' ? '1' : '0',
    ];

    $_SESSION['form'] = $_POST;
    $_SESSION['token'] = bin2hex(random_bytes(16));
    header('Location: confirm.php');
    exit();
  }
?>

<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>株式会社LWF</title>
    <link rel="stylesheet" href="work.css?dummy=20240628">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <nav class="global_nav">
      <div class="global_nav_left">
        <p class="company_name">株式会社LWF</p>
      </div>
      <div class="global_nav_right">
        <ul class="global_right_content">
          <li class="global_link"><a href="#lwf_link" class="global_link_text">果物のある生活</a></li>
          <li class="global_link"><a href="#introduction_link" class="global_link_text">果物紹介</a></li>
          <li class="global_link"><a href="#inquiry_link" class="global_link_text">お問い合わせ</a></li>
          <li class="global_link"><a href="list.php" class="global_link_text">お問い合わせ一覧</a></li>
        </ul>
      </div>
    </nav>

    <div class="nav_drawer">
      <input id="nav_input" type="checkbox" class="nav_unshown">
      <label id="nav_open" for="nav_input"><span></span></label>
      <label class="nav_unshown" id="nav_close" for="nav_input"></label>
      <div class="nav_content">
        <ul class="global_right_content">
          <li class="global_link"><a href="#lwf_link" class="global_link_text">果物のある生活</a></li>
          <li class="global_link"><a href="#introduction_link" class="global_link_text">果物紹介</a></li>
          <li class="global_link"><a href="#inquiry_link" class="global_link_text">お問い合わせ</a></li>
          <li class="global_link"><a href="list.php" class="global_link_text">お問い合わせ一覧</a></li>
        </ul>
      </div>
    </div>

    <div class="main">
      <div class="top_area">
        <div class="top_area_center">
          <p class="top_area_center_text top_area_after">果物のある生活を</p>
        </div>
      </div>
      <h2 id="lwf_link" class="lwf_link_h2">果物のある生活</h2>
      <div class="first_content">
        <article class="article_main">
          <div class="title_bg">
            <h2 class="circle_title">健康</h2>
          </div>
          <div class="explain_area">
          <h3 class="sub_title_h3">健康的な生活の助けに</h3>
          <p class="article_p">いつの時代も、健康の悩みは尽きないものです。</p>
          <p class="article_p">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
          <p class="article_p">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
          <p class="article_p">認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。</p>
          </div>
        </article>
        <article class="article_main">
          <div class="title_bg">
            <h2 class="circle_title">美容</h2>
          </div>
          <div class="explain_area">
          <h3 class="sub_title_h3">内側からキレイに</h3>
          <p class="article_p">果物には美容効果もあります。</p>
          <p class="article_p">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
          <p class="article_p">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
          <p class="article_p">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
          <p class="article_p">色々な果物を調べてみるのも楽しめるかもしれません。</p>
          </div>
        </article>
        <article class="article_main">
          <div class="title_bg">
            <h2 class="circle_title">贈品</h2>
          </div>
          <div class="explain_area">
            <h3 class="sub_title_h3">友達から大切な人まで</h3>
            <p class="article_p">最近果物を食べましたか？</p>
            <p class="article_p">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
            <p class="article_p">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
            <p class="article_p">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
            <p class="article_p">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
          </div>
        </article>
      </div>

    <h2 id="introduction_link" class="lwf_link_h2">果物紹介</h2>
    <div class="gallary">
      <div class="slider_div">
        <div class="slider_photo">
          <img class="photo" src="img/orange.jpg">
        </div>
        <div class="slider_right slider_right_color1">
          <h3 class="slider_right_title">オレンジ</h3>
          <h4 class="slider_right_sub_title">効能</h4>
          <ul class="slider_right_ul">
          <li class="slider_right_text">豊富なビタミンCには美容効果がある</li>
          <li class="slider_right_text">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
          <li class="slider_right_text">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
          </ul>
          <h4 class="slider_right_sub_title">良いオレンジの選び方</h4>
          <ul class="slider_right_ul">
          <li class="slider_right_text">濃いオレンジ色でツヤがある</li>
          <li class="slider_right_text">持つと重量感がある</li>
          <li class="slider_right_text">皮が薄めでなめらか</li>
          </ul>
        </div>
      </div>
      <div class="slider_div slider_div_hide">
        <div class="slider_photo">
          <img class="photo" src="img/grape.jpg">
        </div>
        <div class="slider_right slider_right_color2">
          <h3 class="slider_right_title">ブドウ</h3>
          <h4 class="slider_right_sub_title">効能</h4>
          <ul class="slider_right_ul">
          <li class="slider_right_text">眼精疲労に効果があるアントシアンを多く含む</li>
          <li class="slider_right_text">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
          <li class="slider_right_text">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
          </ul>
          <h4 class="slider_right_sub_title">良いブドウの選び方</h4>
          <ul class="slider_right_ul">
          <li class="slider_right_text">軸がきれいな緑色をしている</li>
          <li class="slider_right_text">皮にブルーム(白い粉)がついている</li>
          <li class="slider_right_text">ハリがある</li>
          </ul>
        </div>
      </div>
      <div class="slider_div slider_div_hide">
        <div class="slider_photo">
          <img class="photo" src="img/strawberry.jpg">
        </div>
        <div class="slider_right slider_right_color3">
          <h3 class="slider_right_title">イチゴ</h3>
          <h4 class="slider_right_sub_title">効能</h4>
          <ul class="slider_right_ul">
          <li class="slider_right_text">豊富なビタミンCには美容効果がある</li>
          <li class="slider_right_text">貧血予防になる葉酸を含む</li>
          <li class="slider_right_text">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
          </ul>
          <h4 class="slider_right_sub_title">良いイチゴの選び方</h4>
          <ul class="slider_right_ul">
          <li class="slider_right_text">ヘタがピンとしている</li>
          <li class="slider_right_text">果実の先端まで赤い</li>
          <li class="slider_right_text">甘い香りがする</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="select_area">
      <div class="button_cover">
        <div class="select_button select_1" ></div>
      </div>
      <div class="button_cover">
        <div class="select_button select_2" ></div>
      </div>
      <div class="button_cover">
        <div class="select_button select_3" ></div>
      </div>
    </div>

    <h2 id="inquiry_link" class="lwf_link_h2">お問い合わせ</h2>
    <div class="inquiry">
      <form class="main_form" action="work.php" method="post">
        <div class="form_content">
          <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">お名前</strong>
            </div>
            <div class="form_content_right">
              <input class="form_input" type="text" name="name" maxlength="30" value="<?= escapeHtml($old['name'] ?? '') ?>" required>
              <?php if (!empty($errors['name'])): ?>
              <p class="error-message"><?= escapeHtml($errors['name']) ?></p>
              <?php endif; ?>
            </div>
          </div>
          <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">ご年齢</strong>
            </div>
            <div class="form_content_right">
              <select class="form_select" name="age" required>
                <?php foreach ($age_number as $key => $label): ?>
                  <option value="<?= $key ?>" <?= (isset($old['age']) && $old['age'] == $key) ? 'selected' : '' ?>>
                  <?= $label ?>
                </option>
                <?php endforeach; ?>
              </select>
              <?php if (!empty($errors['age'])): ?>
              <p class="error-message"><?= escapeHtml($errors['age']) ?></p>
              <?php endif; ?>
            </div>
          </div>
          <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">性別</strong>
            </div>
            <div class="form_content_right">
              <div>
                <label for="radio1">
                  <input class="form_radio" id="radio1" type="radio" name="gender" value="1" <?= (isset($old['gender']) && $old['gender'] === "1") ? 'checked' : '' ?> required>男性</label>
              </div>
              <div>
                <label for="radio2">
                  <input class="form_radio" id="radio2" type="radio" name="gender" value="2" <?= (isset($old['gender']) && $old['gender'] === "2") ? 'checked' : '' ?> required>女性</label>
              </div>
              <?php if (!empty($errors['gender'])): ?>
              <p class="error-message"><?= escapeHtml($errors['gender']) ?></p>
              <?php endif; ?>
            </div>
          </div>
          <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">お問い合わせ内容</strong>
            </div>
            <div class="form_content_right">
              <textarea class="form_text_area" name="content" maxlength="1000" required><?= escapeHtml($old['content'] ?? '') ?></textarea>
              <?php if (!empty($errors['content'])): ?>
              <p class="error-message_last"><?= escapeHtml($errors['content']) ?></p>
              <?php endif; ?>
            </div>
          </div>
          <div class="form_row form_bottom">
            <div class="form_item">
              <strong class="form_item_text">ご要望</strong>
            </div>
            <div class="form_content_right">
              <textarea class="form_text_area" name="request" maxlength="1000"><?= escapeHtml($old['request'] ?? '') ?></textarea>
              <?php if (!empty($errors['request'])): ?>
              <p class="error-message"><?= escapeHtml($errors['request']) ?></p>
              <?php endif; ?>
            </div>
          </div>
          <div class="content_check">
            <input type="hidden" name="display_flg" value="0">
            <div class="content_check_style">
              <input class="check_box" type="checkbox" name="display_flg" value="1">
              <p class="check_text">問い合わせ内容を公開する</p>
            </div>
          </div>
        </div>
        <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="button_div">
          <input class="form_button" type="submit" value="送信">
        </div>
      </form>
    </div>
    <footer>
      <p class="footer_text">2022 ©Carecon</p>
    </footer>
    </div>
    <script src="work.js"></script>
  </body>
</html>