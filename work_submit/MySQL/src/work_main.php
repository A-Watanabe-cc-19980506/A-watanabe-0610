<?php
  session_start();
  
  // セッションのエラーメッセージをクリア
  $error = isset($_SESSION['error']) ? $_SESSION['error'] : [];
  unset($_SESSION['error']);

  // 過去のPOSTデータをクリア
  $form_data = isset($_SESSION['form_data']) ? $_SESSION['form_data'] : [];
  unset($_SESSION['form_data']);

  // ワンタイムトークン生成
  $toke_byte = openssl_random_pseudo_bytes(16);
  $csrf_token = bin2hex($toke_byte);

  // トークンをセッションに保存
  $_SESSION['csrf_token'] = $csrf_token;
?>

<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="utf-8">
    <title>株式会社LWF</title>
    <link rel="stylesheet" href="css/work_main.css">
    <!--スマホ等の画面読み込み-->
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>

    <!--ヘッダー-->
    <div id="header">
      <div class="logo_div">
        <p class="company_name">株式会社LWF</p>
      </div>
      <div id="information_div">  
        <ul class="information">
          <li class="link_whole_li"><a href="#Fruits_main_text" class="link_whole_a">果物のある生活</a></li>
          <li class="link_whole_li"><a href="#Fruits_introduction_main_title" class="link_whole_a">果物紹介</a></li>
          <li class="link_whole_li"><a href="#inquiry_title" class="link_whole_a">お問い合わせ</a></li>
          <li class="link_whole_li"><a href="work_aspiration_list.php" class="link_whole_a">お問い合わせ一覧</a></li>
        </ul>
      </div>
    </div>

    <!--ハンバーガー-->
    <div id="hamburger">
      <span></span>
      <span></span>
      <span></span>
      <div id="information_div_ham">
        <div id="open_bg_ham">
          <ul class="information_ham">
            <li class="link_whole_li_ham"><a href="#Fruits_main_text" class="link_whole_a_ham">果物のある生活</a></li>
            <li class="link_whole_li_ham"><a href="#Fruits_introduction_main_title" class="link_whole_a_ham">果物紹介</a></li>
            <li class="link_whole_li_ham"><a href="#inquiry_title" class="link_whole_a_ham">お問い合わせ</a></li>
          </ul>
        </div>
      </div>
    </div>

    <main>

      <!--コンテンツのタイトル・画像-->
      <div class="Fruits_img">
        <div class="Fruits_title_text_div">
          <p class="Fruits_title_text fadein_title">果物のある生活を</p>
        </div>
      </div>


      <!--果物のある生活一文-->
      <div class="Fruits_main_text_div">
        <h2 id="Fruits_main_text">果物のある生活</h2>
      </div>


      <!--メインコンテンツ-->
      <div class="main_contents">
        <div class="main_contents_div">
          <div class="health_circle fadein_health_circle">
            <h2 class="contents_title">健康</h2>
          </div>
          <h3 class="contents_sub_title">健康的な生活の助けに</h3>
          <div class="contents_text_div fadein_health_text">
            <p class="contents_text">いつの時代も、健康の悩みは尽きないものです。</p>
            <p class="contents_text">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
            <p class="contents_text">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
            <p class="contents_text">認知機能を向上させる<span class="bold">プラム</span>、がんを抑える<span class="bold">柑橘類</span>、胃腸の不快感を和らげる<span class="bold">キウイ</span>など挙げればきりがないほどです。</p>
          </div>
        </div>

        <div class="main_contents_div">
          <div class="beauty_circle fadein_beauty_circle">
            <h2 class="contents_title">美容</h2>
          </div>
          <h3 class="contents_sub_title">内側からキレイに</h3>
          <div class="contents_text_div fadein_beauty_text">
            <p class="contents_text">果物には美容効果もあります。</p>
            <p class="contents_text">酸化はシミ・シワ・たるみの原因になりますが、<span class="bold">ぶどう</span>に含まれるアントシアンは体の酸化を防ぎます。</p>
            <p class="contents_text">ビタミンCたっぷりの<span class="bold">柿</span>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
            <p class="contents_text">知る人ぞ知る<span class="bold">カムカム</span>には、美白効果があるエラグ酸が含まれています。</p>
            <p class="contents_text">色々な果物を調べてみるのも楽しめるかもしれません。</p>
          </div>
        </div>

        <div class="main_contents_div gift_div">
          <div class="gift_circle fadein_gift_circle">
            <h2 class="contents_title">贈品</h2>
          </div>
          <h3 class="contents_sub_title">友達から大切な人まで</h3>
          <div class="contents_text_div fadein_gift_text">
            <p class="contents_text">最近果物を食べましたか？</p>
            <p class="contents_text">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
            <p class="contents_text">日常的に買う人でない限り、果物には少し特別感があるでしょう</p>
            <p class="contents_text">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
            <p class="contents_text">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
          </div>
        </div>
      </div>


      <!--果物紹介-->
      <div class="Fruits_introduction_main_title_div">
        <h2 id="Fruits_introduction_main_title">果物紹介</h2>
      </div>


      <!--果物紹介_内容-->
      <div class="Fruits_introduction_div">
        <div id="hidden_orange_introduction" class="Fruits_introduction_div_child">
          <div class="Fruits_img_multiple_div">
            <img class="Fruits_img_multiple" src="img/orange.jpg" alt="image">
          </div>
          <div class="orange_introduction">
            <p class="Fruits_introduction_title">オレンジ</p>
            <p class="Fruits_introduction_subtitle">効能</p>
            <ul class="Fruits_introduction_ul">
              <li class="Fruits_introduction_text">豊富なビタミンCには美容効果がある</li>
              <li class="Fruits_introduction_text">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
              <li class="Fruits_introduction_text">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
            </ul>
            <p class="Fruits_introduction_subtitle">良いオレンジの選び方</p>
            <ul class="Fruits_introduction_ul">
              <li class="Fruits_introduction_text">濃いオレンジ色でツヤがある</li>
              <li class="Fruits_introduction_text">持つと重量感がある</li>
              <li class="Fruits_introduction_text">皮が薄めでなめらか</li>
            </ul>
          </div>
        </div>

        <div id="hidden_grape_introduction" class="Fruits_introduction_div_child">
          <div class="Fruits_img_multiple_div">
            <img class="Fruits_img_multiple" src="img/grape.jpg" alt="image">
          </div>
          <div class="grape_introduction">
            <p class="Fruits_introduction_title">ブドウ</p>
            <p class="Fruits_introduction_subtitle">効能</p>
            <ul class="Fruits_introduction_ul">
              <li class="Fruits_introduction_text">眼精疲労に効果があるアントシアンを多く含む</li>
              <li class="Fruits_introduction_text">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
              <li class="Fruits_introduction_text">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
            </ul>
            <p class="Fruits_introduction_subtitle">良いブドウの選び方</p>
            <ul class="Fruits_introduction_ul">
              <li class="Fruits_introduction_text">軸がきれいな緑色をしている</li>
              <li class="Fruits_introduction_text">皮にブルーム(白い粉)がついている</li>
              <li class="Fruits_introduction_text">ハリがある</li>
            </ul>
          </div>
        </div>

        <div id="hidden_strawberry_introduction" class="Fruits_introduction_div_child">
          <div class="Fruits_img_multiple_div">
            <img class="Fruits_img_multiple" src="img/strawberry.jpg" alt="image">
          </div>
          <div class="strawberry_introduction">
            <p class="Fruits_introduction_title">イチゴ</p>
            <p class="Fruits_introduction_subtitle">効能</p>
            <ul class="Fruits_introduction_ul">
              <li class="Fruits_introduction_text">豊富なビタミンCには美容効果がある</li>
              <li class="Fruits_introduction_text">貧血予防になる葉酸を含む</li>
              <li class="Fruits_introduction_text">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
            </ul>
            <p class="Fruits_introduction_subtitle">良いイチゴの選び方</p>
            <ul class="Fruits_introduction_ul">
              <li class="Fruits_introduction_text">ヘタがピンとしている</li>
              <li class="Fruits_introduction_text">果実の先端まで赤い</li>
              <li class="Fruits_introduction_text">甘い香りがする</li>
            </ul>
          </div>
        </div>
        
      </div>

      <!--切替ボタン-->
      <div class="Fruits_switch_button_all">
        <div class="Fruits_switch_button_div">
          <div id="orange_button"></div>
        </div>
        <div class="Fruits_switch_button_div">
          <div id="grape_button"></div>
        </div>
        <div class="Fruits_switch_button_div">  
          <div id="strawberry_button"></div>
        </div>  
      </div>


      <!--お問い合わせ-->
      <div class="inquiry_title_div">
        <h2 id="inquiry_title">お問い合わせ</h2>
      </div>


      <!--お問い合わせフォーム-->
      <form action="work_confirmation.php" method="POST">

        <div class="inquiry_all">

          <!--ラベル-->
          <div class="inquiry_labels_div">
            <div class="introduce_labels_div">
              <p class="introduce">お名前</p>
            </div>
            <div class="introduce_labels_div">
              <p class="introduce">ご年齢</p>
            </div>
            <div class="introduce_labels_div">
              <p class="introduce">性別</p>
            </div>
            <div class="introduce_labels_div">
              <p class="introduce">お問い合わせ内容</p>
            </div>
            <div class="request_label_div">
              <p class="introduce">ご要望</p>
            </div>
          </div>

          <!--入力欄-->
          <div class="inquiry_input_fields">
            
            <!--名前-->
            <div class="name_div">
              <div class="name_input_field_div">
                <input id="name_input_field" type="text" name="name" value="<?php echo isset($form_data['name']) ? $form_data['name'] : null;?>" maxlength="30" required>
              </div>
              <?php
                if(isset($error['name'])){
                  echo '<p class="error_message_name">';
                  echo $error['name'];
                  echo '</p>';
                }
              ?>
            </div>

            <!--年齢-->
            <div class="age_div">
              <select id="age_select" name="age" type="select" value="<?php echo isset($form_data['age']) ? $form_data['age'] : null;?>" required>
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
                <!--配列データからプルダウン内に繰り返し設定-->
                <?php 
                  foreach($age_data as $age_data_key => $age_data_val){
                    if($form_data['age'] == $age_data_key){
                      echo "<option value='{$age_data_key}' selected>".$age_data_val."</option>";
                    } else {
                      echo "<option value='{$age_data_key}'>".$age_data_val."</option>";
                    }
                  }
                ?>
              </select>
            </div>
            <?php
              if(isset($error['age'])){
                echo '<p class="error_message_age">';
                echo $error['age'];
                echo '</p>';
              }
            ?>

            <!--性別-->
            <div class="gender_div">
              <div class="gender_radio_div">
                <div class="gender_radio">
                  <input id="man" type="radio" value="1" name="gender" value="<?php echo isset($form_data['gender']) ? $form_data['gender'] : null; ?>" <?php if (isset($form_data['gender']) && $form_data['gender'] == "1") echo 'checked'; ?> required>
                  <label for="man">男性</label>
                </div>
                <div class="gender_radio">
                  <input id="woman" type="radio" value="2" name="gender" value="<?php echo isset($form_data['gender']) ? $form_data['gender'] : null; ?>" <?php if (isset($form_data['gender']) && $form_data['gender'] == "2") echo 'checked'; ?> required>
                  <label for="woman">女性</label>
                </div>
                <?php
                  if(isset($error['gender'])){
                    echo '<p class="error_message_gender">';
                    echo $error['gender'];
                    echo '</p>';
                  }
                ?>
              </div>
            </div>

            <!--お問い合わせ内容-->
            <div class="details_div">
              <textarea id="aspiration" type="text" name="aspiration" maxlength="1000" required><?php echo isset($form_data['aspiration']) ? $form_data['aspiration'] : null;?></textarea>
            </div>
            <?php
              if(isset($error['aspiration'])){
                echo '<p class="error_message_aspiration">';
                echo $error['aspiration'];
                echo '</p>';
              }
            ?>

            <!--ご要望-->
            <div class="request_div">
              <textarea id="aspiration" type="text" name="request" maxlength="1000"><?php echo isset($form_data['request']) ? $form_data['request'] : null;?></textarea>
            </div>
            <?php
              if(isset($error['request'])){
                echo '<p class="error_message_request">';
                echo $error['request'];
                echo '</p>';
              }
            ?>
          </div>

        </div>

        <!--チェックボックス-->
        <div id="checkbox">
          <input type='hidden' value='0' name='checkbox'>
          <input type="checkbox" name="checkbox" value="1" <?= ($form_data['checkbox'] ?? '') === '1' ? 'checked' : '' ?>>
          <span>問い合わせ内容を公開する</span>
        </div>

        <!--送信前の確認-->
        <p class="Confirmation">上記の内容でお間違いなければ、送信ボタンを押してください。</p>

        <!--送信ボタン-->
        <div class="send_button_div">
          <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
          <input id="send_button" type="submit" value="送信">
        </div>

      </form>

    </main>

    <!--フッター-->
    <footer>
      <p class="footer_text">2022 ©Carecon</p>
    </footer>

    <!--スクリプト読み込み-->
    <script src="js/work_main.js"></script>
  </body>
</html>