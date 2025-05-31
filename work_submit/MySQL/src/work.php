<?php
session_start();

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

$_SESSION['errors'] = [];
$_SESSION['old'] = [];

?>
<html>
  <head>
    <title>株式会社LWF</title>
    <link rel="stylesheet" href="work.css">
    <meta name="viewport" content="width=device-width,initial-scale=1,minimum-scale=1.0">
  </head>
  <body>
    <nav id="top_section">
      <div class="logo_div">
        <p class="office_name">株式会社LWF</p>
      </div>  
      <div class="section">
        <ul class="section_name">
          <li class="top_3">
            <a href=#title_1 class="link_3">果物のある生活</a>
          </li>
          <li class="top_3">
            <a href=#3_fruit class="link_3">果物紹介</a>
          </li>
          <li class="top_3">
            <a href=#form_id class="link_3">お問い合わせ</a>
          </li>
          <li class="top_3">
            <a href=question_list.php class="link_3">お問い合わせ一覧</a>
        </ul>
      </div>
    </nav>
     
     <!-- ハンバーガーメニュー部分 -->
    <class id="nav">
      <!-- ハンバーガーメニューの表示・非表示を切り替えるチェックボックス -->
      <input id="drawer_input" class="drawer_hidden" type="checkbox">
      <!-- ハンバーガーアイコン -->
      <label for="drawer_input" class="drawer_open"><span></span></label>
      <label for="drawer_input" class="drawer_close" class="unshow"></label>
      <!-- メニュー -->
      <div class="hamburger_menu">
        <ul class="menu_3">
          <li class="menu">
            <a href=#title_1 class="menu_link_3">果物のある生活</a>
          </li>
          <li class="menu">
            <a href=#3_fruit class="menu_link_3">果物紹介</a>
          </li>
          <li class="menu">
            <a href=#form_id class="menu_link_3">お問い合わせ</a>
          </li>
        </ul>
      </div>
    </class>
    
    
    <div id="main">
      <div class="fruits_photo">
        <div class="name_plate">
          <p class="photo_in_name opacity_before">果物のある生活を</p>
        </div>
      </div>

      <h2 id="title_1" class="title">果物のある生活</h2>

      <div class="section_1">
        <div class="child">
          <div class="circle helth_circle opacity_before">
            <h2 class="helth_name">健康</h2>
          </div>
          <div class="content helth_content">
            <h3 class="in_title helth_title">健康的な生活の助けに</h3>
            <p class="contents">いつの時代も、健康の悩みは尽きないものです。</p>
            <p class="contents">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
            <p class="contents">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
            <p class="contents">認知機能を向上させる
              <strong>プラム</strong>
            、がんを抑える
              <strong>柑橘類</strong>
            、イチョウの不快感を和らげる
              <strong>キウイ</strong>
            など挙げればきりがないほどです。</p>
          </div>
        </div>

        <div class="child center-child">
          <div class="circle beauty_circre opacity_before">
            <h2 class="beauty_name">美容</h2>
          </div>
          <div class="content beauty_content">
            <h3 class="in_title beauty_title">内側からキレイに</h3>
            <p class="contents">果物には美容効果もあります。</p>
            <p class="contents">酸化はシミ・シワ・たるみの原因にもなりますが、
              <strong>ぶどう</strong>
            に含まれるアントシアニンは体の酸化を防ぎます。</p>
            <p class="contents">ビタミンCたっぷりの
              <strong>柿</strong>
            は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
            <p class="contents">知る人ぞ知る
              <strong>カムカム</strong>
            には、美白効果があるエラグ酸が含まれています。</p>
            <p class="contents">色々な果物を調べてみるのも楽しめるかもしれません。</p>
          </div>
        </div>

        <div class="child">
          <div class="circle present_circle opacity_before">
            <h2 class="present_name">贈品</h2>
          </div>
          <div class="content present_content">
            <h3 class="in_title present_title">友達から大切な人まで</h3>
            <p class="contents">最近果物を食べましたか？</p>
            <p class="contents">お祝い事や自分へのご褒美に、果物を食べる機会はあまりないと思います。</p>
            <p class="contents">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
            <p class="contents">そんな果物を、あなたの友人や大切な人に送ってみてはいかがですか。</p>
            <p class="contents">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
          </div>
        </div>
      </div>

      <h2 id="3_fruit" class="title">果物紹介</h2>

      <div class="section_2">
        <div class="fruit_presentation orange_photo">
          <div class="photo_presentation">
            <img class="img orange_img" src="/img/orange.jpg">
          </div>
          <div class="presentation_box orange_box">
            <h3 class="fruit_name">オレンジ</h3>
            <h4 class="little_title">効能</h4>
            <ul class="ul_effect_content">
              <li class="li_effect_content">豊富なビタミンCには美容効果がある</li>
              <li class="li_effect_content">ビタミンの1種であるヘスペリジンは血流の流れを良くし、むくみを抑え代謝を良くする</li>
              <li class="li_effect_content">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
            </ul>
            <h4 class="little_title">良いオレンジの選び方</h4>
            <ul class="ul_effect_content">  
              <li class="li_effect_content">濃いオレンジ色でツヤがある</li>
              <li class="li_effect_content">持つと重量感がある</li>
              <li class="li_effect_content">皮が薄めでなめらか</li>
            </ul>
          </div>
        </div>
      
        <div class="fruit_presentation grape_photo ">
          <div class="photo_presentation">
            <img class="img grape_img" src="/img/grape.jpg">
          </div>
          <div class="presentation_box grape_box">
            <h3 class="fruit_name">ブドウ</h3>
            <h4 class="little_title">効能</h4>
            <ul class="ul_effect_content">
              <li class="li_effect_content"> 眼精疲労に効果があるアントシアンを多く含む</li>
              <li class="li_effect_content">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
              <li class="li_effect_content">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
            </ul>
            <h4 class="little_title">良いブドウの選び方</h4>
            <ul class="ul_effect_content">
              <li class="li_effect_content">軸がきれいな緑色をしている</li>
              <li class="li_effect_content">皮にブルーム(白い粉)がついている</li>
              <li class="li_effect_content">ハリがある</li>
            </ul>
          </div>
        </div>
        
        <div class="fruit_presentation starawberry_photo ">
          <div class="photo_presentation">
            <img class="img strawberry_img" src="/img/strawberry.jpg">
          </div>
          <div class="presentation_box strawberry_box">
            <h3 class="fruit_name">イチゴ</h3>
            <h4 class="little_title">効能</h4>
            <ul class="ul_effect_content">
              <li class="li_effect_content">豊富なビタミンCには美容効果がある</li>
              <li class="li_effect_content">貧血予防になる葉酸を含む</li>
              <li class="li_effect_content">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
            </ul>
            <h4 class="little_title">良いイチゴの選び方</h4>
            <ul class="ul_effect_content">
              <li class="li_effect_content">ヘタがピンとしている</li>
              <li class="li_effect_content">果実の先端まで赤い</li>
              <li class="li_effect_content">甘い香りがする</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="three_circle">
        <div class="little_circle">
          <div class="select_circle orange_circle"></div>
        </div>
        <div class="littli_circle">
          <div class="select_circle grape_circle"></div>
        </div>
        <div class="little_circle">
          <div class="select_circle strawberry_circle"></div>
        </div>
      </div>
        
      <h2 id="form_id" class="title">お問い合わせ</h2>
      <div class="last_section">
        <form id="main_form" method="post" action="confirm.php">
          <input type="hidden" name="token" value="work.php.form">
          <div class="form_box">
            <div class="form_little_box"> 
              <div class="form_left_title">
                <strong class="left_box_name">お名前</strong>
              </div>
              <div class="right_box">
                <input class="form_input" type="text" name="name" required maxlength="30" >
                <?php if (!empty($errors['name'])): ?>
                  <div class="warning">
                    <?= htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <div class="form_little_box">
              <div class="form_left_title">
                <strong class="left_box_name">ご年齢</strong>
              </div>
              <div class="right_box">
                <select class="form_input age_select" type ="select" name ="age" required>
                  <option value="1">20歳未満</option>
                  <option value="2">20~29歳</option>
                  <option value="3">30~39歳</option>
                  <option value="4">40~49歳</option>
                  <option value="5">50~59歳</option>
                  <option value="6">60~69歳</option>
                  <option value="7">70歳以上</option>
                </select>
                <?php if (!empty($errors['age'])): ?>
                  <div class="warning"><?= htmlspecialchars($errors['age'], ENT_QUOTES, 'UTF-8') ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <div class="form_little_box">
              <div class="form_left_title">
                <strong class="left_box_name">性別</strong>
              </div>
              <div class="right_box">
                <div>
                  <input id="male" type="radio" name="gender" value="1" required><label for="male">男性</label>
                </div>
                <div>
                  <input id="female" type="radio" name="gender" value="2" required><label for="female">女性</label>
                </div>
                <?php if (!empty($errors['gender'])): ?>
                  <div class="warning"><?= htmlspecialchars($errors['gender'], ENT_QUOTES, 'UTF-8') ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
            <div class="form_little_box">
              <div class="form_left_title">
                <strong class="left_box_name">お問い合わせ内容</strong>
              </div>
              <div class="right_box">
                <textarea class="form_in" type="text" name="question" required maxlength="1000"></textarea>
                <?php if (!empty($errors['question'])): ?>
                  <div class="warning"><?= htmlspecialchars($errors['question'], ENT_QUOTES, 'UTF-8') ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
            <div class="form_little_box">
              <div class="form_left_title left_bottom">
                <strong class="left_box_name">ご要望</strong>
              </div>
              <div class="right_box right_bottom">
                <textarea class="form_in" type="text" name="request" required maxlength="1000"></textarea>
                <?php if (!empty($errors['request'])): ?>
                  <div class="warning"><?= htmlspecialchars($errors['request'], ENT_QUOTES, 'UTF-8') ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <div class="see_box">
            <div class="see_box_in">
              <input type="hidden" name="display_flg" value="0">
              <input type="checkbox" name="display_flg" value="1">
              <p class="message_see">問い合わせ内容を公開する</p>
            </div>
          </div>
          <p class="last_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
          <div class="button">
            <input class="form_button" type="submit" value="送信">
          </div>
        </form>
      </div>
      <footer>
        <p class="footer_text">2022 ©Carecon</p>
      </footer>
    </div>
    <script src="work.js"></script>
  </body>
</html>