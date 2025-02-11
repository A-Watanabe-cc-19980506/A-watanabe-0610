<?php
session_start();
?>
<html>
    <head>
        <title>株式会社LWF</title>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/work.css">
    </head>
    <body>
        <!-- デフォルト -->
        <header class="fruit_head">
            <div class="list_head">
                <p class="text_head">
                    株式会社LWF
                </p>
            </div>
            <div class="list_three">
                <ul class="list_change">
                    <li class="list_pack"><a href="#jump_1">果物のある生活</a></li>
                    <li class="list_pack"><a href="#jump_2">果物紹介</a></li>
                    <li class="list_pack"><a href="#jump_3">お問い合わせ</a></li>
                </ul>
            </div>
        </header>
        <!-- ハンバーガー　-->
        <div class="fruit_hamburger">
            <input id="button_hamburger" type="checkbox" class="un_shown">
            <label id="open_hamburger" for="button_hamburger">
                <img src="img\bars_24.png" alt="ハンバーガーメニュー" id="img_burger">
            </label>
            <label id="close_hamburger" class="un_shown" for="button_hamburger"></label>
            <div id="hamburger_three">
                <ul class="list_change">
                    <li class="list_pack">
                        <a href="#jump_1" class="list_anchor1">果物のある生活</a>
                    </li>
                    <li class="list_pack">
                        <a href="#jump_2" class="list_anchor2">果物紹介</a>
                    </li>
                    <li class="list_pack">
                        <a href="#jump_3" class="list_anchor3">お問い合わせ</a>
                    </li>
                </ul>
            </div>
        </div>
        <main>
            <div class="img_fruit">
                <div class="img_text">
                    <p class="moji_fruit" id="floatText">果物のある生活を</p>
                </div>
            </div>
            <div id="jump_1">
                <h2 class="h2_center">果物のある生活</h2>
            </div>
            <div class="syokai">
                <div class="syokai_waku">
                    <div class="color_maru" id="kenkou_col">
                        <p class="color_maru_text">健康</p>
                    </div>
                    <div class="syokai_text">
                        <h3 class="syokai_item">健康的な生活の助けに</h3>
                        <p class="syokai_content">いつの時代も、健康の悩みは尽きないものです。</p>
                        <p class="syokai_content">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                        <p class="syokai_content">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p class="syokai_content">認知機能を向上させる<b>プラム</b>、がんを抑える<b>柑橘類</b>、胃腸の不快感を和らげる<b>キウイ</b>など挙げればきりがないほどです。</p>
                    </div>
                </div>
                <div class="syokai_waku">
                    <div class="color_maru" id="biyo_col">
                        <p class="color_maru_text">美容</p>
                    </div>
                    <div class="syokai_text">
                        <h3 class="syokai_item">内側からキレイに</h3>
                        <p class="syokai_content">果物には美容効果もあります。</p>
                        <p class="syokai_content">酸化はシミ・シワ・たるみの原因になりますが、<b>ぶどう</b>に含まれるアントシアンは体の酸化を防ぎます。</p>
                        <p class="syokai_content">ビタミンCたっぷりの<b>柿</b>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                        <p class="syokai_content">知る人ぞ知る<b>カムカム</b>には、美白効果があるエラグ酸が含まれています。</p>
                        <p class="syokai_content">色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
                <div class="syokai_waku">
                    <div class="color_maru" id="kohin_col">
                        <p class="color_maru_text">贈品</p>
                    </div>
                    <div class="syokai_text">
                        <h3 class="syokai_item">友達から大切な人まで</h3>
                        <p class="syokai_content">最近果物を食べましたか？</p>
                        <p class="syokai_content">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                        <p class="syokai_content">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                        <p class="syokai_content">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                        <p class="syokai_content">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                    </div>    
                </div>
            </div>
            <div>
                <div>
                    <h2 id="jump_2"class="h2_center">果物紹介</h2>
                </div>
                <div class="fruit_orange">
                    <div class="fruit_flex">
                        <div class="fruit_img">
                            <img class="fruit_image" src="img\orange.jpg" alt="オレンジの画像">
                        </div>
                        <div class="fruit_text">
                            <h3 class="fruit_h3">オレンジ</h3>
                            <h4 class="fruit_h4">効能</h4>
                            <div class="fruit_content">
                                <p class="fruit_p">豊富なビタミンCには美容効果がある</p>
                                <p class="fruit_p">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</p>
                                <p class="fruit_p">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</p>
                            </div>
                            <h4 class="fruit_h4">良いオレンジの選び方</h4>
                            <div class="fruit_content">
                                <p class="fruit_p">濃いオレンジ色でツヤがある</p>
                                <p class="fruit_p">持つと重量感がある</p>
                                <p class="fruit_p">皮が薄めでなめらか</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="fruit_grape hidden">
                    <div class="fruit_flex">
                        <div class="fruit_img">
                            <img class="fruit_image" src="img\grape.jpg" alt="グレープの画像">
                        </div>
                        <div class="fruit_text">
                            <h3 class="fruit_h3">グレープ</h3>
                            <h4 class="fruit_h4">効能</h4>
                            <div class="fruit_content">
                                <p class="fruit_p">眼精疲労に効果があるアントシアンを多く含む</p>
                                <p class="fruit_p">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</p>
                                <p class="fruit_p">果実に多く含まれるブドウ糖には疲労回復効果がある</p>
                            </div>
                            <h4 class="fruit_h4">良いグレープの選び方</h4>
                            <div class="fruit_content">
                                <p class="fruit_p">軸がきれいな緑色をしている</p>
                                <p class="fruit_p">皮にブルーム(白い粉)がついている</p>
                                <p class="fruit_p">ハリがある</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="fruit_strawberry hidden">
                    <div class="fruit_flex">
                        <div class="fruit_img">
                            <img class="fruit_image" src="img\strawberry.jpg" alt="グレープの画像">
                        </div>
                        <div class="fruit_text">
                            <h3 class="fruit_h3">イチゴ</h3>
                            <h4 class="fruit_h4">効能</h4>
                            <div class="fruit_content">
                                <p class="fruit_p">豊富なビタミンCには美容効果がある</p>
                                <p class="fruit_p">貧血予防になる葉酸を含む</p>
                                <p class="fruit_p">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</p>
                            </div>
                            <h4 class="fruit_h4">良いイチゴの選び方</h4>
                            <div class="fruit_content">
                                <p class="fruit_p">ヘタがピンとしている</p>
                                <p class="fruit_p">果実の先端まで赤い</p>
                                <p class="fruit_p">甘い香りがする</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="button_fruit">
                    <div class="button_width">
                        <div id="button_orange"></div>
                    </div>
                    <div class="button_width">
                        <div id="button_grape"></div>
                    </div>
                    <div class="button_width">
                        <div id="button_strawberry"></div>
                    </div>
                </div>
            </div>
            <div>
                <h2 id="jump_3" class="h2_center">お問い合わせ</h2>
                <form action="confirm.php" class="form_css">
                    <div class="form_contents">
                        <div class="form_row">
                            <div class="form_item">お名前</div>
                            <div class="form_content">
                                <input type="text" name="username" class="username_size" required maxlength=30><br>
                                <?php 
                                echo $errors_name;
                                ?>
                            </div>
                        </div>
                        <div class="form_row">
                            <div class="form_item">ご年齢</div>
                            <div class="form_content">
                                <select name="age" class="select_size" required>
                                <?php
                                    $i = 0;
                                    $age = [];
                                    $age[0] = 20;
                                    echo "<option>{$age[$i]}歳未満</option>";
                                    while($i < 10){
                                        $age[$i+1] = $age[$i] + 9;
                                        echo "<option>{$age[$i]}～{$age[$i+1]}歳</option>";
                                        $age[$i+2] = $age[$i+1]+1;
                                        $i+=2;
                                    }
                                    echo "<option>{$age[$i]}歳以上</option>";
                                ?>
                                </select>
                                <?php
                                echo $errors_age;
                                ?>
                            </div>
                        </div>
                        <div class="form_row">
                            <div class="form_item">性別</div>
                            <div class="form_content sexiarity_font">
                                <input type="radio" name="sexiarity" value="mals" required>男性<br>
                                <input type="radio" required name="sexiarity" value="femals">女性
                                <?php
                                echo $errors_sexiarity;
                                ?>
                            </div>
                        </div>
                        <div class="form_row">
                            <div class="form_item">お問い合わせ内容</div>
                            <div class="form_content">
                                <textarea name="submit_other" class="textarea_size" required maxlength=1000></textarea>
                                <?php
                                echo $errors_other;
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="submit_other">
                        <p>上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                        <input type="submit" value="送信" class="submit_button">
                        <?php
                        $errors_name = '<p class="error_msg">この項目は必須です。</p>';
                        $errors_age = '<p class="error_msg">この項目は必須です。</p>';
                        $errors_sexiarity = '<p class="error_msg">この項目は必須です。</p>';
                        $errors_other = '<p class="error_msg">この項目は必須です。</p>';
                        $_SESSION['username'] =  $_POST['username'];
                        $_SESSION['age'] = $_POST['age'];
                        $_SESSION['sexiarity'] = $_POST['sexiarity'];
                        $_SESSION['submit_other'] = $_POST['submit_other'];
                        $redirecter = 3;
                        if(isset($_POST)){
                            if(empty($_SESSION['username'])){
                                $redirecter++;
                                $errors_name = '';
                                $_SESSION['errors'] = $errors_name;
                            } elseif (mb_strlen($_SESSION['username'] > 30)){
                                $errors_name = '<p class="error_msg">お名前は30文字以内で入力してください。</p>';
                                $_SESSION['errors'] = $errors_name;
                            } else{
                                $_SESSION['errors'] = $errors_name;
                            }
                            if(!empty($_SESSION['age'])){
                                $redirecter++;
                                
                                $_SESSION['errors'] = $errors_age;
                            } else {
                                $_SESSION['errors'] = $errors_age;
                            }
                            if(!empty($_SESSION['sexiarity'])){
                                $redirecter++;
                                $errors_sexiarity= '';
                                $_SESSION['errors'] = $errors_sexiarity;
                            } else {
                                $_SESSION['errors'] = $errors_sexiarity;
                            }                        
                            if(!empty($_SESSION['submit_other'])){
                                $redirecter++;
                                $errors_other = '';
                                $_SESSION['errors'] = $errors_other;
                            } elseif (mb_strlen($_SESSION['submit_other']) > 1000 ){
                                $errors_other =  '<p class="error_msg">お問い合わせは1000文字以内で入力してください。</p>';
                                $_SESSION['errors'] = $errors_other;
                            } else {
                                $_SESSION['errors'] = $errors_other;
                            }  
                        }
                        $redirecter = 3;
                        $_SESSION['redirecter'] = $redirecter;
                    ?>

                    </div>
                </form>
            </div>
        </main>
        <footer class="fruit_foot">
            <hr>
            2022 ©Carecon
        </footer>
        <script src="js/work.js"></script>
    </body>
</html>