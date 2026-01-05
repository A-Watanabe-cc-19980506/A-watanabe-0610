<?php
session_start();

$ages = [
  1 => "20歳未満",
  2 => "20~29歳",
  3 => "30~39歳",
  4 => "40~49歳",
  5 => "50~59歳",
  6 => "60~69歳",
  7 => "70歳以上"
];

$old = $_SESSION['old'] ?? [];
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['old'], $_SESSION['errors']);

function old($key)
{
  global $old;
  return htmlspecialchars($old[$key] ?? '', ENT_QUOTES);
}
?>

<html>

<head>
  <title>株式会社LWF</title>
  <link rel="stylesheet" href="work.css">

  <meta name="viewport" content="width=device-width, initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <!--PC-->
  <nav id="global_nav">
    <div class="logo_div">
      <p class="company_name">株式会社LWF</p>
    </div>
    <div class="inner_grobal_nav">
      <ul class="link_collection">
        <li class="grobal_link"><a href="#lwf_link" class="grobal_anchor">果物のある生活</a></li>
        <li class="grobal_link"><a href="#introduction_link" class="grobal_anchor">果物紹介</a></li>
        <li class="grobal_link"><a href="#inquiry_link" class="grobal_anchor">お問い合わせ</a></li>
        <li class="grobal_link"><a href="question_list.php" class="grobal_anchor">お問い合わせ一覧</a></li>
      </ul>
    </div>
  </nav>
  <!--モバイル-->
  <div id="nav-drawer">
    <input id="nav-input" type="checkbox" class="nav-unshown">
    <label id="nav-open" for="nav-input">
      <span></span>
    </label>
    <label class="nav-unshown" id="nav-close" for="nav-input"></label>
    <div id="nav-content">
      <ul class="link_collection">
        <li class="grobal_link">
          <a href="#lwf_link" class="grobal_anchor">果物のある生活</a>
        </li>
        <li class="grobal_link">
          <a href="#introduction_link" class="grobal_anchor">果物紹介</a>
        </li>
        <li class="grobal_link">
          <a href="#inquiry_link" class="grobal_anchor">お問い合わせ</a>
        </li>
        <li class="grobal_link">
          <a href="question_list.php" class="grobal_anchor">お問い合わせ一覧</a>
        </li>
      </ul>
    </div>
  </div>

  <!--メイン-->
  <div id="main">
    <div class="top_area">
      <div class="text_box">
        <p class="top_text top_text_after">果物のある生活を</p>
      </div>
    </div>

    <!--健康・美容・贈品-->
    <h2 id="lwf_link" class="sub_title">果物のある生活</h2>

    <div class="content_1">

      <!--健康-->
      <div class="content_child">
        <div class="title_bg bg_color_1">
          <h2 class="circle_title circle_title_after1">健康</h2>
        </div>
        <div>
          <div class="explain_area">
            <h3 class="content_h3">健康的な生活の助けに</h3>
            <p class="content_text content_text_after">いつの時代も、健康の悩みは尽きないものです。</p>
            <p class="content_text content_text_after">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
            <p class="content_text content_text_after">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
            <p class="content_text content_text_after">認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。</p>
          </div>
        </div>
      </div>
      <!--美容-->
      <div class="content_child">
        <div class="title_bg bg_color_2">
          <h2 class="circle_title circle_title_after2">美容</h2>
        </div>
        <div>
          <h3 class="content_h3">内側からキレイに</h3>
          <div class="explain_area">
            <p class="content_text content_text_after">果物には美容効果もあります。</p>
            <p class="content_text content_text_after">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
            <p class="content_text content_text_after">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
            <p class="content_text content_text_after">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
            <p class="content_text content_text_after">色々な果物を調べてみるのも楽しめるかもしれません。</p>
          </div>
        </div>
      </div>
      <!-- 贈品 -->
      <div class="content_child">
        <div class="title_bg bg_color_3">
          <h2 class="circle_title circle_title_after3">贈品</h2>
        </div>
        <div>
          <div class="explain_area">
            <h3 class="content_h3">友達から大切な人まで</h3>
            <p class="content_text content_text_after">最近果物を食べましたか？</p>
            <p class="content_text content_text_after">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
            <p class="content_text content_text_after">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
            <p class="content_text content_text_after">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
            <p class="content_text content_text_after">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
          </div>
        </div>
      </div>
    </div>

    <h2 id="introduction_link" class="sub_title">果物紹介</h2>

    <div class="gallery">

      <!--オレンジ-->
      <div class="slider_div">
        <div class="photo_div">
          <img class="photo" src="img/orange.jpg">
        </div>
        <div class="slider_content slider_content_1">
          <h3 class="content_title">オレンジ</h3>
          <h4 class="content_subtitle">効能</h4>
          <ul class="content_ul">
            <li class="slider_text">豊富なビタミンCには美容効果がある</li>
            <li class="slider_text">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
            <li class="slider_text">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
          </ul>
          <h4 class="content_subtitle">良いオレンジの選び方</h4>
          <ul class="content_ul">
            <li class="slider_text">濃いオレンジ色でツヤがある</li>
            <li class="slider_text">持つと重量感がある</li>
            <li class="slider_text">皮が薄めでなめらか</li>
          </ul>
        </div>
      </div>

      <!--ブドウ-->
      <div class="slider_div slider_div_hide">
        <div class="photo_div">
          <img class="photo" src="img/grape.jpg">
        </div>
        <div class="slider_content slider_content_2">
          <h3 class="content_title">ブドウ</h3>
          <h4 class="content_subtitle">効能</h4>
          <ul class="content_ul">
            <li class="slider_text">眼精疲労に効果があるアントシアンを多く含む</li>
            <li class="slider_text">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
            <li class="slider_text">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
          </ul>
          <h4 class="content_subtitle">良いブドウの選び方</h4>
          <ul class="content_ul">
            <li class="slider_text">軸がきれいな緑色をしている</li>
            <li class="slider_text">皮にブルーム(白い粉)がついている</li>
            <li class="slider_text">ハリがある</li>
          </ul>
        </div>
      </div>

      <!--いちご-->
      <div class="slider_div slider_div_hide">
        <div class="photo_div">
          <img class="photo" src="img/strawberry.jpg">
        </div>
        <div class="slider_content slider_content_3">
          <h3 class="content_title">イチゴ</h3>
          <h4 class="content_subtitle">効能</h4>
          <ul class="content_ul">
            <li class="slider_text">豊富なビタミンCには美容効果がある</li>
            <li class="slider_text">貧血予防になる葉酸を含む</li>
            <li class="slider_text">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
          </ul>
          <h4 class="content_subtitle">良いイチゴの選び方</h4>
          <ul class="content_ul">
            <li class="slider_text">ヘタがピンとしている</li>
            <li class="slider_text">果実の先端まで赤い</li>
            <li class="slider_text">甘い香りがする</li>
          </ul>
        </div>
      </div>
    </div>

    <!--ボタン-->
    <div class="select_area">
      <div class="button_cover">
        <div class="select_button select_1"></div>
      </div>
      <div class="button_cover">
        <div class="select_button select_2"></div>
      </div>
      <div class="button_cover">
        <div class="select_button select_3"></div>
      </div>
    </div>

    <!--お問い合わせ-->
    <h2 id="inquiry_link" class="sub_title">お問い合わせ</h2>
    <div class="inquiry">
      <form id="main_form" action="confirm.php" method="post">
        <div class="form_contents">

          <!--お名前-->
          <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">お名前</strong>
            </div>
            <div class="form_content">
              <input class="form_input" type="text" name="name" value="<?= old('name') ?>" maxlength="30" required>
              <?php if (!empty($errors['name'])): ?>
                <p class="error"><?= htmlspecialchars($errors['name'], ENT_QUOTES) ?></p>
              <?php endif; ?>
            </div>
          </div>

          <!--年齢-->
          <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">ご年齢</strong>
            </div>
            <div class="form_content">
              <select class="form_select" name="age" required>
                <?php foreach ($ages as $key => $label): ?>
                  <option value="<?= $key ?>" <?= (!empty($old['age']) && $old['age'] == $key) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($label, ENT_QUOTES) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <?php if (!empty($errors['age'])): ?>
                <p class="error"><?= htmlspecialchars($errors['age'], ENT_QUOTES) ?></p>
              <?php endif; ?>
            </div>
          </div>

          <!--性別-->
          <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">性別</strong>
            </div>
            <div class="form_content">
              <div>
                <input class="form_radio" id="radio1" type="radio" name="gender" value="1"
                  <?= (!empty($old['gender']) && $old['gender'] == '1') ? 'checked' : '' ?> required>
                <label for="radio1">男性</label>
              </div>
              <div>
                <input class="form_radio" id="radio2" type="radio" name="gender" value="2"
                  <?= (!empty($old['gender']) && $old['gender'] == '2') ? 'checked' : '' ?>>
                <label for="radio2">女性</label>
                <?php if (!empty($errors['gender'])): ?>
                  <p class="error"><?= htmlspecialchars($errors['gender'], ENT_QUOTES) ?></p>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!--お問い合わせ内容-->
          <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">お問い合わせ内容</strong>
            </div>
            <div class="form_content">
              <textarea class="form_textarea" name="message" maxlength="1000" required><?= htmlspecialchars($old['message'] ?? '', ENT_QUOTES) ?></textarea>
              <?php if (!empty($errors['message'])): ?>
                <p class="error"><?= htmlspecialchars($errors['message'], ENT_QUOTES) ?></p>
              <?php endif; ?>
            </div>
          </div>
          <!--ご要望-->
          <div class="form_row last_row">
            <div class="form_item">
              <strong class="form_item_text">ご要望</strong>
            </div>
            <div class="form_content">
              <textarea class="form_textarea" name="request" maxlength="1000"><?= htmlspecialchars($old['requests'] ?? '', ENT_QUOTES) ?></textarea>
              <?php if (!empty($errors['request'])): ?>
                <p class="error"><?= htmlspecialchars($errors['request'], ENT_QUOTES) ?></p>
              <?php endif; ?>
            </div>
          </div>

          <div>
            <input type="hidden" name="display_flg" value="0">
            <div class="display">
              <input style="transform:scale(1);" type="checkbox" name="display_flg" value="1">
              <p>問い合わせ内容を公開する</p>
            </div>
          </div>

          <p class="confirm_text">
            上記の内容でお間違いなければ、送信ボタンを押してください。
          </p>

          <div class="button_div">
            <input class="form_button" type="submit" value="送信">
          </div>

        </div>
      </form>
    </div>

    <footer>
      <p class="footer_text">2025 ©Carecon</p>
    </footer>

    <script src="work.js"></script>
</body>

</html>