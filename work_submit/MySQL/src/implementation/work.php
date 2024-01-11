<?php
// セッションの利用を開始
session_start();

// セッションからエラーメッセージを取得（エラーメッセージが存在しない場合は空の配列）
$errors = $_SESSION["errors"] ?? [];

// 取得したエラーメッセージをセッションから削除
unset($_SESSION["errors"]);

// 年齢データの配列
$age_array = [
  "1" => "20歳未満",
  "2" => "20~29歳",
  "3" => "30~39歳",
  "4" => "40~49歳",
  "5" => "50~59歳",
  "6" => "60~69歳",
  "7" => "70歳以上"
];

?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>株式会社LWF</title>
  <link rel="stylesheet" href="work.css">
</head>
<body>
  <!----- グローバルナビゲーション ----->
  <nav id="global_nav">
    <div class="logo">
      <p class="company_text">株式会社LWF</p>
    </div>
    <div class="grobal_nav">
      <ul class="link_list">
        <li class="grobal_link">
          <a href="#company_link" class="grobal_anchor">果物のある生活</a>
        </li>
        <li class="grobal_link">
          <a href="#introduction_link" class="grobal_anchor">果物紹介</a>
        </li>
        <li class="grobal_link">
          <a href="#inquiry_link" class="grobal_anchor">お問い合わせ</a>
        </li>
        <li class="grobal_link">
          <a href="inquiry_list.php" class="grobal_anchor">お問い合わせ一覧</a>
        </li>
      </ul>
    </div>
  </nav>
  <!----- ハンバーガーメニュー ----->
  <div id="nav-drawer">
    <input id="input_nav" type="checkbox" class="none_nav">
    <label id="open_nav" for="input_nav">
      <span>
      </span>
    </label>
    <label class="none_nav" id="close_nav" for="input_nav">
    </label>
    <div id="nav-content">
      <ul class="link_list">
        <li class="grobal_link">
          <a href="#company_link" class="grobal_anchor">果物のある生活</a>
        </li>
        <li class="grobal_link">
          <a href="#introduction_link" class="grobal_anchor">果物紹介</a>
        </li>
        <li class="grobal_link">
          <a href="#inquiry_link" class="grobal_anchor">お問い合わせ</a>
        </li>
      </ul>
    </div>
  </div>
  <!----- メインコンテンツ ----->
  <div id="main">
    <div class="top_area">
      <div class="text_box">
        <p class="top_text top_text_fade">果物のある生活を</p>
      </div>
    </div>
    <!----- セクション 始まり----->
    <h2 id="company_link" class="sub_title">果物のある生活</h2>
    <div class="content_first">
      <!----- 健康 ----->
      <div class="content_child">
        <div class="title_bg bg_color_first">
          <h2 class="circle_text">健康</h2>
        </div>
        <div>
          <h3 class="content_h3">健康的な生活の助けに</h3>
          <div class="indication_area" id="target">
            <p class="content_text_br">いつの時代も、健康の悩みは尽きないものです。</p>
            <p class="content_text_br">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
            <p class="content_text_br">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
            <p class="content_text_br">認知機能を向上させる
              <strong>プラム</strong>、がんを抑える
              <strong>柑橘類</strong>、胃腸の不快感を和らげる
              <strong>キウイ</strong>など挙げればきりがないほどです。</p>
          </div>
        </div>
      </div>
      <!----- 美容 ----->
      <div class="content_child">
        <div class="title_bg bg_color_second">
          <h2 class="circle_text">美容</h2>
        </div>
        <div>
          <h3 class="content_h3">内側からキレイに</h3>
          <div class="indication_area">
            <p class="content_text_br">果物には美容効果もあります。</p>
            <p class="content_text_br">酸化はシミ・シワ・たるみの原因になりますが、
              <strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
            <p class="content_text_br">ビタミンCたっぷりの
              <strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
            <p class="content_text_br">知る人ぞ知る
              <strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
            <p class="content_text_br">色々な果物を調べてみるのも楽しめるかもしれません。</p>
          </div>
        </div>
      </div>
      <!----- 贈品 ----->
      <div class="content_child">
        <div class="title_bg bg_color_third">
          <h2 class="circle_text">贈品</h2>
        </div>
        <div>
          <h3 class="content_h3">友達から大切な人まで</h3>
          <div class="indication_area">
            <p class="content_text_br">最近果物を食べましたか？</p>
            <p class="content_text_br">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
            <p class="content_text_br">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
            <p class="content_text_br">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
            <p class="content_text_br">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
          </div>
        </div>
      </div>
    </div>
    <!----- 紹介エリア 始まり ----->
    <h2 id="introduction_link" class="sub_title">果物紹介</h2>
    <div class="introduction_area">
      <!----- オレンジ ----->
      <div id="box-orange" class="slider_div">
        <div class="img_div">
          <img class="img" src="./img/orange.jpg">
        </div>
        <div class="slider_content slider_content_first">
          <h3 class="content_title">オレンジ</h3>
          <h4 class="content_sub-title">効能</h4>
          <ul class="content_ul">
            <li class="text_br">豊富なビタミンCには美容効果がある</li>
            <li class="text_br">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
            <li class="text_br">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
          </ul>
          <h4 class="content_sub-title">良いオレンジの選び方</h4>
          <ul class="content_ul">
            <li class="text_br">濃いオレンジ色でツヤがある</li>
            <li class="text_br">持つと重量感がある</li>
            <li class="text_br">皮が薄めでなめらか</li>
          </ul>
        </div>
      </div>
      <!----- グレープ ----->
      <div id="box-grape" class="slider_div slider_div_hide">
        <div class="img_div">
          <img class="img" src="./img/grape.jpg">
        </div>
        <div class="slider_content slider_content_second">
          <h3 class="content_title">ブドウ</h3>
          <h4 class="content_sub-title">効能</h4>
          <ul class="content_ul">
            <li class="text_br">眼精疲労に効果があるアントシアンを多く含む</li>
            <li class="text_br">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
            <li class="text_br">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
          </ul>
          <h4 class="content_sub-title">良いブドウの選び方</h4>
          <ul class="content_ul">
            <li class="text_br">軸がきれいな緑色をしている</li>
            <li class="text_br">皮にブルーム(白い粉)がついている</li>
            <li class="text_br">ハリがある</li>
          </ul>
        </div>
      </div>
      <!----- ストロベリー ----->
      <div id="box-strawberry" class="slider_div slider_div_hide">
        <div class="img_div">
          <img class="img" src="./img/strawberry.jpg">
        </div>
        <div class="slider_content slider_content_third">
          <h3 class="content_title">イチゴ</h3>
          <h4 class="content_sub-title">効能</h4>
          <ul class="content_ul">
            <li class="text_br">豊富なビタミンCには美容効果がある</li>
            <li class="text_br">貧血予防になる葉酸を含む</li>
            <li class="text_br">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
          </ul>
          <h4 class="content_sub-title">良いイチゴの選び方</h4>
          <ul class="content_ul">
            <li class="text_br">ヘタがピンとしている</li>
            <li class="text_br">果実の先端まで赤い</li>
            <li class="text_br">甘い香りがする</li>
          </ul>
        </div>
      </div>
    </div>
    <!----- 紹介エリア 終わり ----->
    <!----- 切り替えエリア ----->
    <div class="select_area">
      <div class="button_box">
        <div id="orange" class="change_button select_orange">
        </div>
      </div>
      <div class="button_box">
        <div id="grape" class="change_button select_grape">
        </div>
      </div>
      <div class="button_box">
        <div id="strawberry" class="change_button select_strawberry">
        </div>
      </div>
    </div>
    <!----- フォームエリア ----->
    <h2 id="inquiry_link" class="sub_title">お問い合わせ</h2>
    <div class="inquiry">
    <form id="form" action="confirm.php" method="POST">
      <div class="form_contents">
        <!----- 名前 ----->
        <div class="form_h">
          <div class="form_item">
            <strong class="form_item_text">お名前</strong> 
          </div>
          <div class="form_content">
            <input class="form_input" type="text" name="name" required max_length="30">
            <div class="error_message">
              <?php 
                echo isset($errors["name"]) ? $errors["name"] : null; 
              ?>
              <?php 
                echo isset($errors["name_length"]) ? $errors["name_length"] : null; 
              ?>
            </div>
          </div>
        </div>
        <!----- 年齢 ----->
        <div class="form_h">
          <div class="form_item">
            <strong class="form_item_text">ご年齢</strong> 
          </div>
          <div class="form_content"> 
            <select class="form_select" name="age" required>
                <?php
                    foreach ($age_array as $key => $value){ 
                        echo "<option value = $key>$value</option>";
                    }
                ?>
            </select>
            <div class="error_message">
              <?php 
                echo isset($errors["age"]) ? $errors["age"] : null; 
              ?>
            </div>
          </div>
        </div>
        <!----- 性別 ----->
        <div class="form_h">
          <div class="form_item"> 
            <strong class="form_item_text">性別</strong> 
          </div>
          <div class="form_content"> 
            <input type="radio" id="select_radio1" name="gender" value="1" checked required> 
            <label for="select_radio1">男性</label> <br> 
            <input type="radio" id="select_radio2" name="gender" value="2" required> 
            <label for="select_radio2">女性</label>
            <div class="error_message">
              <?php 
                echo isset($errors["gender"]) ? $errors["gender"] : null; 
              ?>
            </div>
          </div>
        </div>
        <!----- 問い合わせ ----->
        <div class="form_h">
          <div class="form_item"> 
            <strong class="form_item_text">お問い合わせ内容</strong> 
          </div>
          <div class="form_content"> 
            <textarea class="form_textarea" name="question" required max_length="1000"></textarea>
            <div class="error_message">
              <?php 
                echo isset($errors["question_length"]) ? $errors["question_length"] : null; 
              ?>
            </div>
          </div>
        </div>
        <!----- 要望 ----->
        <div class="form_h">
          <div class="form_item"> 
            <strong class="form_item_text">ご要望</strong> 
          </div>
          <div class="form_content"> 
            <textarea class="form_textarea" name="request" required max_length="1000"></textarea>
            <div class="error_message">
              <?php 
                echo isset($errors["request_length"]) ? $errors["request_length"] : null; 
              ?>
            </div>
          </div>
        </div>
      </div>
      <div class="checkbox_area">
          <input type="hidden" name="display_flg" value="0">
          <div class="checkbox_item">
          <input type="checkbox" name="display_flg" value="1">        
            <p class="checkbox_text">問い合わせ内容を公開する</p>
          </div>
      </div>
      <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
      <div class="button_div"> <input name="submitButton" class="form_button" type="submit" value="送信"> </div>
    </form>
    </div>
    <footer>
      <p class="footer_copyright">2023 ©Carecon</p>
    </footer>
  </div>
  <!----- JS読み込み ----->
  <script src="work.js"></script>
</body>
</html>