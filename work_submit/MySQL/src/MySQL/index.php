<?php
session_start();
$errors = $_SESSION['errors'] ?? [];

$name = '';
$age = '';
$gender = '';
$message = '';
$request = '';

?>
<html lang="ja">
    <head>
        <title>株式会社LWF</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="work.css">
    </head>
    <body>
        <nav class="ber">
            <div class="campany">
                <p class="campany_name">株式会社LWF</p>
            </div>
            <div class="ber_right">    
                <ul class="ber_text">
                    <li class="word" ><a href="#life" class="word_scanner">果物のある生活</a></li>
                    <li class="word" ><a href="#fruit" class="word_scanner">果物紹介</a></li>
                    <li class="word" ><a href="#contact"class="word_scanner">お問い合わせ</a></li>
                    <li class="word" ><a href="list.php"class="word_scanner">お問い合わせ一覧</a></li>
                </ul>    
            </div>
        </nav>
        
        <div class="hamburger">
            <input id="ham_input" type="checkbox" class="unshown">
            <label id="open" for="ham_input"><span></span></label>
            <label class="unshown" id="close" for="ham_input"></label>
            <div id="ham">
                <ul class="ber_text">
                    <li class="word" ><a href="#life" class="word_scanner">果物のある生活</a></li>
                    <li class="word" ><a href="#fruit" class="word_scanner">果物紹介</a></li>
                    <li class="word" ><a href="#contact"class="word_scanner">お問い合わせ</a></li>
                    <li class="word" ><a href="list.php"class="word_scanner">お問い合わせ一覧</a></li>
                </ul>   
            </div>
        </div>
        <div id="main">
            <div class="img_box">
                <div class="white white_before">果物のある生活を</div>
            </div>

            <h2 id="life" class="center">果物のある生活</h2>
            <div class="box">
                <div class="box2">
                    <div class="circle1"><h2>健康</h2></div>
                    <div class="box3">
                        <h3 class="text">健康的な生活の助けに</h3>
                        <p class="circle_text">いつの時代も、健康の悩みは尽きないものです。</p>
                        <p class="circle_text">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                        <p class="circle_text">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p class="circle_text">認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。</p>
                    </div>
                </div>
                <div class="box2">
                    <div class="circle2"><h2>美容</h2></div>
                    <div class="box3">
                    <h3 class="text">内側からキレイに</h3>
                        <p class="circle_text">果物には美容効果もあります。</p>
                        <p class="circle_text">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
                        <p class="circle_text">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                        <p class="circle_text">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
                        <p class="circle_text">色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
                <div class="box2">
                    <div class="circle3"><h2>贈品</h2></div>
                    <h3 class="text">友達から大切な人まで</h3>
                    <div class="box3">
                        <p class="circle_text">最近果物を食べましたか？</p>
                        <p class="circle_text">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                        <p class="circle_text">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                        <p class="circle_text">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                        <p class="circle_text">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                    </div>
                </div>
            </div>

            <h2 id="fruit" class="center">果物紹介</h2>
            <div class="introduction">
                <div class="switch">
                    <div class="left">
                        <img class="img_fruits" src="../img/orange.jpg">
                    </div>
                    <div class="right right1">
                        <h3 class="white_text">オレンジ</h3>
                        <h4 class="bold">効能</h4>
                        <ul class="content">
                            <li class="content_text">豊富なビタミンCには美容効果がある</li>
                            <li class="content_text">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                            <li class="content_text">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                        </ul>
                        <h4 class="bold">良いオレンジの選び方</h4>
                        <ul class="content">
                            <li class="content_text">濃いオレンジ色でツヤがある</li>
                            <li class="content_text">持つと重量感がある</li>
                            <li class="content_text">皮が薄めでなめらか</li>
                        </ul>
                    </div>
                </div>
                <div class="switch">
                    <div class="left">
                        <img class="img_fruits" src="../img/grape.jpg">
                    </div>
                    <div class="right right2">
                        <h3 class="white_text">ブドウ</h3>
                        <h4 class="bold">効能</h4>
                        <ul class="content">
                            <li class="content_text">眼精疲労に効果があるアントシアンを多く含む</li>
                            <li class="content_text">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                            <li class="content_text">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                        </ul>
                        <h4 class="bold">良いブドウの選び方</h4>
                        <ul class="content">
                            <li class="content_text">軸がきれいな緑色をしている</li>
                            <li class="content_text">皮にブルーム(白い粉)がついている</li>
                            <li class="content_text">ハリがある</li>
                        </ul>
                    </div>
                </div>
                <div class="switch">
                    <div class="left">
                        <img class="img_fruits" src="../img/strawberry.jpg">
                    </div>
                    <div class="right right3">
                        <h3 class="white_text">イチゴ</h3>
                        <h4 class="bold">効能</h4>
                        <ul class="content">
                            <li class="content_text">豊富なビタミンCには美容効果がある</li>
                            <li class="content_text">貧血予防になる葉酸を含む</li>
                            <li class="content_text">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                        </ul>
                        <h4 class="bold">良いイチゴの選び方</h4>
                        <ul class="content">
                            <li class="content_text">ヘタがピンとしている</li>
                            <li class="content_text">果実の先端まで赤い</li>
                            <li class="content_text">甘い香りがする</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="btn_area">
                <div class="btn_around">
                <div class="btn btn1"></div>
                </div>
                <div class="btn_around">
                <div class="btn btn2"></div>
                </div>
                <div class="btn_around">  
                <div class="btn btn3"></div>
                </div>  
            </div>

            <div class="contact">
                <h2 id="contact" class="text_bold">お問い合わせ</h2>
                <form action="confirm.php" method="post">
                    <table class="form">
                        <tr>
                            <th class="form_left">お名前</th>
                            <td>
                                <input type="text" name="name" value="<?= htmlspecialchars($name)?>" class="form_input" maxlength="30" required>
                                <?php if(!empty($errors['name'])):?>
                                    <p class="error name_error"><?= $errors['name']?></p>
                                <?php endif;?>
                            </td>
                        </tr>
                        <tr>
                            <th class="form_left">ご年齢</th>
                            <td>
                                <select name="age" class="select_form">
                                    <?php
                                        $categories = [
                                            '1'=>'20歳未満',
                                            '2'=>'20~29歳',
                                            '3'=>'30~39歳',
                                            '4'=>'40~49歳',
                                            '5'=>'50~59歳',
                                            '6'=>'60~69歳',
                                            '7'=>'70歳以上'];
                                        $selected_age = $_SESSION['age']??'';

                                        foreach($categories as $value => $text){
                                            $selected = ($selected_age === $value) ? 'selected':'';
                                            echo '<option value="'.htmlspecialchars($value).'"'.$selected.'>'.htmlspecialchars($text).'</option>';
                                        }
                                    ?>
                                </select>
                                <?php if(!empty($errors['age'])):?>
                                    <p class="error age_error"><?= $errors['age']?></p>
                                <?php endif;?>
                            
                            </td>
                        </tr>
                        <tr>
                            <th class="form_left">性別</th>
                            <td>
                                <label class="form_gender"><input type="radio" name="gender" value="0" required>男性</label><br>
                                <label class="form_gender"><input type="radio" name="gender" value="1" required>女性</label>
                                <?php if(!empty($errors['gender'])):?>
                                    <p class="error gender_error"><?= $errors['gender']?></p>
                                <?php endif;?>
                            </td>
                        </tr>
                        <tr>
                            <th class="form_left">お問い合わせ内容</th>
                            <td>
                                <textarea name="message" rows="2" class="form_box message_input" maxlength="1000" required><?= htmlspecialchars($message)?></textarea>
                                <?php if(!empty($errors['message'])):?>
                                    <p class="error message_error"><?= $errors['message']?></p>
                                <?php endif;?>
                            </td>
                        </tr>
                        <tr>
                            <th class="form_left">ご要望</th>
                            <td>
                                <textarea name="request" rows="2" class="form_box request_input" maxlength="1000" required><?= htmlspecialchars($request)?></textarea>
                                <?php if(!empty($errors['request'])):?>
                                    <p class="error request_error"><?= $errors['request']?></p>
                                <?php endif;?>
                            </td>
                        </tr>
                    </table>
                    <div class="publish">
                        <div class="publish_text">
                            <input type="checkbox" name="display_flg" value="1">
                            <p style="display:inline;">問い合わせ内容を公開する</p>
                        </div>
                    </div>
                    <div class="check">上記の内容でお間違いなければ、送信ボタンを押してください。</div>
                    <div class="btn_box">
                        <button type="submit" class="btn4">送信</button>
                    </div>
                </form>
            </div>
            <footer>
                <p class="footer_text">2022 ©︎Carecon</p>
            </footer>
        </div>

        <script src="work.js"></script>
        <?php unset($_SESSION['errors']); ?>
    </body>
</html>