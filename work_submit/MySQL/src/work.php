<?php
session_start();

$errors = $_SESSION['errors'] ?? [];
$form = $_SESSION['form'] ?? [];

unset($_SESSION['errors'], $_SESSION['form']);


$kind = [];
$kind[1] = '20歳未満';
$kind[2] = '20~29歳';
$kind[3] = '30~39歳';
$kind[4] = '40~49歳';
$kind[5] = '50~59歳';
$kind[6] = '60~69歳';
$kind[7] = '70歳以上';
?>
<!DOCTYPE html>
 <html>
    <head>
        <meta charset="utf-8">
        <title>株式会社LWF</title>
        <link rel="stylesheet" href="work.css">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>
    <body>
     <div id="main">    
        <nav id="nav_top">
            <div class="company_box">
              <h4 class="company_name">株式会社LWF</h4>
            </div>
            <div class="inner_nav">
              <ul id="menu_list">
                <li class="menu_link">
                    <a href="#life_title" class="link_box">果物のある生活</a>
                </li>
                <li class="menu_link">
                    <a href="#refer_title" class="link_box">果物紹介</a>
                </li>
                <li class="menu_link">
                    <a href="#inquiry_link" class="link_box">お問い合わせ</a>
                </li>
                <li class="menu_link">
                    <a href="contact_body_list.php" class="link_box">お問い合わせ一覧</a>
                </li>
              </ul>
            </div>
        </nav>
        <div id="nav_open">
            <input id="nav-input" type="checkbox" class="nav_unshown">
            <label id="label_box" for="nav-input">
                <span> 
                </span>
            </label>
            <label class="nav_unshown" id="nav_close" for="nav-input">
            </label>
              <div id="nav_minbox">
                <ul class="link_collection">
                    <li class="li_navbox">
                        <a href="#life_title" class="li_navminbox">
                            果物のある生活
                        </a>
                    </li>
                    <li class="li_navbox">
                        <a href="#refer_title" class="li_navminbox">
                            果物紹介
                        </a>
                    </li>
                    <li class="li_navbox">
                        <a href="#inquiry_link" class="li_navminbox">
                            お問い合わせ
                        </a>
                    </li>
                </ul>
              </div>
        </div>
        <div class="title_box">
           <div class="img_box">
             <p class="top_title top_title_after">果物のある生活を</p>
           </div>
        </div>
        <h2 id="life_title" class="sub_title">果物のある生活</h3>
        <div id="life_main">
          <div class="life_top">
            <div class="health_box">
             <h2 class="health_text">健康</h2>
            </div>
            <div class="life_memobox">
             <h3 class="health_sub_title">健康的な生活の助けに</h3>
             <p class="life_memo scroll-trigger">いつの時代も、健康の悩みは尽きないものです。</p>
             <p class="life_memo scroll-trigger">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
             <p class="life_memo scroll-trigger">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
             <p class="life_memo scroll-trigger">認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>などが挙げればきりがないほどです。</p>
            </div>
          </div>
          <div class="life_top_center">
            <div class="beauty_box">
             <h2 class="beauty_text">美容</h2>
            </div>
            <div class="life_memobox">
             <h3 class="beauty_sub_title">内側からキレイに</h3>
             <p class="life_memo scroll-trigger">果物には美容効果もあります。</p>
             <p class="life_memo scroll-trigger">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
             <p class="life_memo scroll-trigger">ビタミンＣたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
             <p class="life_memo scroll-trigger">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
             <p class="life_memo scroll-trigger">色々な果物を調べてみるのも楽しめるかもしれません。</p>
            </div>
          </div>
          <div class="life_top">
            <div class="gift_box">
             <h2 class="gift_text">贈品</h2>
            </div>
            <div class="life_memobox">
             <h3 class="gift_sub_title">友達から大切な人まで</h3>
             <p class="life_memo scroll-trigger">最近果物は食べましたか？</p>
             <p class="life_memo scroll-trigger">お祝い事や自分へのご褒美以外に、果物を食べる機会あまりないと思います。</p>
             <p class="life_memo scroll-trigger">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
             <p class="life_memo scroll-trigger">そんな果物を、あなたは友人や大切な人に贈ってみてはいかがですか。</p>
             <p class="life_memo scroll-trigger">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
            </div>
          </div>
        </div>
        <h2 id="refer_title">果物紹介</h2>
        <div id="fruits_box">
         <div class="content" id="fruits_box1">
          <div class="fruits_imgbox">
           <img class="fruits_img" src="orange.jpg">
          </div>
          <div class="orenge_text">
            <h2 class="fruits_title">オレンジ</h2>
            <h4 class="fruits_mintitle">効能</h4>
            <ul class="ul_box">
             <li class="text_box">豊富なビタミンCには美容効果がある</li>
             <li class="text_box">ビタミンの１種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
             <li class="text_box">抗酸化作用のあるβSカロテンを多く含み、がん予防効果がある</li>
            </ul>
            <h4 class="fruits_mintitle">良いオレンジの選び方</h4>
            <ul class="ul_box">
             <li class="text_box">濃いオレンジ色でツヤがある</li>
             <li class="text_box">持つと重量感がある</li>
             <li class="text_box">皮が薄めでなめらか</li>
            </ul>
          </div> 
         </div>
         <div class="content" id="fruits_box2">
          <div class="fruits_imgbox">
           <img class="fruits_img" src="grape.jpg">
          </div>
          <div class="grapes_text">
            <h2 class="fruits_title">ブドウ</h2>
            <h4 class="fruits_mintitle">効能</h4>
            <ul class="ul_box">
             <li class="text_box">眼精疲労に効果があるアントシアンを多く含む</li>
             <li class="text_box">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
             <li class="text_box">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
            </ul>
            <h3 class="fruits_mintitle">良いブドウの選び方</h3>
            <ul class="ul_box">
             <li class="text_box">軸がきれいな緑色をしている<li>
             <li class="text_box">皮にブルーム(白い粉)がついている<li>
             <li class="text_box">ハリがある</li>
            </ul>
          </div>
         </div>
         <div class="content" id="fruits_box3">
          <div class="fruits_imgbox">
            <img class="fruits_img" src="strawberry.jpg">
          </div>
          <div class="strawberry_text">
            <h2 class="fruits_title">イチゴ</h2>
            <h4 class="fruits_mintitle">効能</h4>
            <ul class="ul_box">
             <li class="text_box">豊富なビタミンCには美容効果がある</li>
             <li class="text_box">貧血予防になる葉酸を含む</li>
             <li class="text_box">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
            </ul>
            <h4 class="fruits_mintitle">良いイチゴの選び方</h4>
            <ul class="ul_box">
             <li class="text_box">ヘタがピンとしている</li>
             <li class="text_box">果実の先端まで赤い</li>
             <li class="text_box">甘い香りがする</li>
            </ul>
          </div>
         </div>   
        </div>
        <div class="button_box">    
            <div class="box_button">
                <button class="button_1 orenge_button" data-target="fruits_box1">
                </button>
            </div>
            <div class="box_button">
                <button class="button_1 grapes_button" data-target="fruits_box2">
                </button>
            </div>
            <div class="box_button">
                <button class="button_1 strawberry_button" data-target="fruits_box3">
                </button>
            </div>
        </div>
        <h2 id="inquiry_link">お問い合わせ</h2>
        <div class="inquiry">
          <form class="main_form" method="post" action="confirm.php">
            <div class="question_min_box">
                <div class="form_row">
                  <div class="form_item">
                    <strong class="form_item_text">
                        お名前
                    </strong>
                  </div>
                  <div class="form_content">
                    <input class="form_input" type="text" name="name" value="<?= htmlspecialchars($form['name'] ?? '', ENT_QUOTES) ?>" required maxlength="30">
                    <?php if (isset($errors['name'])): ?>
                      <p class="error">
                        <?= $errors['name'] ?>
                      </p>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="form_row">
                  <div class="form_item">
                    <strong class="form_item_text">
                        ご年齢
                    </strong>
                  </div>
                  <div class="form_content">
                        <select type="select" name="age" class="select_age">
                          <?php foreach($kind as $i => $v){ ?>   
                            <option value="<?= $i; ?>"
                             <?php if (!empty($form['age']) && $form['age'] == $i) echo 'selected'; ?>>
                             <?php echo htmlspecialchars($v, ENT_QUOTES); ?>
                            </option>
                          <?php } ?>
                        </select>
                        <?php if (isset($errors['age'])): ?>
                          <p class="error">
                            <?= $errors['age']; ?>
                          </p>
                        <?php endif; ?>
                  </div>
                </div>
                <div class="form_row">
                  <div class="form_item">
                    <strong class="form_item_text">
                        性別
                    </strong>
                  </div>
                  <div class="form_content">
                    <div>
                        <input class="male" type="radio" name="gender" value="男性" <?= (isset($form['gender']) && $form['gender'] === '男性') ? 'checked' : '' ?> required>
                        <label class="gender_male" for="radio1">
                            男性
                        </label>
                    </div>
                    <div>
                        <input class="famale" type="radio" name="gender" value="女性" <?= (isset($form['gender']) && $form['gender'] === '女性') ? 'checked' : '' ?> required>
                        <label class="gender_famale" for="radio2">
                            女性
                        </label>
                    </div>
                    <?php if (isset($errors['gender'])): ?>
                      <p class="error">
                        <?= $errors['gender']; ?>
                      </p>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="form_row_last">
                  <div class="form_item">
                    <strong class="form_item_text">
                        お問い合わせ内容                  
                    </strong>
                  </div>
                  <div class="form_content">
                    <textarea name="question" class="form_textarea" required maxlength="1000"><?= htmlspecialchars($form['question'] ?? '', ENT_QUOTES) ?></textarea>
                    <?php if (isset($errors['question'])): ?>
                    <p class="error">
                      <?= $errors['question']; ?>
                    </p>
                    <?php endif; ?>  
                  </div>
                </div>
                <div class="form_row form_row_last2">
                  <div class="form_item">
                    <strong class="form_item_text">
                      ご要望
                    </strong>
                  </div>
                  <div class="form_content">
                    <textarea class="form_textarea" name="request" maxlength="1000"><?= htmlspecialchars($form['request'] ?? '', ENT_QUOTES) ?></textarea>
                    <?php if(isset($errors['request'])): ?>
                    <p class="error">
                      <?= $errors['request']; ?>
                    </p>
                    <?php endif; ?>
                  </div>    
                </div>
                <div class="public_box">
                  <input type="hidden" name="display_flg" value="0">
                  <div class="public_text_box">
                    <input class="check_box" type="checkbox" name="display_flg" value="1"
                      <?php if (!empty($form['display_flg'])) echo 'checked'; ?>>
                    <p class="checktext">お問い合わせ内容を公開する</p>
                  </div>
                </div>
            </div>
             <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <input class="form_button" type="submit" name="bth_confirm" value="送信">
            </div>
          </form>
        </div>
        <div class="footer_box">
          <p class="footer_text">2022 ©Carecon</p>
        </div>
     </div>
     <script src="work.js"></script>
    </body>
</html>
