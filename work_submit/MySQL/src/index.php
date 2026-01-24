<?php
session_start();
unset($_SESSION['completed']);
unset($_SESSION['posted_data']);

// session から取得
$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

// 表示後に削除
unset($_SESSION['errors'], $_SESSION['old']);

// エラーメッセージ
$name_error = $errors['name'] ?? '';
$age_error = $errors['age'] ?? '';
$gender_error = $errors['gender'] ?? '';
$content_error = $errors['content'] ?? '';
$request_error = $errors['request'] ?? '';

?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>株式会社LWF</title>
  <link rel="stylesheet" href="index.css">
</head>

<body>
  <!-- ヘッダー -->
  <nav id="nav_close">
    <div class="nav">
      <header id="site_header">
        <div class="logo_box">
          <p class="company_logo">株式会社LWF</p>
        </div>
        <div class="nav_content">
          <ul class="nav_links">
            <li><a href="#life_section" class="globar_anchor">果物のある生活</a></li>
            <li><a href="#fruit_section" class="globar_anchor">果物紹介</a></li>
            <li><a href="#inquiry_link" class="globar_anchor">お問い合わせ</a></li>
            <li><a href="request.php" class="globar_anchor">お問い合わせ一覧</a></li>
          </ul>
        </div>
      </header>
    </div>
  </nav>
  <div class="nav_drawer" id="nav_drawer">
    <input id="drawer_input" type="checkbox" class="drawer_hidden">
    <label for="drawer_input" id="drawer_open">
      <span></span>
    </label>
    <div for="drawer_input" id="drawer_close" class="drawer_hidden"></div>
    <div id="nav_content">
      <ul class="nav_links">
        <li><a href="#life_section" class="globar_anchor globar_anchor1">果物のある生活</a></li>
        <li><a href="#fruit_section" class="globar_anchor globar_anchor2">果物紹介</a></li>
        <li><a href="#inquiry_link" class="globar_anchor globar_anchor3">お問い合わせ</a></li>
      </ul>
    </div>
  </div>

  <!-- トップ画像＋タイトル -->
  <section class="top_section">
    <div class="top_text_box">
      <h1 class="top_title top_title_before">果物のある生活を</h1>
    </div>
  </section>

  <!-- 果物のある生活 -->
  <section id="life_section">
    <h2 class="section_title">果物のある生活</h2>
    <div class="feature_cards">
      <div class="feature_card">
        <div class="circle_title bg_orange">健康</div>
        <h3 class="feature_subtitle">健康的な生活の助けに</h3>
        <p class="feature_text feature_text_before">いつの時代も、健康の悩みは尽きないものです。
        <p class="feature_text feature_text_before">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
        <p class="feature_text feature_text_before">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
        <p class="feature_text feature_text_before">
          認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。</p>
        </p>
      </div>
      <div class="feature_card">
        <div class="circle_title bg_pink">美容</div>
        <h3 class="feature_subtitle">内側からキレイに</h3>
        <p class="feature_text feature_text_before">果物には美容効果もあります。
        <p class="feature_text feature_text_before">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
        <p class="feature_text feature_text_before">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
        <p class="feature_text feature_text_before">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
        <p class="feature_text feature_text_before">色々な果物を調べてみるのも楽しめるかもしれません。</p>
        </p>
      </div>
      <div class="feature_card">
        <div class="circle_title bg_green">贈品</div>
        <h3 class="feature_subtitle">友達から大切な人まで</h3>
        <p class="feature_text feature_text_before">最近果物を食べましたか？</p>
        <p class="feature_text feature_text_before">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
        <p class="feature_text feature_text_before">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
        <p class="feature_text feature_text_before">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
        <p class="feature_text feature_text_before">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
      </div>
    </div>
  </section>

  <!-- 果物紹介 -->
  <section id="fruit_section">
    <h2 class="section_title">果物紹介</h2>
    <div class="fruit_gallery">

      <!-- オレンジ -->
      <div class="fruit_box">
        <div id="slide1">
          <div class="fruit_photo"><img src="img/orange.jpg" alt="オレンジ"></div>
          <div class="fruit_detail dg_orange">
            <h3 class="fruit_name">オレンジ</h3>
            <h4 class="fruit_sub">効能</h4>
            <ul>
              <p class="fruit_text">豊富なビタミンCには美容効果がある</p>
              <p class="fruit_text">ビタミンの１種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</p>
              <p class="fruit_text">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</p>
            </ul>
            <h4 class="fruit_sub">良いオレンジの選び方</h4>
            <p class="fruit_text">濃いオレンジ色でツヤがある</p>
            <p class="fruit_text">持つと重量感がある</p>
            <p class="fruit_text">皮が薄めでなめらか</p>
          </div>
        </div>

        <!-- グレープ -->
        <div id="slide2">
          <div class="fruit_photo"><img src="img/grape.jpg" alt="グレープ"></div>
          <div class="fruit_detail bg_purple">
            <h3 class="fruit_name">グレープ</h3>
            <h4 class="fruit_sub">効能</h4>
            <ul>
              <p class="fruit_text">眼精疲労に効果があるアントシアンを多く含む</p>
              <p class="fruit_text">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</p>
              <p class="fruit_text">果実に多く含まれるブドウ糖には眼精疲労回復効果がある</p>
            </ul>
            <h4 class="fruit_sub">良い果物の選び方</h4>
            <p class="fruit_text">軸がきれいな緑色を
              している</p>
            <p class="fruit_text">皮にブルーム（白い粉）がついている</p>
            <p class="fruit_text">ハリがある</p>
          </div>
        </div>

        <!-- イチゴ -->
        <div id="slide3">
          <div class="fruit_photo"><img src="img/strawberry.jpg" alt="イチゴ"></div>
          <div class="fruit_detail bg_red">
            <h3 class="fruit_name">イチゴ</h3>
            <h4 class="fruit_sub">効能</h4>
            <ul>
              <p class="fruit_text">豊富なビタミンCには美容効果がある</p>
              <p class="fruit_text">貧血予防になる葉酸を含む</p>
              <p class="fruit_text">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</p>
            </ul>
            <h4 class="fruit_sub">良い果物の選び方</h4>
            <p class="fruit_text">ヘタがピンとしている</p>
            <p class="fruit_text">果実の先端まで赤い</p>
            <p class="fruit_text">甘い香りがする</p>
          </div>
        </div>
      </div>

      <!-- 切り替えドット -->
      <div class="dot_controls">
        <button id="btn-orange" class="dot dot_orange" data-target="1"></button>
        <button id="btn-grape" class="dot dot_purple" data-target="2"></button>
        <button id="btn-strawberry" class="dot dot_red" data-target="3"></button>
      </div>
  </section>

  <!-- お問い合わせ -->
  <h2 id="inquiry_link" class="sub_title">お問い合わせ</h2>
  <div class="inquiry">
    <form id="main_form" method="post" action="confirm.php">
      <input type="hidden" name="_token" value="lNzr1uO0YzJT5zRjoqcwWE7hHpRs07tSsdVadGZc">
      <div class="form_contents">

        <!-- 名前 -->
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">お名前</strong>
          </div>
          <div class="form_content">
            <input class="form_input" type="text" name="name" required maxlength="30"
              value="<?= htmlspecialchars($old['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required maxlength="30">
            <div class="error_msg"><?php echo $name_error; ?></div>
          </div>
        </div>
        <!-- 年齢 -->
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">ご年齢</strong>
          </div>
          <div class="form_content">
            <select class="form_select" type="select" name="age" required>
              <?php
              $age_list = [
                '1' => '20歳未満',
                '2' => '20~29歳',
                '3' => '30~39歳',
                '4' => '40~49歳',
                '5' => '50~59歳',
                '6' => '60~69歳',
                '7' => '70歳以上'
              ];
              foreach ($age_list as $key => $label):
                ?>
                <option value="<?= $key ?>" <?= (($old['age'] ?? '') === $key) ? 'selected' : '' ?>>
                  <?= $label ?>
                </option>
              <?php endforeach; ?>
            </select>
            <div class="error_msg"><?php echo $age_error; ?></div>
          </div>
        </div>

        <!-- 性別 -->
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">性別</strong>
          </div>
          <div class="form_content">
            <div>
              <input class="form_radio" id="radio1" type="radio" name="gender" value="1" required><label for="radio1"
                <?= (($old['gender'] ?? '') === '1') ? 'checked' : '' ?>>男性</label>
              </radio>
            </div>
            <div>
              <input class="form_radio" id="radio2" type="radio" name="gender" value="2" required><label for="radio2"
                <?= (($old['gender'] ?? '') === '2') ? 'checked' : '' ?>>女性</label>
              </radio>
            </div>
            <div class="error_msg"><?php echo $gender_error; ?></div>
          </div>
        </div>

        <!-- 問い合わせ -->
        <div class="form_row">
          <div class="form_item">
            <strong class="form_item_text">お問い合わせ内容</strong>
          </div>
          <div class="form_content">
            <textarea class="form_textarea" name="content" required
              maxlength="1000"><?= htmlspecialchars($old['content'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            <p class="error_msg"><?php echo $content_error; ?></p>
          </div>
        </div>
      </div>
      <!-- ご要望 -->
      <div class="form_row">
        <div class="form_item">
          <strong class="form_item_text">ご要望</strong>
        </div>
        <div class="form_content">
          <textarea class="form_textarea" name="request" required
            maxlength="1000"><?= htmlspecialchars($old['request'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
          <p class="error_msg"><?php echo $request_error; ?></p>
        </div>
      </div>
  <div class="public-area">
    <div class="public-inner">
      <input type="checkbox" name="display_flg" value="1">
      <p class="public-text">問い合わせ内容を公開する</p>
    </div>
  </div>



  <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

  <div class="button_div">
    <input class="form_button" type="submit" value="送信">
  </div>
  </form>
  </div>

  <!-- フッター -->
  <footer>
    <p class="footer_text">2022 ©Carecon</p>
  </footer>
  <script src="work.js"></script>
</body>

</html>