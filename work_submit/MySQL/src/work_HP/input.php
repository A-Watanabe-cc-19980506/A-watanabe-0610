<?php
session_start();

//セッションにerrorsがあれば、新たに変数errorsに格納
if (isset($_SESSION['errors'])){
  $errors = $_SESSION['errors'];
}

//変数の定義
$name    = $_POST['name'];
$content = $_POST['content'];

session_destroy();

?>
<html>
  <head>
    <title>株式会社LWF</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="work.css">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <!-- ヘッダー -->
    <header>
      <div class="header-left">
        <p class="company_name">株式会社LWF</p>
      </div>
      <div class="header-right">
        <ul class="menu-lists">
          <li class="menu-link">
            <a href="#lwf_link">果物のある生活</a>
          </li >
          <li class="menu-link">
            <a href="#gallery_link" >果物紹介</a>
          </li>
          <li class="menu-link">
            <a href="#form_link">お問い合わせ</a>
          </li>
          <li class="menu-link">
            <a href="question_list.php">お問い合わせ一覧</a>
          </li>
        </ul>
      </div>
    </header>
    <!-- ハンバーガーメニュー -->
    <div id="nav-drawer">
      <!--チェックボックス-->
      <input id="nav-input" type="checkbox" class="nav-unshown">
      <!--ハンバーガーの線を挿入（:beforeと:after合わせて３本）-->
      <label id="nav-open" for="nav-input">
        <span></span>
      </label>
      <!--メニューを閉じる用のマスクを挿入-->
      <label class="nav-unshown" id="nav-close" for="nav-input"></label>
      <label id="nav-content" for="nav-input">
        <ul class="menu-lists">
          <li class="menu-link drawer-link" >
            <a href="#lwf_link">果物のある生活</a>
          </li >
          <li class="menu-link drawer-link">
            <a href="#gallery_link" >果物紹介</a>
          </li>
          <li class="menu-link drawer-link">
            <a href="#form_link">お問い合わせ</a>
          </li>
        </ul>
      </label>
    </div>
    <!-- メインビジュアル -->
    <section class="main_visual">
      <div class="catchphrase">
        <p>果物のある生活を</p>
      </div>
    </section>
    <!-- サゼスチョンセクション -->
    <section class="suggestion_container">
      <h2 id="lwf_link" class="section_title title_1">果物のある生活</h2>
      <div class="sug_wrapper">
        <!-- 健康 -->
        <div class="sug_contents">
          <div class="circle circle_health">
            <h2 class="sug_title">健康</h2>
          </div>
          <div class="sug_explain">
            <h3 class="sug_subtitle">健康的な生活の助けに</h3>
            <p class="sug_text">いつの時代も、健康の悩みは尽きないものです。</p>
            <p class="sug_text">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
            <p class="sug_text">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
            <p class="sug_text">認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。</p>
          </div>
        </div>
        <!-- 美容 -->
        <div class="sug_contents">
          <div class="circle circle_beauty">
            <h2 class="sug_title">美容</h2>
          </div>
          <div class="sug_explain">
            <h3 class="sug_subtitle">内側からキレイに</h3>
            <p class="sug_text">果物には美容効果もあります。</p>
            <p class="sug_text">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます</p>
            <p class="sug_text">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
            <p class="sug_text">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
            <p class="sug_text">色々な果物を調べてみるのも楽しめるかもしれません。</p>
          </div>
        </div>
        <!-- 贈品 -->
        <div class="sug_contents">
          <div class="circle circle_present">
            <h2 class="sug_title">贈品</h2>
          </div>
          <div class="sug_explain">
            <h3 class="sug_subtitle">友達から大切な人まで</h3>
            <p class="sug_text">最近果物を食べましたか？</p>
            <p class="sug_text">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
            <p class="sug_text">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
            <p class="sug_text">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
            <p class="sug_text">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
          </div>
        </div>
      </div>  
    </section>
    <!-- ギャラリーセクション -->
    <section class="gallery_container">
      <h2 id="gallery_link" class="section_title">果物紹介</h2>
      <div class="gallery_wrapper">
        <!-- オレンジ -->
        <div class="gallery is-active" id="gallery_1">
          <div class="gallery_photo">
            <img src="img/orange.jpg" alt="オレンジ">
          </div>
          <div class="gallery_info info_orange">
            <h3 class="gallery_title">オレンジ</h3>
            <h4 class="gallery_subtitle">効能</h4>
            <ul class="gallery_ul">
              <li class="gallery_li">
                豊富なビタミンCには美容効果がある
              </li>
              <li class="gallery_li">
                ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする
              </li>
              <li class="gallery_li">
                抗酸化作用のあるβカロテンを多く含み、がん予防効果がある
              </li>
            </ul>
            <h4 class="gallery_subtitle">
              良いオレンジの選び方
            </h4>
            <ul class="gallery_ul">
              <li class="gallery_li">
                濃いオレンジ色でツヤがある
              </li>
              <li class="gallery_li">
                持つと重量感がある
              </li>
              <li class="gallery_li">
                皮が薄めでなめらか
              </li>
            </ul>
          </div>
        </div>
        <!-- ブドウ -->
        <div class="gallery" id="gallery_2">
          <div class="gallery_photo">
            <img src="img/grape.jpg" alt="ブドウ">
          </div>
          <div class="gallery_info info_grape">
            <h3 class="gallery_title">ブドウ</h3>
            <h4 class="gallery_subtitle">効能</h4>
            <ul class="gallery_ul">
              <li class="gallery_li">
                眼精疲労に効果があるアントシアンを多く含む
              </li>
              <li class="gallery_li">
                赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる
              </li>
              <li class="gallery_li">
                果実に多く含まれるブドウ糖には疲労回復効果がある
              </li>
            </ul>
            <h4 class="gallery_subtitle">
              良いブドウの選び方
            </h4>
            <ul class="gallery_ul">
              <li class="gallery_li">
                軸がきれいな緑色をしている
              </li>
              <li class="gallery_li">
                皮にブルーム(白い粉)がついている
              </li>
              <li class="gallery_li">
                ハリがある
              </li>
            </ul>
          </div>
        </div>
        <!-- イチゴ -->
        <div class="gallery" id="gallery_3">
          <div class="gallery_photo">
            <img src="img/strawberry.jpg" alt="イチゴ">
          </div>
          <div class="gallery_info info_strawberry">
            <h3 class="gallery_title">イチゴ</h3>
            <h4 class="gallery_subtitle">効能</h4>
            <ul class="gallery_ul">
              <li class="gallery_li">
                豊富なビタミンCには美容効果がある
              </li>
              <li class="gallery_li">
                貧血予防になる葉酸を含む
              </li>
              <li class="gallery_li">
                血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む
              </li>
            </ul>
            <h4 class="gallery_subtitle">
              良いイチゴの選び方
            </h4>
            <ul class="gallery_ul">
              <li class="gallery_li">
                ヘタがピンとしている
              </li>
              <li class="gallery_li">
                果実の先端まで赤い
              </li>
              <li class="gallery_li">
                甘い香りがする
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>
    <!-- ギャラリー選択ボタン -->
    <div class="btn_container">
      <div class="btn_wrapper">
        <div class="btn btn_1" data-index="1"></div>
      </div>
      <div class="btn_wrapper">
        <div class="btn btn_2" data-index="2"></div>
      </div>
      <div class="btn_wrapper">
        <div class="btn btn_3" data-index="3"></div>
      </div>
    </div>
    <!-- お問い合わせ -->
    <section class="form_container">
      <h2 id="form_link" class="section_title">お問い合わせ</h2>
      <div class="form_wrapper">
        <form action="confirm.php" method="post" id="main_form">
          <div class="form_table">
            <!--お名前-->
            <div class="form_row">
              <div class="form_item">
                <strong>お名前</strong>
              </div>
              <div class="form_content"> 
                <input type="text" class="input_form" name="name" value="<?php echo $name ?>" required maxlength="30">
                <?php if(isset($errors['name']))
                 echo '<p class="errors">',$errors['name'],'</p>';
                ?>
              </div>
            </div>
             <!--年齢-->
             <div class="form_row">
              <div class="form_item">
                <strong>ご年齢</strong>
              </div>
              <div class="form_content"> 
                <select name="age" class="input_form" required>
                  <?php
                    $array_age = [1 => "20歳未満", 2 => "20〜29歳", 3 => "30〜39歳", 4 => "40〜49歳", 5 => "50〜59歳", 6 => "60〜69歳", 7 => "70歳以上"];
                    foreach($array_age as $key => $value){
                      echo "<option value=$key>$value</option>";}
                  ?>
                </select>
                <?php if(isset($errors['age']))
                 echo '<p class="errors">',$errors['age'],'</p>';
                ?>
              </div>
            </div>
            <!--性別-->
            <div class="form_row">
              <div class="form_item">
                <strong>性別</strong>
              </div>
              <div class="form_content"> 
                <div class="form_gender">
                  <label style="display:block"><input type="radio" name="gender" value=1 required>男性</label>
                  <label class="gender"><input type="radio" name="gender" value=2 >女性</label>
                </div>
                <?php if(isset($errors['gender']))
                 echo '<p class="errors">',$errors['gender'],'</p>';
                ?>
              </div>
            </div>
            <!--お問い合わせ内容-->
            <div class="form_row">
              <div class="form_item">
                <strong>お問い合わせ内容</strong>
              </div>
              <div class="form_content"> 
                <textarea class="form_textarea" name="content" required maxlength="1000"><?php echo $content ?></textarea>
                <?php if(isset($errors['content']))
                 echo '<p class="errors">',$errors['content'],'</p>';
                ?>
              </div>
            </div>  
            <!--ご要望-->
            <div class="form_row">
              <div class="form_item">
                <strong>ご要望</strong>
              </div>
              <div class="form_content"> 
                <textarea class="form_textarea" name="request" maxlength="1000"></textarea>
                <?php if(isset($errors['request']))
                 echo '<p class="errors">',$errors['request'],'</p>';
                ?>
              </div>
            </div>
          </div>
          <!--公開/非公開-->
          <div style="width: 100%; height: 50px; text-align: center;">
            <input type="hidden" name="display_flg" value="0">
            <div style="width: 500px; margin: 20px auto;">
              <input style="transform:scale(1);" type="checkbox" name="display_flg" value="1">     
              <p style="font-family: Serif; display:inline;">問い合わせ内容を公開する</p>
            </div> 
          </div>
          <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
          <div class="button_div">
           <input class="form_button" type="submit" value="送信">
          </div>   
        </form>  
      </div>
    </section>
    <!-- フッター -->
    <footer>
      <p class="footer_text">2022 ©Carecon</p>
    </footer>
    <script src="work.js"></script>
  </body>
</html>
