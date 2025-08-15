<?php
//外部ファイルの読み込み
require_once "age.php";
require_once "functions.php";

//セッションの開始
session_start();

//前回の成功ステータスが残っていれば削除する
unset($_SESSION["status"]);

//ワンタイムトークンを生成
$_SESSION["csrftoken"] = bin2hex(random_bytes(32));

//エラーメッセージ表示用
$errMsgLabel = $_SESSION["errors"];

//セッションから破棄
unset($_SESSION["errors"]);

?>

<html lang="ja">

<head>
  <meta charset="UTF-8">
  <title>株式会社LWF</title>
  <link rel="stylesheet" href="../CSS/work_php.css">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <!-- ナビゲーションバー -->
  <nav id="global_nav">
    <!-- 会社名 -->
    <div class="nav_logo">
      <p class="company_name">株式会社LWF</p>
    </div>
    <!-- メニューリンク -->
    <div class="nav_menu">
      <ul class="nav_list">
        <li class="nav_item">
          <a href="#life_with_fruit_link" class="nav_link">果物のある生活</a>
        </li>
        <li class="nav_item">
          <a href="#fruit_intro_link" class="nav_link">果物紹介</a>
        </li>
        <li class="nav_item">
          <a href="#inquiry_form_link" class="nav_link">お問い合わせ</a>
        </li>
        <li class="nav_item">
          <a href="question_list.php" class="nav_link">お問い合わせ一覧</a>
        </li>
      </ul>
    </div>
  </nav>
  <!-- ハンバーガーメニュー -->
  <div id="nav_hamburger_menu">
    <input id="nav_hamburger_input" type="checkbox" class="nav_unshown">
    <label id="nav_open" for="nav_hamburger_input">
      <span></span>
    </label>
    <label id="nav_close" for="nav_hamburger_input"></label>
    <!-- 表示時のメニューコンテンツ -->
    <div id="nav_hamburger_contents">
      <ul class="nav_list">
        <li class="nav_item">
          <a href="#life_with_fruit_link" class="nav_link">果物のある生活</a>
        </li>
        <li class="nav_item">
          <a href="#fruit_intro_link" class="nav_link">果物紹介</a>
        </li>
        <li class="nav_item">
          <a href="#inquiry_form_link" class="nav_link">お問い合わせ</a>
        </li>
        <li class="nav_item">
          <a href="question_list.php" class="nav_link">お問い合わせ一覧</a>
        </li>
      </ul>
    </div>
  </div>
  <!-- メインコンテンツ -->
  <div class="maincontents">
    <!-- トップ画像 -->
    <div class="top_area">
      <div class="top_area_textbox">
        <p class="fadein_text fadein_text_before">果物のある生活を</p>
      </div>
    </div>
    <!-- 健康・美容・贈品セクション -->
    <h2 id="life_with_fruit_link" class="content_title">果物のある生活</h2>
    <div class="benefit_cards">
      <!-- 健康 -->
      <div class="benefit_card">
        <div class="benefit_card_circle category_health">
          <h2 class="benefit_card_circle_title">健康</h2>
        </div>
        <div class="benefit_card_explain_area">
          <h3 class="benefit_card_title_sub">健康的な生活の助けに</h3>
          <p class="benefit_card_text">いつの時代も、健康の悩みは尽きないものです。</p>
          <p class="benefit_card_text">
            食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
          <p class="benefit_card_text">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
          <p class="benefit_card_text">
            認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
          </p>
        </div>
      </div>
      <!-- 美容 -->
      <div class="benefit_card">
        <div class="benefit_card_circle category_beauty">
          <h2 class="benefit_card_circle_title">美容</h2>
        </div>
        <div class="benefit_card_explain_area">
          <h3 class="benefit_card_title_sub">内側からキレイに</h3>
          <p class="benefit_card_text">果物には美容効果もあります。</p>
          <p class="benefit_card_text">
            酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
          <p class="benefit_card_text">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
          <p class="benefit_card_text">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
          <p class="benefit_card_text">色々な果物を調べてみるのも楽しめるかもしれません。</P>
        </div>
      </div>
      <!-- 贈品 -->
      <div class="benefit_card">
        <div class="benefit_card_circle category_gift">
          <h2 class="benefit_card_circle_title">贈品</h2>
        </div>
        <div class="benefit_card_explain_area">
          <h3 class="benefit_card_title_sub">友達から大切な人まで</h3>
          <p class="benefit_card_text">最近果物を食べましたか？</p>
          <p class="benefit_card_text">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
          <p class="benefit_card_text">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
          <p class="benefit_card_text">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
          <p class="benefit_card_text">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</P>
        </div>
      </div>
    </div>
    <!-- 果物紹介セクション -->
    <h2 id="fruit_intro_link" class="content_title">果物紹介</h2>
    <div class="fruit_intro_container">
      <!-- オレンジ -->
      <div class="fruit_intro_content">
        <div class="fruit_intro_photo">
          <img class="fruit_photo" src="../img/orange.jpg">
        </div>
        <div class="fruit_intro_text fruit_intro_text1">
          <h3 class="fruit_intro_title">オレンジ</h3>
          <h4 class="fruit_intro_subtitle">効能</h4>
          <ul class="fruit_intro_ul">
            <li class="fruit_intro_li_text">豊富なビタミンCには美容効果がある</li>
            <li class="fruit_intro_li_text">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
            <li class="fruit_intro_li_text">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
          </ul>
          <h4 class="fruit_intro_subtitle">良いオレンジの選び方</h4>
          <ul class="fruit_intro_ul">
            <li class="fruit_intro_li_text">濃いオレンジ色でツヤがある</li>
            <li class="fruit_intro_li_text">持つと重量感がある</li>
            <li class="fruit_intro_li_text">皮が薄めでなめらか</li>
          </ul>
        </div>
      </div>
      <!-- ブドウ -->
      <div class="fruit_intro_content">
        <div class="fruit_intro_photo">
          <img class="fruit_photo" src="../img/grape.jpg">
        </div>
        <div class="fruit_intro_text fruit_intro_text2">
          <h3 class="fruit_intro_title">ブドウ</h3>
          <h4 class="fruit_intro_subtitle">効能</h4>
          <ul class="fruit_intro_ul">
            <li class="fruit_intro_li_text">眼精疲労に効果があるアントシアンを多く含む</li>
            <li class="fruit_intro_li_text">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
            <li class="fruit_intro_li_text">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
          </ul>
          <h4 class="fruit_intro_subtitle">良いブドウの選び方</h4>
          <ul class="fruit_intro_ul">
            <li class="fruit_intro_li_text">軸がきれいな緑色をしている</li>
            <li class="fruit_intro_li_text">皮にブルーム(白い粉)がついている</li>
            <li class="fruit_intro_li_text">ハリがある</li>
          </ul>
        </div>
      </div>
      <!-- イチゴ -->
      <div class="fruit_intro_content">
        <div class="fruit_intro_photo">
          <img class="fruit_photo" src="../img/strawberry.jpg">
        </div>
        <div class="fruit_intro_text fruit_intro_text3">
          <h3 class="fruit_intro_title">イチゴ</h3>
          <h4 class="fruit_intro_subtitle">効能</h4>
          <ul class="fruit_intro_ul">
            <li class="fruit_intro_li_text">豊富なビタミンCには美容効果がある</li>
            <li class="fruit_intro_li_text">貧血予防になる葉酸を含む</li>
            <li class="fruit_intro_li_text">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
          </ul>
          <h4 class="fruit_intro_subtitle">良いイチゴの選び方</h4>
          <ul class="fruit_intro_ul">
            <li class="fruit_intro_li_text">ヘタがピンとしている</li>
            <li class="fruit_intro_li_text">果実の先端まで赤い</li>
            <li class="fruit_intro_li_text">甘い香りがする</li>
          </ul>
        </div>
      </div>
    </div>
    <!-- 切り替えボタン -->
    <div class="fruit_intro_select">
      <div class="fruit_intro_select_button_width">
        <div class="fruit_intro_select_button select_button_color1"></div>
      </div>
      <div class="fruit_intro_select_button_width">
        <div class="fruit_intro_select_button select_button_color2"></div>
      </div>
      <div class="fruit_intro_select_button_width">
        <div class="fruit_intro_select_button select_button_color3"></div>
      </div>
    </div>
    <!-- 問い合わせフォーム -->
    <h2 id="inquiry_form_link" class="content_title">お問い合わせ</h2>
    <div class="inquiry_form">
      <form id="main_form" action="confirm.php" method="POST">
        <input type="hidden" name="token" value="<?= escapeHtml($_SESSION["csrftoken"]); ?>">
        <div class="form_body">
          <!-- 名前 -->
          <div class="form_group">
            <div class="form_label_container">
              <strong class="form_label">お名前</strong>
            </div>
            <div class="form_input_container">
              <input class="input_text" type="text" name="name" required maxlength="30">
              <?php if (!empty($errMsgLabel["name"])) {
                echo '<p class="errorMsg">' . $errMsgLabel["name"] . '</p>';
              } ?>
            </div>
          </div>
          <!-- 年齢 -->
          <div class="form_group">
            <div class="form_label_container">
              <strong class="form_label">ご年齢</strong>
            </div>
            <div class="form_input_container">
              <select class="select_age" name="age" required>
                <?= createAgeList($arrayAge); ?>
              </select>
              <?php if (!empty($errMsgLabel["age"])) {
                echo '<p class="errorMsg">' . $errMsgLabel["age"] . '</p>';
              } ?>
            </div>
          </div>
          <!-- 性別 -->
          <div class="form_group">
            <div class="form_label_container">
              <strong class="form_label">性別</strong>
            </div>
            <div class="form_input_container">
              <div>
                <input class="input_radio" id="input_radio1" type="radio" name="gender" value="1" required>
                <label for="input_radio1">男性</label>
              </div>
              <div>
                <input class="input_radio" id="input_radio2" type="radio" name="gender" value="2">
                <label for="input_radio2">女性</label>
              </div>
              <?php if (!empty($errMsgLabel["gender"])) {
                echo '<p class="errorMsg">' . $errMsgLabel["gender"] . '</p>';
              } ?>
            </div>
          </div>
          <!-- お問い合わせ内容 -->
          <div class="form_group">
            <div class="form_label_container">
              <strong class="form_label">お問い合わせ内容</strong>
            </div>
            <div class="form_input_container">
              <textarea class="input_textarea" name="content" required maxlength="1000"></textarea>
              <?php if (!empty($errMsgLabel["content"])) {
                echo '<p class="errorMsg">' . $errMsgLabel["content"] . '</p>';
              } ?>
            </div>
          </div>
          <!-- ご要望 -->
          <div class="form_group last_form_group">
            <div class="form_label_container">
              <strong class="form_label">ご要望</strong>
            </div>
            <div class="form_input_container">
              <textarea class="input_textarea" name="request" maxlength="1000"></textarea>
              <?php if (!empty($errMsgLabel["request"])) {
                echo '<p class="errorMsg">' . $errMsgLabel["request"] . '</p>';
              } ?>
            </div>
          </div>
          <!-- 公開/非公開 -->
          <div class="form_visibility_setting">
            <input type="hidden" name="display_flg" value="0">
            <div class="form_display_flag">
              <input class="checkbox_public" type="checkbox" name="display_flg" value="1">
              <p class="display_confirmation_text">問い合わせ内容を公開する</p>
            </div>
          </div>
        </div>
        <p class="form_confirmation_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="form_button_container">
          <input class="form_button" type="submit" value="送信">
        </div>
      </form>
    </div>
    <footer>
      <p class="footer_text">2022 ©Carecon</p>
    </footer>
  </div>
  <script src="../JS/work_php.js"></script>
</body>

</html>