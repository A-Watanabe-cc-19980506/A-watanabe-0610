<?php
session_start();

// 入力値・エラーの復元
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

$name = $old['name'] ?? '';
$age = $old['age'] ?? '';
$gender = $old['gender'] ?? '';
$content = $old['content'] ?? '';

// セッションのクリア
unset($_SESSION['errors'], $_SESSION['old']);
?>
<html>


<head>
  <title>株式会社LWF</title>
  <meta charset="utf-8">
  <meta name="description" content="野菜のある生活">
  <link rel="stylesheet" href="work.css" type="text/css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
  <nav id="nav1">
    <div class="div1">
      <p class="company">株式会社LWF</p>
    </div>
    <div class="div2">
      <ul class="link1">
        <li class="link2">
          <a href="#fruit_link" class="fruit">果物のある生活</a>
        </li>
        <li class="link2">
          <a href="#syoukai_link" class="fruit">果物紹介</a>
        </li>
        <li class="link2">
          <a href="#toiawase_link" class="fruit">お問い合わせ</a>
        </li>
      </ul>
    </div>
  </nav>
  <!-- ハンバーガー -->
  <div id="nav_burger">
    <button id="nav_open">
      <span></span>
      <span></span>
      <span></span>
    </button>
    <div class="nav_close"></div>
    <div class="nav_content nav_slide">
      <ul class="link_collection">
        <li class="link2"><a href="#fruit_link" class="fruit">果物のある生活</a></li>
        <li class="link2"><a href="#syoukai_link" class="fruit">果物紹介</a></li>
        <li class="link2"><a href="#toiawase_link" class="fruit">お問い合わせ</a></li>
      </ul>
    </div>
  </div>



  <!-- コンテンツ -->
  <div class="main">
    <div class="top">
      <div class="text">
        <p class="top_text">果物のある生活を</p>
      </div>
    </div>

    <h2 id="fruit_link" class="sub_title">果物のある生活</h2>

    <div class="content_1">
      <div class="content">
        <div class="color_orange">
          <h2 class="maru_moji">健康</h2>
        </div>

        <div class="sab_area">
          <h3 class="sab_h3">健康的な生活の助けに</h3>
          <p class="content_text">いつの時代も、健康の悩みは尽きないものです。</p>
          <p class="content_text">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
          <p class="content_text">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
          <p class="content_text">
            認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
          </p>
        </div>
      </div>

      <div class="content">
        <div class="color_pink">
          <h2 class="maru_moji">美容</h2>
        </div>

        <div class="sab_area">
          <h3 class="sab_h3">内側からキレイに</h3>
          <p class="content_text">果物には美容効果もあります。</p>
          <p class="content_text">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。
          </p>
          <p class="content_text">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
          <p class="content_text">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
          <p class="content_text">色々な果物を調べてみるのも楽しめるかもしれません。</p>
        </div>
      </div>

      <div class="content">
        <div class="color_green">
          <h2 class="maru_moji">贈品</h2>
        </div>

        <div class="sab_area">
          <h3 class="sab_h3">友達から大切な人まで</h3>
          <p class="content_text">最近果物を食べましたか？</p>
          <p class="content_text">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
          <p class="content_text">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
          <p class="content_text">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
          <p class="content_text">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
        </div>
      </div>


    </div>

    <h2 id="syoukai_link" class="sub_title">果物紹介</h2>

    <!-- スライド -->
    <div class="gallery">
      <div id="explanation_o" class="explanation">
        <div class="photo_div">
          <img class="photo" src="img/orange.jpg">
        </div>

        <div class="explanation_1 explanation_2">
          <h3 class="explanation_title">オレンジ</h3>
          <h4 class="explanation_subtitle">効能</h4>
          <ul class="content_ul">
            <li class="text_li">豊富なビタミンCには美容効果のある</li>
            <li class="text_li">ビタミンの1種であるヘリスピジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
            <li class="text_li">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
          </ul>
          <h4 class="explanation_subtitle">良いオレンジの選び方</h4>
          <ul class="content_ul">
            <li class="text_li">濃いオレンジ色でツヤがある</li>
            <li class="text_li">持つと重量感がある</li>
            <li class="text_li">皮が薄めでなめらか</li>
          </ul>
        </div>
      </div>

      <div id="explanation_b" class="explanation slider_div">
        <div class="photo_div">
          <img class="photo" src="img/grape.jpg">
        </div>

        <div class="explanation_1 explanation_3">
          <h3 class="explanation_title">ブドウ</h3>
          <h4 class="explanation_subtitle">効能</h4>
          <ul class="content_ul">
            <li class="text_li">眼精疲労に効果があるアントシアンを多く含む</li>
            <li class="text_li">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
            <li class="text_li">果物に多く含まれるブドウ糖には疲労回復効果がある</li>
          </ul>
          <h4 class="explanation_subtitle">良いブドウの選び方</h4>
          <ul class="content_ul">
            <li class="text_li">軸がきれいな緑色をしている</li>
            <li class="text_li">皮にブルーム(白い粉)がついてる</li>
            <li class="text_li">ハリがある</li>
          </ul>
        </div>
      </div>


      <div id="explanation_s" class="explanation slider_div">
        <div class="photo_div">
          <img class="photo" src="img/strawberry.jpg">
        </div>

        <div class="explanation_1 explanation_4">
          <h3 class="explanation_title">イチゴ</h3>
          <h4 class="explanation_subtitle">効能</h4>
          <ul class="content_ul">
            <li class="text_li">豊富なビタミンCには美容効果のある</li>
            <li class="text_li">貧血予防になる葉酸を含む</li>
            <li class="text_li">血糖値の上昇やコレストロールの吸収を抑えるペクチンを含む</li>
          </ul>
          <h4 class="explanation_subtitle">良いイチゴの選び方</h4>
          <ul class="content_ul">
            <li class="text_li">ヘタがピンとしている</li>
            <li class="text_li">果実の先端まで赤い</li>
            <li class="text_li">甘い香りがする</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- ボタン -->
    <div class="select_area">
      <div class="button_area">
        <div id="btn1">
          <div id="toggleElement" style="display: none;"></div>
        </div>
      </div>
      <div class="button_area">
        <div id="btn2">
          <div id="toggleElement" style="display: none;"></div>
        </div>
      </div>
      <div class="button_area">
        <button id="btn3">
          <div id="toggleElement" style="display: none;"></div>
        </button>
      </div>
    </div>

    <!-- 問い合わせ -->


    <h2 id="toiawase_link" class="sub_title">お問い合わせ</h2>
    <div class="inquiry">
      <form id="main_form" method="post" action="confirm.php">
        <div class="form_content">

          <!-- 名前 -->
          <div class="frame_div">
            <div class="frame_1">
              <strong class="frame_1_text">お名前</strong>
            </div>
            <div class="frame_2 input_wrapper">
              <input class="form_input" type="text" name="name" required maxlength="30"
                value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES) ?>">

              <?php if (isset($errors['name'])): ?>
                <p class="error_inside"><?= htmlspecialchars($errors['name'], ENT_QUOTES) ?></p>
              <?php else: ?>
                <p class="form_text">例)山田 太郎</p>
              <?php endif; ?>
            </div>
          </div>


          <!-- ご年齢 -->
          <div class="frame_div">
            <div class="frame_1">
              <strong class="frame_1_text">ご年齢</strong>
            </div>
            <div class="frame_2 input_wrapper">
              <select class="form_select" name="age" required>
                <?php
                $age_options = [
                  '1' => '20歳未満',
                  '2' => '20~29歳',
                  '3' => '30~39歳',
                  '4' => '40~49歳',
                  '5' => '50~59歳',
                  '6' => '60~69歳',
                  '7' => '70~79歳'
                ];
                foreach ($age_options as $value => $label):
                  ?>
                  <option value="<?= $value ?>" <?= ($old['age'] ?? '') === $value ? 'selected' : '' ?>>
                    <?= $label ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <?php if (isset($errors['age'])): ?>
                <p class="error_inside"><?= htmlspecialchars($errors['age'], ENT_QUOTES) ?></p>
              <?php endif; ?>
            </div>
          </div>

          <!-- 性別 -->
          <div class="frame_div">
            <div class="frame_1">
              <strong class="frame_1_text">性別</strong>
            </div>
            <div class="frame_2 input_wrapper">
              <div>
                <input class="form_radio" id="radio1" type="radio" name="gender" value="1" <?= ($old['gender'] ?? '') === '1' ? 'checked' : '' ?>>
                <label for="radio1" name="gender" value="1" required>男性</label>
              </div>
              <div>
                <input class="form_radio" id="radio2" type="radio" name="gender" value="2" <?= ($old['gender'] ?? '') === '2' ? 'checked' : '' ?>>
                <label for="radio2" name="gender" value="2">女性</label>
              </div>
              <?php if (isset($errors['gender'])): ?>
                <p class="error_inside"><?= htmlspecialchars($errors['gender'], ENT_QUOTES) ?></p>
              <?php endif; ?>
            </div>
          </div>

          <!-- お問い合わせ -->
          <div class="frame_div frame_div1">
            <div class="frame_1">
              <strong class="frame_1_text">お問い合わせ内容</strong>
            </div>
            <div class="frame_2 input_wrapper">
              <textarea class="form_textarea" name="content" required
                maxlength="1000"><?= htmlspecialchars($old['content'] ?? '', ENT_QUOTES) ?></textarea>
              <?php if (isset($errors['content'])): ?>
                <p class="error_inside"><?= htmlspecialchars($errors['content'], ENT_QUOTES) ?></p>
              <?php endif; ?>
            </div>
          </div>

        </div>
        <p class="send_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="button_div">
          <input class="form_button" type="submit" value="送信">
        </div>
      </form>
    </div>
  </div>

  <script src="work.js"></script>
</body>
<footer>
  <P class="footer_text">2022 ©Carecon</P>
</footer>

</html>