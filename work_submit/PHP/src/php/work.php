<!-- required -->
<?php 
    session_start();
    $errors = $_SESSION['errors'];
    var_dump($errors);
    // POSTされたものをセッションに保存する
    if(!empty($_POST)){
        $_SESSION = $_POST;
    }
    // セッションがなかった場合の処理のため に ??をつける
    $errors = $_SESSION['errors'] ?? [];
    // unset でセッション破棄
    unset($_SESSION);
    
    //以下、保存したセッションを返し、表示するための関数
    // セッションがないなら、初期値を返します。
    // 名前の取得
    function get_name(){
        if(!empty($_SESSION)){
            echo $_SESSION['name'];
        }else{
            echo "サンプル";
        }
    }

    // 年齢の取得
    //　帰ってきた年齢を引数としている
    function get_age($selected){
        if(!empty($_SESSION)){
            // セッションがあるとき
            // セッションの値と、今の値が一致するならselectedをつける
            if($_SESSION['age']==$selected){
                return "selected";
            }else{
                // 違うなら何もつけない
                return "";
            }
        }else{
            // セッションが無いなら、20歳未満と同じ扱いにする
            return  '20歳未満';
        }   
    }

    // 男性のchekedをオンにするかどうか
    function get_gender_male(){
        if(!empty($_SESSION)){
            // 男性が選択済みならオン、選択されていないならオフ
            if($_SESSION['gender']== 0){
                echo "checked";
            }else{
                echo "";
            }
        }else{
            // セッションを持っていないならオフ
            echo "";
        }
    }

    // 女性のchekedをオンにするかどうか
    function get_gender_famale(){
        if(!empty($_SESSION)){
            // 女性が選択済みならオン、選択されていないならオフ
            if($_SESSION['gender']== 1){
                echo "checked";
            }else{
                echo "";
            }
        }else{
            // セッションを持っていないならオフ
            echo "";
        }
    }

    // セッションがあるなら、問い合わせを持ってくる
    function get_question(){
        if(!empty($_SESSION)){
            echo $_SESSION['question'] ;
        }else{
            echo "問い合わせ";
        }
    }

?>

