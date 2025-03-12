<?php 
  session_start();
?>
<html>
  <head>
    <title>株式会社LWF</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work.css">
  </head>
  <body>
    <nav id="header">
      <div class="header-title">株式会社LWF</div>
      <ul>
        <li><a href="#merit-jump" class="header-link">果物のある生活</a></li>
        <li><a href="#fruit-jump" class="header-link">果物紹介</a></li>
        <li><a href="#form-jump" class="header-link">お問い合わせ</a></li>
        <li><a href="inquiry.php" class="header-link">お問い合わせ一覧</a></li>
      </ul>
    </nav>
    <div class="nav-drawer">
      <input type="checkbox" class="drawer-hidden" id="drawer-input">
      <label for="drawer-input" class="drawer-open" id="open-drawer">
        <span></span>
      </label>
    </div>
    <label for="drawer-input" id="drawer-shadow"></label>
    <div id="nav-content" class="nav-content">
      <ul class="nav-list">
        <li class="nav-item"><a href="#merit-jump" class="nav-jump">果物のある生活</a></li>
        <li class="nav-item"><a href="#fruit-jump" class="nav-jump">果物紹介</a></li>
        <li class="nav-item"><a href="#form-jump" class="nav-jump">お問い合わせ</a></li>
      </ul>
    </div>
    <div class="main">
      <div class="main-img-area">
        <div class="main-img-content">果物のある生活を</div>
      </div>
      <div class="merit-area">
        <h2 id="merit-jump" class="jumped-title-merit">果物のある生活</h2>
        <div class="three-points">
          <div class="wellness frame">
            <div class="three-circle wellness-circle">
              <div class="three-icon">健康</div>
            </div>
            <h3 class="merit-h3">健康的な生活の助けに</h3>
            <div class="merit-content">
              <p class="merit-content-paragraph">いつの時代も、健康の悩みは尽きないものです。</p>
              <p class="merit-content-paragraph">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
              <p class="merit-content-paragraph">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
              <p class="merit-content-paragraph">認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればキリがないほどです。</P>
            </div>
          </div>
          <div class="beauty frame">
            <div class="three-circle beauty-circle">
              <div class="three-icon">美容</div>
            </div>
            <h3 class="merit-h3">内側からキレイに</h3>
            <div class="merit-content">
              <p class="merit-content-paragraph">果物には美容効果もあります。</p>
              <p class="merit-content-paragraph">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
              <p class="merit-content-paragraph">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
              <p class="merit-content-paragraph">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
              <p class="merit-content-paragraph">色々な果物を調べてみるのも楽しめるかもしれません。</p>
            </div>
          </div>
          <div class="gift frame">
            <div class="three-circle gift-circle">
              <div class="three-icon">贈品</div>
            </div>
            <h3 class="merit-h3">友達から大切な人まで</h3>
            <div class="merit-content">
              <p class="merit-content-paragraph">最近果物を食べましたか？</p>
              <p class="merit-content-paragraph">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
              <p class="merit-content-paragraph">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
              <p class="merit-content-paragraph">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
              <p class="merit-content-paragraph">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
            </div>
          </div>
        </div>
      </div>
        <h2 id="fruit-jump" class="jumped-title-fruit">果物紹介</h2>
      <div class="fruit-area">
        <div class="fruit" id="orange-area">
          <div class="fruit-img-area">
            <img src="work_img/orange.jpg" alt="orange" class="fruit-img">
          </div>
          <div class="fruit-content orange-content">
            <h3 class="fruit-name">オレンジ</h3>
            <p class="sub-title">効能</p>
            <p class="fruit-paragraph">豊富なビタミンCには美容効果がある</p>
            <p class="fruit-paragraph">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</p>
            <p class="fruit-paragraph">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</p>
            <p class="sub-title-choice">良いオレンジの選び方</p>
            <p class="fruit-paragraph">濃いオレンジ色でツヤがある</p>
            <p class="fruit-paragraph">持つと重量感がある</p>
            <p class="fruit-paragraph">皮が薄めでなめらか</p>
          </div>
        </div>
        <div class="fruit" id="grape-area">
          <div class="fruit-img-area">
            <img src="work_img/grape.jpg" alt="grape" class="fruit-img">
          </div>
          <div class="fruit-content grape-content">
            <h3 class="fruit-name">ブドウ</h3>
            <p class="sub-title">効能</p>
            <p class="fruit-paragraph">眼精疲労に効果があるアントシアニンを多く含む</p>
            <p class="fruit-paragraph">赤ブドウに含まれるレスペラトロールは発がん抑制作用があるとされる</p>
            <p class="fruit-paragraph">果実に多く含まれるブドウ糖には疲労回復効果がある</p>
            <p class="sub-title-choice">良いブドウの選び方</p>
            <p class="fruit-paragraph">軸が綺麗な緑色をしている</p>
            <p class="fruit-paragraph">かわにブルーム(白い粉)がついている</p>
            <p class="fruit-paragraph">ハリがある</p>
          </div>
        </div>
        <div class="fruit" id="strawberry-area">
          <div class="fruit-img-area">
            <img src="work_img/strawberry.jpg" alt="strawberry" class="fruit-img">
          </div>
          <div class="fruit-content strawberry-content">
            <h3 class="fruit-name">イチゴ</h3>
            <p class="sub-title">効能</p>
            <p class="fruit-paragraph">豊富なビタミンCには美容効果がある</p>
            <p class="fruit-paragraph">貧血予防になる葉酸を含む</p>
            <p class="fruit-paragraph">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</p>
            <br>
            <p class="sub-title-choice">良いイチゴの選び方</p>
            <p class="fruit-paragraph">ヘタがピンとしている</p>
            <p class="fruit-paragraph">果実の先端まで赤い</p>
            <p class="fruit-paragraph">甘い香りがする</p>
          </div>
        </div>
      </div> 
      <div class="fruit-btn-area">
        <div class="fruit-btn">
          <div class="buttons" id="orange-btn"></div>
        </div>
        <div class="fruit-btn">
          <div class="buttons" id="grape-btn"></div>
        </div>
        <div class="fruit-btn">
          <div class="buttons" id="strawberry-btn"></div>
        </div>
      </div>
        <h2 id="form-jump" class="jumped-title-form">お問い合わせ</h2>
      <!-- <form method="post" action="work.php"> -->
      <form method="post" action="confirm.php">
        <div class="form-area">
          <label for="name" class="form-name">お名前</label>
          <div class="input-area">
            <input type="text" name="name" id="name" required maxlength="30" class="input-name">
            <span class="error-messages"><?php echo $_SESSION["error_$field"]?></span>
          </div>
        </div>
        <div class="form-area">
          <label for="age" class="form-name">ご年齢</label>
          <div class="input-area">
            <select name="age" id="age" class="input-age">
              <?php
              $ages = ["20歳未満", "20~29歳", "30~39歳", "40~49歳", "50~59歳", "60~69歳", "70歳以上"];
              for ($i=0; $i<count($ages); $i++){
                echo '<option value="', $ages[$i], '">', $ages[$i], '</option>';
              }
              ?>
            </select>
            <span class="error-messages"><?php echo $_SESSION["error_$field"]; ?></span>
          </div>
         </div>
         <div class="form-area">
          <div class="form-name">性別</div>
          <div class="input-area input-gender">
            <div class="input-gender">
              <label><input type="radio" name="gender" id="gender-male" value="male" checked>男性</label>
            </div>
            <div class="input-gender">
              <label><input type="radio" name="gender" id="gender-female" value="female">女性</label>
            </div>
            <span class="error-messages"><?php echo $_SESSION["error_$field"];?></span>
          </div>
         </div>
         <div class="form-area">
          <div class="form-name">お問い合わせ内容</div>
          <div class="input-area">
            <textarea name="content" id="content" required maxlength="1000" class="input-textarea"></textarea>
            <span class="error-messages"><?php echo $_SESSION["error_$field"]; ?></span>
          </div>
          </div>
         <div class="form-area">
          <div class="form-name">ご要望</div>
          <div class="input-area" >
            <textarea name="request" id="request" maxlength="1000" class="input-textarea"></textarea>
          </div>
         </div>
         <span><p class="checkbox"><input type="checkbox" name="content-open" id="content-open" >問い合わせ内容を公開する</p>
         <br>
         <div class="form-submit-area">
          <p class="form-submit-content">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
          <input type="submit" value="送信" class="form-submit">
         </div>
         <br>
      </form>
      <footer>
        2022 ©Carecon
      </footer>
      <script src="work.js"></script>
  </body>
</html>