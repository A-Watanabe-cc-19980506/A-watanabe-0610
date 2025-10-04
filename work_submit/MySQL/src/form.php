<?php
//セッションを開始
session_start();

//ワンタイムトークンの生成
$toke_byte = openssl_random_pseudo_bytes(16);
$csrf_token = bin2hex($toke_byte);

//トークンをセッションに保存
$_SESSION['csrf_token'] = $csrf_token;

// flash
$flash = $_SESSION['flash'] ?? [];
unset($_SESSION['flash']);

// original
$original = $_SESSION['original'] ?? [];
unset($_SESSION['original']);
?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="utf-8">
  <title>株式会社LWF</title>
  <link href="work.css" rel="stylesheet">
  <meta content="width=device-width,initial-scale=1.0,minimum-scale=1.0" name="viewport">
</head>

<body>
  <!-- ナビゲーション -->
  <nav id="global_nav">
    <!-- 会社名 -->
    <div class="site_logo">
      <p class="site_name">株式会社LWF</p>
    </div>
    <!-- メニューリスト -->
    <div class="nav_inner">
      <ul class="nav_list">
        <li class="nav_item"><a class="nav_link" href="#lwf_link">果物のある生活</a></li>
        <li class="nav_item"><a class="nav_link" href="#introduction_link">果物紹介</a></li>
        <li class="nav_item"><a class="nav_link" href="#inquiry_link">お問い合わせ</a></li>
        <li class="nav_item"><a class="nav_link" href="list.php">お問い合わせ一覧</a></li>
      </ul>
    </div>
  </nav>
  <!-- ハンバーガーメニュー -->
  <div id="nav-drawer">
    <input class="hamburger_hidden" id="nav-input" type="checkbox" />
    <label for="nav-input" id="nav-open"><span></span></label>
    <label class="hamburger_hidden" for="nav-input" id="nav-close"></label>
    <div id="nav-content">
      <ul class="nav_list">
        <li class="nav_item"><a class="nav_link" href="#lwf_link">果物のある生活</a></li>
        <li class="nav_item"><a class="nav_link" href="#introduction_link">果物紹介</a></li>
        <li class="nav_item"><a class="nav_link" href="#inquiry_link">お問い合わせ</a></li>
      </ul>
    </div>
  </div>

  <!-- メインコンテンツ -->
  <div id="main">
    <div class="main_visual">
      <div class="main_headline_wrapper">
        <p class="main_headline_text main_headline_hidden">果物のある生活を</p>
      </div>
    </div>
  </div>

  <!--果物のある生活-->
  <h2 class="sub_title" id="lwf_link">果物のある生活</h2>
  <div class="section">
    <!--健康-->
    <div class="child">
      <div class="circle helth_circle opacity_before">
        <h2 class="helth_name">健康</h2>
      </div>
      <div class="content helth_content">
        <h3 class="in_title helth_title">健康的な生活の助けに</h3>
        <p class="contents ">いつの時代も、健康の悩みは尽きないものです。</p>
        <p class="contents ">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
        <p class="contents ">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
        <p class="contents ">認知機能を向上させる
          <strong>プラム</strong>
          、がんを抑える
          <strong>柑橘類</strong>
          、イチョウの不快感を和らげる
          <strong>キウイ</strong>
          など挙げればきりがないほどです。
        </p>
      </div>
    </div>

    <!--美容-->
    <div class="child center-child">
      <div class="circle beauty_circre opacity_before">
        <h2 class="beauty_name">美容</h2>
      </div>
      <div class="content beauty_content">
        <h3 class="in_title beauty_title">内側からキレイに</h3>
        <p class="contents">果物には美容効果もあります。</p>
        <p class="contents">酸化はシミ・シワ・たるみの原因にもなりますが、
          <strong>ぶどう</strong>
          に含まれるアントシアニンは体の酸化を防ぎます。
        </p>
        <p class="contents">ビタミンCたっぷりの
          <strong>柿</strong>
          は、肌ツヤをよくするコラーゲンを作りやすくします。
        </p>
        <p class="contents">知る人ぞ知る
          <strong>カムカム</strong>
          には、美白効果があるエラグ酸が含まれています。
        </p>
        <p class="contents">色々な果物を調べてみるのも楽しめるかもしれません。</p>
      </div>
    </div>

    <!--贈品-->
    <div class="child">
      <div class="circle present_circle opacity_before">
        <h2 class="present_name">贈品</h2>
      </div>
      <div class="content present_content">
        <h3 class="in_title present_title">友達から大切な人まで</h3>
        <p class="contents ">最近果物を食べましたか？</p>
        <p class="contents">お祝い事や自分へのご褒美に、果物を食べる機会はあまりないと思います。</p>
        <p class="contents">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
        <p class="contents">そんな果物を、あなたの友人や大切な人に送ってみてはいかがですか。</p>
        <p class="contents">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
      </div>
    </div>
  </div>

  <!-- 果物紹介 -->
  <h2 class="sub_title" id="introduction_link">果物紹介</h2>
  <div class="fruit_gallery">
    <!-- オレンジ -->
    <div class="fruit_slide">
      <div class="fruit_image_wrapper">
        <img class="fruit_image" src="img/orange.jpg" alt="オレンジの画像" />
      </div>
      <div class="fruit_slide_content fruit_slide_orange">
        <h3 class="fruit_name">オレンジ</h3>
        <h4 class="fruit_section_title">効能</h4>
        <ul class="fruit_point_list">
          <li class="fruit_point">豊富なビタミンCには美容効果がある</li>
          <li class="fruit_point">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
          <li class="fruit_point">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
        </ul>
        <h4 class="fruit_section_title">良いオレンジの選び方</h4>
        <ul class="fruit_point_list">
          <li class="fruit_point">濃いオレンジ色でツヤがある</li>
          <li class="fruit_point">持つと重量感がある</li>
          <li class="fruit_point">皮が薄めでなめらか</li>
        </ul>
      </div>
    </div>
    <!-- ブドウ -->
    <div class="fruit_slide fruit_slide_hidden">
      <div class="fruit_image_wrapper">
        <img class="fruit_image" src="img/grape.jpg" alt="ブドウの画像" />
      </div>
      <div class="fruit_slide_content fruit_slide_grape">
        <h3 class="fruit_name">ブドウ</h3>
        <h4 class="fruit_section_title">効能</h4>
        <ul class="fruit_point_list">
          <li class="fruit_point">眼精疲労に効果があるアントシアンを多く含む</li>
          <li class="fruit_point">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
          <li class="fruit_point">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
        </ul>
        <h4 class="fruit_section_title">良いブドウの選び方</h4>
        <ul class="fruit_point_list">
          <li class="fruit_point">軸がきれいな緑色をしている</li>
          <li class="fruit_point">皮にブルーム(白い粉)がついている</li>
          <li class="fruit_point">ハリがある</li>
        </ul>
      </div>
    </div>
    <!-- いちご -->
    <div class="fruit_slide fruit_slide_hidden">
      <div class="fruit_image_wrapper">
        <img class="fruit_image" src="img/strawberry.jpg" alt="イチゴの画像" />
      </div>
      <div class="fruit_slide_content fruit_slide_strawberry">
        <h3 class="fruit_name">イチゴ</h3>
        <h4 class="fruit_section_title">効能</h4>
        <ul class="fruit_point_list">
          <li class="fruit_point">豊富なビタミンCには美容効果がある</li>
          <li class="fruit_point">貧血予防になる葉酸を含む</li>
          <li class="fruit_point">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
        </ul>
        <h4 class="fruit_section_title">良いイチゴの選び方</h4>
        <ul class="fruit_point_list">
          <li class="fruit_point">ヘタがピンとしている</li>
          <li class="fruit_point">果実の先端まで赤い</li>
          <li class="fruit_point">甘い香りがする</li>
        </ul>
      </div>
    </div>
  </div>
  <!-- ギャラリー選択エリア -->
  <div class="slide_control_area">
    <div class="slide_button_wrapper">
      <div class="slide_button slide_button_1"></div>
    </div>
    <div class="slide_button_wrapper">
      <div class="slide_button slide_button_2"></div>
    </div>
    <div class="slide_button_wrapper">
      <div class="slide_button slide_button_3"></div>
    </div>
  </div>

  <!-- お問い合わせ -->
  <h2 class="sub_title" id="inquiry_link">お問い合わせ</h2>
  <div class="inquiry_section">
    <form id="main_form" action="confirm.php" method="POST">
      <div class="form_body">

        <!-- 名前 -->
        <div class="form_row_block">
          <div class="form_label_area">
            <strong class="sub_title">お名前</strong>
          </div>

          <div class="form_input_area">
            <input class="form_text_input" name="name" type="text" value="<?php echo isset($original['name']) ? $original['name'] : null; ?>" maxlength="30" required>
            <?php
            if (isset($flash['name'])) {
              echo '<p class="error_name">';
              echo $flash['name'];
              echo '</p>';
            }
            ?>
          </div>
        </div>

        <!-- 年齢 -->
        <div class="form_row_block">
          <div class="form_label_area">
            <strong>ご年齢</strong>
          </div>
          <div class="form_input_area">
            <select class="form_dropdown" name="age" value="<?php echo isset($original['age']) ? $original['age'] : null; ?>" required>
              <?php
              $age_data = [
                '1' => '20歳未満',
                '2' => '20~29歳',
                '3' => '30~39歳',
                '4' => '40~49歳',
                '5' => '50~59歳',
                '6' => '60~69歳',
                '7' => '70歳以上'
              ];
              ?>

              <?php
              foreach ($age_data as $age_data_key => $age_data_val) {
                if ($original['age'] == $age_data_key) {
                  echo "<option value='{$age_data_key}' selected>" . $age_data_val . "</option>";
                } else {
                  echo "<option value='{$age_data_key}'>" . $age_data_val . "</option>";
                }
              }
              ?>
            </select>
            <?php
            if (isset($flash['age'])) {
              echo '<p class="error_age">';
              echo $flash['age'];
              echo '</p>';
            }
            ?>
          </div>
        </div>

        <!-- 性別 -->
        <div class="form_row_block">
          <div class="form_label_area">
            <strong>性別</strong>
          </div>
          <div class="form_input_area">
            <div class=gender_radio>
              <input id="man" type="radio" value="1" name="gender" value="<?php echo isset($original['gender']) ? $original['gender'] : null; ?>" <?php if (isset($original['gender']) && $original['gender'] == "1") echo 'checked'; ?> required>
              <label for="man">男性</label>
            </div>
            <div class=gender_radio>
              <input id="woman" type="radio" value="2" name="gender" value="<?php echo isset($original['gender']) ? $original['gender'] : null; ?>" <?php if (isset($original['gender']) && $original['gender'] == "2") echo 'checked'; ?> required>
              <label for="woman">女性</label>
            </div>
            <?php
            if (isset($flash['gender'])) {
              echo '<p class="error_gender">';
              echo $flash['gender'];
              echo '</p>';
            }
            ?>
          </div>
        </div>

        <!-- お問い合わせ内容 -->
        <div class="form_row_block">
          <div class="form_label_area">
            <strong>お問い合わせ内容</strong>
          </div>
          <div class="form_input_area">
            <textarea id="contact" name="question" maxlength="1000" required><?php  echo isset($original['question']) ? htmlspecialchars($original['question'], ENT_QUOTES, 'UTF-8') : '';  ?></textarea>
          </div>

          <?php if (isset($flash['question'])): ?>
            <p class="error_question"><?php echo htmlspecialchars($flash['question'], ENT_QUOTES, 'UTF-8'); ?></p>
          <?php endif; ?>
        </div>


        <!-- ご要望 -->
        <div class="form_row_block">
          <div class="form_label_area">
            <strong>ご要望</strong>
          </div>
          <div class="form_input_area">
            <textarea id="summary" name="request" maxlength="1000"><?php echo isset($original['request']) ? $original['request'] : null; ?></textarea>
          </div>
        </div>

        <!-- 公開/非公開 -->
        <div style="width: 100%; height: 50px; text-align: center;">
          <input type="hidden" name="display_flg" value="0">
          <div style="width: 500px; margin: 20px auto;">
            <input type="checkbox" name="display_flg" value="1" <?php if (!empty($original['display_flg'])) echo 'checked'; ?>>
            <p style="font-family: serif; display:inline;">問い合わせ内容を公開する</p>
          </div>
        </div>

        <!--送信ボタン-->
        <p class="form_confirmation">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="form_submit_area">
          <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
          <input class="form_submit_button" type="submit" value="送信">
        </div>
    </form>
  </div>

  <!-- フッター -->
  <footer>
    <p class="footer_copy">2022 ©Carecon</p>
  </footer>
  <script src="work.js"></script>
</body>

</html>