<!DOCTYPE html>
<html lang="ja">
    <head>
        <title>php課題</title>
        <!-- 株式会社LWF -->
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/work.css">
    </head>
    <body>
        <nav class="menu">
            <div class="left_item">
                <p class="left_text">株式会社LWF</p>
            </div>
            <div class="right_item">
                <ul>
                    <li class="header_li">
                        <a href="#fruit_life_link" class="link_text">果物のある生活</a>
                    </li> 
                    <li class="header_li">
                        <a href="#fruit_introduction_link" class="link_text">果物紹介</a>
                    </li>
                    <li class="header_li">
                        <a href="#ask_link" class="link_text">お問い合わせ</a>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="nav">
            <label id="hamburger_button" class="drawer_open">
                <span></span>
            </label>
            
            <div id="nav_content">
                <ul>
                    <li class="header_li">
                        <a href="#fruit_life_link"  class="nav_text">果物のある生活</a>
                    </li> 
                    <li class="header_li">
                        <a href="#fruit_introduction_link" class="nav_text">果物紹介</a>
                    </li>
                    <li class="header_li">
                        <a href="#ask_link"  class="nav_text">お問い合わせ</a>
                    </li>
                </ul>
            </div>
        </div>
        <div id="mask_visibility"></div>

        <div class="top_area">
            <div class="textarea">
                <p>果物のある生活を</p>
            </div>
        </div>

        <p id="fruit_life_link" class="bold_title">果物のある生活</p>
        <div class="fruit_life_all">
            <div class="fruit_life">
                <div class="square">
                    <div class="circle orange">
                        <p class="circle_text">健康</p>
                    </div>
                    <p class="bold_sub_title">健康的な生活の助けに</p>
                    <div class="fruit_life_text">
                        <p>いつの時代も、健康の悩みは尽きないものです。</p>
                        <p>食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                        <p>そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p>認知機能を向上させる<span class="bold_text">プラム</span>、がんを抑える<span class="bold_text">柑橘類</span>、胃腸の不快感を和らげる<span class="bold_text">キウイ</span>など挙げればきりがないほどです。</p>
                    </div>
                </div>
                <div class="square">
                    <div class="circle purple">
                        <p class="circle_text">美容</p>
                    </div>
                    <p class="bold_sub_title">内側からキレイに</p>
                    <div class="fruit_life_text">
                        <p>果物には美容効果もあります。</p>
                        <p>酸化はシミ・シワ・たるみの原因になりますが、<span class="bold_text">ぶどう</span>に含まれるアントシアンは体の酸化を防ぎます。</p>
                        <p>ビタミンCたっぷりの<span class="bold_text">柿</span>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                        <p>知る人ぞ知る<span class="bold_text">カムカム</span>には、美白効果があるエラグ酸が含まれています。</p>
                        <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
                <div class="square">
                    <div class="circle blue">
                        <p class="circle_text">贈品</p>
                    </div>
                    <p class="bold_sub_title">友達から大切な人まで</p>
                    <div class="fruit_life_text">
                        <p>最近果物を食べましたか？</p>
                        <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                        <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                        <p>そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                        <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                    </div>
                </div>
            </div>
        </div>

        <p id="fruit_introduction_link" class="bold_title">果物紹介</p>
        <div class="fruit_introduction_all">
            <div class="fruit_introduction blue"></div>
            <div id="orange" class="fruit_introduction orange_visibility">
                <div class="fruit_picture orange_picture"></div>
                <div class="fruit_background orange_color">
                    <div class="fruit_text_all">
                        <p class="fruit_title">オレンジ</p>
                        <p class="fruit_sub_title">効能</p>
                        <ul class="fruit_text">
                            <li>豊富なビタミンCには美容効果がある</li>
                            <li>ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                            <li>抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                        </ul>
                        <p class="fruit_sub_title">良いオレンジの選び方</p>
                        <ul class="fruit_text">
                            <li>濃いオレンジ色でツヤがある</li>
                            <li>持つと重量感がある</li>
                            <li>皮が薄めでなめらか</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div id="grape" class="fruit_introduction grape_visibility_hidden">
                <div class="fruit_picture grape_picture"></div>
                <div class="fruit_background grape_color">
                    <div class="fruit_text_all">
                        <p class="fruit_title">ブドウ</p>
                        <p class="fruit_sub_title">効能</p>
                        <ul class="fruit_text">
                            <li>眼精疲労に効果があるアントシアンを多く含む</li>
                            <li>赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                            <li>果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                        </ul>
                        <p class="fruit_sub_title">良いブドウの選び方</p>
                        <ul class="fruit_text">
                            <li>軸がきれいな緑色をしている</li>
                            <li>皮にブルーム(白い粉)がついている</li>
                            <li>ハリがある</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div id="strawberry" class="fruit_introduction strawberry_visibility_hidden">
                <div class="fruit_picture strawberry_picture"></div>
                <div  class="fruit_background strawberry_color">
                    <div class="fruit_text_all">
                        <p class="fruit_title">イチゴ</p>
                        <p class="fruit_sub_title">効能</p>
                        <ul class="fruit_text">
                            <li>豊富なビタミンCには美容効果がある</li>
                            <li>貧血予防になる葉酸を含む</li>
                            <li>血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                        </ul>
                        <p class="fruit_sub_title">良いイチゴの選び方</p>
                        <ul class="fruit_text">
                            <li>ヘタがピンとしている</li>
                            <li>果実の先端まで赤い</li>
                            <li>甘い香りがする</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="button_all">
            <ul  class="button_ul">
                <li class="button_li">
                    <button id="orange_button" class="button_circle orange_color">
                        <span class="text_hidden">非表示</span>
                    </button>
                </li>
                <li class="button_li">
                    <button id="grape_button" class="button_circle grape_color">
                        <span class="text_hidden">非表示</span>
                    </button>
                </li>
                <li class="button_li">
                    <button id="strawberry_button" class="button_circle strawberry_color">
                        <span class="text_hidden">非表示</span>
                    </button>
                </li>
            </ul>
        </div>

        <p id="ask_link" class="bold_title">お問い合わせ</p>
        <div class="ask">
            <form class="form_all" method="post" action="verification.php">
            <div class="form_box">
                <div class="form_block">
                    <div class="form_title">
                        <div class="form_text">
                        お名前
                        </div>
                    </div>
                    <div class="form_content">
                        <!-- type=textでテキスト型、nameで格納する変数、valueで初期値を設定している。 -->
                        <input class="name_form" type="text" name="name" value = "<?php get_name(); ?>" maxlength="35" >
                        <?php
                        // echo $errors['name_error'];
                        // 後で、バリデーション違反は消す実装をする。
                        if(!empty($errors)){
                                echo $errors['name_error'];
                                echo "エラー";
                            }else{
                                echo "<p class=\"small_text\">例)山田 太郎</p>";
                            }
                        ?>
                    </div>
                </div>
                <div class="form_block">
                    <div class="form_title">
                        <div class="form_text">
                        ご年齢
                        </div>
                    </div>
                    <div class="form_content">
                        <select class="age_form" type="select" name= "age"  >
                            <?php 
                                // 年齢部分だけ配列に入れている
                                $age_list = array(
                                    '20歳未満',
                                    '20～29歳',
                                    '30～39歳',
                                    '40～49歳',
                                    '50～59歳',
                                    '60～69歳',
                                    '70歳以上'
                                );
                                // <option>をつけた文字列として出力
                                foreach($age_list as $key => $age){
                                    $select = get_age($age);
                                    echo "<option value=\"$age\" {$select}> {$age}</option>";
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="form_block">
                    <div class="form_title">
                        <div class="form_text">
                        性別
                        </div>
                    </div>
                    <div class="form_content">
                        <!-- 他多数と同じ、input要素に関数を埋め込んでいる -->
                        <input id="male" type="radio" name="gender" value="0"  <?php get_gender_male(); ?> >
                        <label class="label_text" for="male">男性</label>
                        <br>
                        <input id="female" type="radio" name="gender" value="1" <?php get_gender_famale(); ?> >
                        <label class="label_text" for="female">女性</label>
                    </div>
                </div>
                <div class="form_block">
                    <div class="form_title">
                        <div class="form_text">
                        お問い合わせ内容
                        </div>
                    </div>
                    <div class="form_content">
                        <textarea class="textarea_form" type="text" name="question" value=""  maxlength="1000" ><?php get_question(); ?></textarea>
                    </div>
                </div>
            </div>
            <p class="description_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="center_text">
                <button class="submit_button" type="submit">送信</button>
            </div>
            </form>
        </div>
        <footer>
            <div class="line"></div>
            <p class="footer_text">2022 ©Carecon</p>
        </footer>

        <script src="js/work.js"></script>
    </body>
</html>
