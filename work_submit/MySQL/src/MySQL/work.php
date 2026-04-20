<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$token = $_SESSION['csrf_token'];

$error = $_SESSION['error']??[];
unset($_SESSION['error']);
$name = $_SESSION['form']['name'] ?? '';
$age = $_SESSION['form']['age'] ?? '';
$gender = $_SESSION['form']['gender'] ?? '';
$inquiry = $_SESSION['form']['inquiry'] ?? '';
$request = $_SESSION['form']['request'] ?? '';

$genders = [
    '1' => '男性',
    '2' => '女性',
];
?>

<html lang="Ja">
    <head>
        <link rel="stylesheet" href="work.css">
        <title>株式会社LWF</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <header>
            <div id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <div id="top">
                <p id="name">株式会社LWF</p>
                <ul id="right">
                    <li><a href="#title">果物のある生活</a></li>
                    <li><a href="#intro">果物紹介</a></li>
                    <li><a href="#form">お問い合わせ</a></li>
                    <li><a href="list.php">お問い合わせ一覧</a><li>
                </ul>
            </div>
            <div id="mask"></div>
        </header>
        <div id="big">
            <h1 id="title">果物のある生活を</h1>
        </div>
        <h2 id="life">果物のある生活</h2>
        <div class="merit">
            <div class="three">
                <h2 class="circle hell">健康</h2>
                <h3>健康的な生活の助けに</h3>
                <div class="in">
                    <p>
                        いつの時代も、健康の悩みは尽きないものです。
                    </p>
                    <p>
                        食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。
                    </p>
                    <p>
                        そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。
                    </p>
                    <p>
                        認知機能を向上させる<b>プラム</b>、がんを抑える<b>柑橘類</b>、胃腸の不快感を和らげる<b>キウイ</b>など挙げればきりがないほどです。
                    </p>
                </div>
            </div>
            <div class="three">
                <h2 class="circle beauty">美容</h2>
                <h3>内側からキレイに</h3>
                <div class="in">
                    <p>
                        果物には美容効果もあります。
                    </p>
                    <p>
                        酸化はシミ・シワ・たるみの原因になりますが、<b>ぶどう</b>に含まれるアントシアンは体の酸化を防ぎます。
                    </p>
                    <p>
                        ビタミンCたっぷりの<b>柿</b>は、肌ツヤをよくするコラーゲンを作りやすくします。
                    </p>
                    <p>
                        知る人ぞ知る<b>カムカム</b>には、美白効果があるエラグ酸が含まれています。
                    </p>
                    <p>
                        色々な果物を調べてみるのも楽しめるかもしれません。
                    </p>
                </div>
            </div>
            <div class="three">
                <h2 class="circle present">贈品</h2>
                <h3>友達から大切な人まで</h3>
                <div class="in">
                    <p>
                        最近果物を食べましたか？
                    </p>
                    <p>
                        お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。
                    </p>
                    <p>
                        日常的に買う人でない限り、果物には少し特別感があるでしょう。
                    </p>
                    <p>
                        そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。
                    </p>
                    <p>
                        何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。
                    </p>
                </div>
            </div>
        </div>
        <h2 id="intro">果物紹介</h2>
        <div id="fluit">
            <div class="orange wall high">
                <div class="image">
                    <img src="img/orange.jpg" alt="オレンジの画像">
                </div>
                <div class="word">
                    <h2>オレンジ</h2>
                    <h3>効能</h3>
                    <ul>
                        <li>
                            豊富なビタミンCには美容効果がある
                        </li>
                        <li>
                            ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする
                        </li>
                        <li>    
                            抗酸化作用のあるβカロテンを多く含み、がん予防効果がある
                        </li>
                    </ul>
                    <h3>良いオレンジの選び方</h3>
                    <ul>
                        <li>
                            濃いオレンジ色でツヤがある
                        </li>
                        <li>
                            持つと重量感がある
                        </li>
                        <li>
                            皮が薄めでなめらか
                        </li>
                </div>
            </div>
            <div class="grape wall">
                <div class="image">
                    <img src="img/grape.jpg" alt="ブドウの画像">
                </div>
                <div class="word">
                    <h2>ブドウ</h2>
                    <h3>効能</h3>
                    <ul>
                        <li>
                            眼精疲労に効果があるアントシアンを多く含む
                        </li>
                        <li>
                            赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる
                        </li>
                        <li>
                            果実に多く含まれるブドウ糖には疲労回復効果がある
                        </li>
                    </ul>
                    <h3>良いブドウの選び方</h3>
                    <ul>
                        <li>軸がきれいな緑色をしている
                        </li>
                        <li>
                            皮にブルーム(白い粉)がついている
                        </li>
                        <li>
                            ハリがある
                        </li>
                    </ul>
                </div>
            </div>
            <div class="strawberry wall">
                <div class="image">
                    <img src="img/strawberry.jpg" alt="イチゴの画像">
                </div>
                <div class="word">
                    <h2>イチゴ</h2>
                    <h3>効能</h3>
                    <ul>
                        <li>
                            豊富なビタミンCには美容効果がある
                        </li>
                        <li>
                            貧血予防になる葉酸を含む
                        </li>
                        <li>
                            血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む
                        </li>
                    </ul>
                    <h3> 良いイチゴの選び方</h3>
                    <ul>
                        <li>
                            ヘタがピンとしている
                        </li>
                        <li>
                            果実の先端まで赤い
                        </li>
                        <li>
                            甘い香りがする
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div id="button">
            <ul>
                <li class="maru maru1"></li>
                <li class="maru maru2"></li>
                <li class="maru maru3"></li>
            </ul>
        </div>
        <h2 id="form">お問い合わせ</h2>

        <form action="confirmation.php" method="post">
        <div>
            <div class="threeseven">
                <h3>お名前</h3>
                <div class="sevenright">
                    <input type="text" name="name" required maxlength="30"
                    value = "<?php echo htmlspecialchars($name);?>">
                <?php if(isset($error['name'])): ?>
                    <P class="errormsg"><?php echo htmlspecialchars($error['name'], ENT_QUOTES, 'UTF-8');?></p>
                <?php endif; ?>
                </div>
            </div>
            <div class="threeseven">
                <h3>ご年齢</h3>
                <div class="sevenright">
                    <select name="age" required>
                        <option value="1" <?php if($age === '1') echo 'selected';?>>20歳未満</option>
                        <option value="2" <?php if($age === '2') echo 'selected';?>>20~29歳</option>
                        <option value="3" <?php if($age === '3') echo 'selected';?>>30~39歳</option>
                        <option value="4" <?php if($age === '4') echo 'selected';?>>40~49歳</option>
                        <option value="5" <?php if($age === '5') echo 'selected';?>>50~59歳</option>
                        <option value="6" <?php if($age === '6') echo 'selected';?>>60~69歳</option>
                        <option value="7" <?php if($age === '7') echo 'selected';?>>70歳以上</option>
                    </select>
                    <?php if(isset($error['age'])): ?>
                    <P class="errormsg"><?php echo htmlspecialchars($error['age'], ENT_QUOTES, 'UTF-8');?></p>
                <?php endif; ?>
                </div>
            </div>
            <div class="threeseven">
                <h3>性別</h3>
                    <div class="sevenright">
                        <label><input type="radio" name="gender" value="1" required
                            <?php if($gender === '1') echo 'checked'; ?>>
                            男性
                        </label>
                        <label><input type="radio" name="gender" value="2"
                            <?php if($gender === '2') echo 'checked'; ?>>
                            女性
                        </label>
                        <?php if(isset($error['gender'])): ?>
                    <P class="errormsg"><?php echo htmlspecialchars($error['gender'], ENT_QUOTES, 'UTF-8');?></p>
                <?php endif; ?>
                    </div>
                </div>
                <div class="threeseven">
                    <h3>お問い合わせ内容</h3>
                    <div class="sevenright">
                        <textarea name="inquiry" required maxlength="1000"><?php echo htmlspecialchars($inquiry);?></textarea>
                        <?php if(isset($error['inquiry'])): ?>
                            <P class="errormsg"><?php echo htmlspecialchars($error['inquiry'], ENT_QUOTES, 'UTF-8');?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="threeseven last">
                    <h3>ご要望</h3>
                    <div class="sevenright">
                        <textarea name="request"  maxlength="1000"><?php echo htmlspecialchars($request);?></textarea>
                        <?php if(isset($error['request'])): ?>
                            <P class="errormsg"><?php echo htmlspecialchars($error['request'], ENT_QUOTES, 'UTF-8');?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="public">
                    <input type="checkbox" name="open">
                    <p>問い合わせ内容を公開する</p>
                </div>
                <div class="submit">
                    <p>上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                    <input type="submit">
                </div>
            </div>
        </div>
        </form>
        <footer id="carecon">
            <p>2022 ©Carecon</p>
        </footer>
        <script src="work.js"></script>
    </body>
</html>
