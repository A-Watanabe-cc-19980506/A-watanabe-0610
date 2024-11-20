<?php
session_start();
//form_checkでエラーが出た場合に$_SESSION['errors']の値を$errorsに入れる
$errors = $_SESSION['errors'] ?? [];
// エラーをクリア
unset($_SESSION['errors']);

//年齢選択肢の配列を定義
$ageOption = [
  0 => '20歳未満',
  1 => '20~29歳',
  2 => '30~39歳',
  3 => '40~49歳',
  4 => '50~59歳',
  5 => '60~69歳',
  6 => '70歳以上'
];
?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="utf-8">
  <title>株式会社LWF</title>
  <link rel="stylesheet" href="work.css">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
</head>

<body>
  <!-- PCメニュー -->
  <nav>
    <div class="header">
      <p class="company-name">株式会社LWF</p>
    </div>
    <div class="link_div">
      <ul class="link_ul">
        <li class="link_li"><a href="#section1" class="link_contact">果物のある生活</a></li>
        <li class="link_li"><a href="#section2" class="link_contact">果物紹介</a></li>
        <li class="link_li"><a href="#section3" class="link_contact">お問い合わせ</a></li>
        <li class="link_li">
          <a href="./form_list.php" class="link_contact">お問い合わせ一覧</a>
        </li>
      </ul>
    </div>
  </nav>
  <!-- ハンバーガーメニュー -->
  <div id="nav-drawer">
    <input id="nav-input" type="checkbox" class="nav-unshown">
    <label id="nav-open" for="nav-input"><span></span></label>
    <label class="nav-unshown" id="nav-close" for="nav-input"></label>
    <div id="nav-content">
      <ul class="link_ul">
        <li class="link_li"><a href="#section1" class="link_contact">果物のある生活</a></li>
        <li class="link_li"><a href="#section2" class="link_contact">果物紹介</a></li>
        <li class="link_li"><a href="#section3" class="link_contact">お問い合わせ</a></li>
      </ul>
    </div>
  </div>
  <!-- コンテンツ -->
  <div id="main">
    <!-- タイトル -->
    <div class="topset">
      <div class="top-title">
        <p class="top_text">果物のある生活を</p>
      </div>
    </div>
    <!-- 果物のある生活   -->
    <h2 id="section1" class="sub_title">果物のある生活</h2>
    <div class="content1">
      <div class="content1_inner">
        <div class="title_top" id="title_top_kenkou">
          <h2 class="title_name" id="title_name_kenkou">健康</h2>
        </div>
        <div>
          <h3 class="content_h3">健康的な生活の助けに</h3>
          <div class="explain_inner">
            <p class="content_text">いつの時代も、健康の悩みは尽きないものです。</p>
            <p class="content_text">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
            <p class="content_text">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
            <p class="content_text">
              認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
            </p>
          </div>
        </div>
      </div>
      <!-- 美容 -->
      <div class="content1_inner" id="content1_inner_2">
        <div class="title_top" id="title_top_biyou">
          <h2 class="title_name" id="title_name_biyou">美容</h2>
        </div>
        <div>
          <h3 class="content_h3">内側からキレイに</h3>
          <div class="explain_inner">
            <p class="content_text">果物には美容効果もあります。</p>
            <p class="content_text">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
            <p class="content_text">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
            <p class="content_text">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
            <p class="content_text">色々な果物を調べてみるのも楽しめるかもしれません。</p>
          </div>
        </div>
      </div>
      <!-- 贈品 -->
      <div class="content1_inner">
        <div class="title_top" id="title_top_zouhin">
          <h2 class="title_name" id="title_name_zouhin">贈品</h2>
        </div>
        <div>
          <h3 class="content_h3">友達から大切な人まで</h3>
          <div class="explain_inner">
            <p class="content_text">最近果物を食べましたか？</p>
            <p class="content_text">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
            <p class="content_text">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
            <p class="content_text">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
            <p class="content_text">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
          </div>
        </div>
      </div>
    </div>
    <!-- 果物紹介 -->
    <h2 id="section2" class="sub_title">果物紹介</h2>
    <div class="content2">
      <!-- オレンジ -->
      <div class="slider_div" id="orange">
        <div class="photo_div">
          <img class="photo" src="img/orange.jpg" alt="orangeimg">
        </div>
        <div class="slider_content slider_content_orange">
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
      <!-- ブドウ -->
      <div class="slider_div slider_div_hide" id="grape">
        <div class="photo_div">
          <img class="photo" src="img/grape.jpg" alt="grapeimg">
        </div>
        <div class="slider_content slider_content_grape">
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
      <!-- イチゴ -->
      <div class="slider_div slider_div_hide" id="strawberry">
        <div class="photo_div">
          <img class="photo" src="img/strawberry.jpg" alt="berryimg">
        </div>
        <div class="slider_content slider_content_strawberry">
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
    <!-- ボタン -->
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
    <!-- お問い合わせ -->
    <h2 id="section3" class="sub_title">お問い合わせ</h2>
    <div class="content3">
      <form id="main_form" method="post" action="form_check.php">
        <div class="form_contents">
          <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">お名前</strong>
            </div>
            <!-- 名前入力フィールドにセッションデータを反映 -->
            <div class="form_content">
              <input class="form_input" type="text" name="name" required maxlength="30" value="<?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : ''; ?>">
              <p class="error_message">
                <?php
                //nameのエラーメッセージ表示
                echo $errors['name'] ?? '';
                ?>
              </p>
            </div>
          </div>
          <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">ご年齢</strong>
            </div>
            <div class="form_content">
              <select class="form_select" type="option" name="age" required>
                <?php
                foreach ($ageOption as $value => $label)
                // 選択状態をセッションデータに基づいて設定 
                {
                  $selected = (isset($_SESSION['age']) && $_SESSION['age'] == $value) ? 'selected' : '';
                  echo '<option value="' . $value . '" ' . $selected . '>' . $label . '</option>';
                }
                ?>
              </select>
              <p class="error_message">
                <?php
                //ageのエラーメッセージ表示
                echo $errors['age'] ?? ''; 
                ?>
              </p>
            </div>
          </div>
          <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">性別</strong>
            </div>
            <div class="form_content">
              <!-- 性別ラジオボタンにセッションデータを反映 -->
              <input class="radio" id="radio1" type="radio" name="gender" value="1" <?php echo (isset($_SESSION['gender']) && $_SESSION['gender'] === '1') ? 'checked' : 'checked'; ?> required />
              <label class="form_radio" for="radio1">男性</label><br>
              <input class="radio" id="radio2" type="radio" name="gender" value="2" <?php echo (isset($_SESSION['gender']) && $_SESSION['gender'] === '2') ? 'checked' : ''; ?> required />
              <label class="form_radio" for="radio2">女性</label><br>
              <p class=error_message>
                <?php
                //genderのエラーメッセージ表示
                echo $errors['gender'] ?? ''; 
                ?>
            </div>
          </div>
          <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">お問い合わせ内容</strong>
            </div>
            <div class="form_content">
              <!-- お問い合わせ内容にセッションデータを反映 -->
              <textarea class="form_textarea" name="contact" required maxlength="1000"><?php echo htmlspecialchars($_SESSION['contact'], ENT_QUOTES, 'UTF-8'); ?></textarea>
              <p class="error_message">
                <?php
                //contactのエラーメッセージ表示
                echo $errors['contact'] ?? ''; ?>
              </p>
            </div>
          </div>
          <div class="form_row">
            <div class="form_item">
              <strong class="form_item_text">ご要望</strong>
            </div>
            <div class="form_content">
              <!-- ご要望にセッションデータを反映 -->
              <textarea class="form_textarea" name="request" maxlength="1000"><?php echo htmlspecialchars($_SESSION['request'], ENT_QUOTES, 'UTF-8'); ?></textarea>
              <p class="error_message">
                <?php
                //requestのエラーメッセージ表示
                echo $errors['request'] ?? ''; 
                ?>
              </p>
            </div>
          </div>
        </div>
        <!-- 問い合わせ内容公開するチェックボックス -->
        <div class="form_checkbox">
          <!-- チェックボックスにセッションデータを反映 -->
          <input id="open_checkbox" type="checkbox" name="open" value="1" 
          <?php echo (isset($_SESSION['open']) && $_SESSION['open'] === '1') ? 'checked' : ''; ?> />
          <label for="open_checkbox">問い合わせ内容を公開する</label><br>
        </div>

        <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="button_div">
          <input class="form_button" type="submit" value="送信">
        </div>
      </form>
    </div>

    <footer>
      <p class="footer_text">2022 &copy;Carecon</p>
    </footer>
  </div>

  <script src="work.js"></script>
</body>

</html>