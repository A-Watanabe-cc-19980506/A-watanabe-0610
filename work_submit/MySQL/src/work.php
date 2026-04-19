<?php
session_start();

// トークン生成
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$token = $_SESSION['csrf_token'];

// 要件：年齢項目も配列で実装すること
$age_groups = ["20歳未満", "20~29歳", "30~39歳", "40~49歳", "50~59歳", "60~69歳", "70歳以上"];
$genders = ["male" => "男性", "female" => "女性"];

// 要件：入力値を保持するためのセッション取得
$data = $_SESSION['input_data'] ?? [];
$errors = $_SESSION['errors'] ?? [];

// 表示したらエラーセッションだけ消す（リロード対策）
unset($_SESSION['errors']);
unset($_SESSION['input_data']);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>株式会社LWF</title>
    <link rel="stylesheet" href="work.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body id="top">
    <div class="mask" id="js-mask"></div>
    <div class="hamburger" id="js-hamburger">
        <span></span><span></span><span></span>
    </div>

    <header class="header">
        <h1 class="header-left">株式会社LWF</h1>
        <ul class="header-menu">
            <li class="header-item"><a href="#link1" class="header-anchor">果物のある生活</a></li>
            <li class="header-item"><a href="#link2" class="header-anchor">果物紹介</a></li>
            <li class="header-item"><a href="#link3" class="header-anchor">お問い合わせ</a></li>
        </ul>
    </header>

    <br>
    <div class="image">
        <img src="/php/img/main.jpg" alt="メイン画像" class="main-image">
        <p class="img-text fade-in-up">果物のある生活を</p>
    </div>

    <br>
    <h1 class="id" id="link1">果物のある生活</h1>
    <br>

    <div class="explanation-card">
        <div class="explanation">
            <div class="fade-in-left"><div class="title-left circle">健康</div></div>
            <h3 class="subtitle-left">健康的な生活の助けに</h3>
            <div class="fade-in-up">
                <p>いつの時代も、健康の悩みは尽きないものです</p>
                <p>食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                <p>そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                <p>認知機能を向上させる<b>プラム</b>、がんを抑える<b>柑橘類</b>、胃腸の不快感を和らげる<b>キウイ</b>など挙げればきりがないほどです。</p>
            </div>
        </div>
        <div class="explanation">
            <div class="fade-in-left delay-1"><div class="title-center circle">美容</div></div>
            <h3 class="subtitle-center">内側からキレイに</h3>
            <div class="fade-in-up">
                <p>果物には美容効果もあります。</p>
                <p>酸化はシミ・シワ・たるみの原因になりますが、<b>ぶどう</b>に含まれるアントシアンは体の酸化を防ぎます。</p>
                <p>ビタミンCたっぷりの<b>柿</b>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                <p>知る人ぞ知る<b>カムカム</b>には、美白効果があるエラグ酸が含まれています。</p>
                <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
            </div>
        </div>
        <div class="explanation">
            <div class="fade-in-left delay-2"><div class="title-right circle">贈品</div></div>
            <h3 class="subtitle-right">友達から大切な人まで</h3>
            <div class="fade-in-up">
                <p>最近果物を食べましたか？</p>
                <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                <p>そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
            </div>
        </div>
    </div>

    <br>
    <h1 class="id" id="link2">果物紹介</h1>
    <br>

    <div class="introduction">
        <div class="introduction-card active" id="card1">
            <img src="/php/img/orange.jpg" alt="果物1" class="introduction-image">
            <div class="introduction-text bg-orange"> 
                <h1 class="introduction-title">オレンジ</h1>
                <h2 class="sub">効能</h2>
                <p>豊富なビタミンCには美容効果がある</p>
                <p>ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</p>
                <p>抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</p>
                <h2 class="sub">良いオレンジの選び方</h2>
                <p>濃いオレンジ色でツヤがある</p>
                <p>持つと重量感がある</p>
                <p>皮が薄めでなめらか</p>
            </div>
        </div>
        <div class="introduction-card" id="card2">
            <img src="/php/img/grape.jpg" alt="果物2" class="introduction-image">
            <div class="introduction-text bg-purple">
                <h1 class="introduction-title">ブドウ</h1>
                <h2 class="sub">効能</h2>
                <p>眼精疲労に効果があるアントシアンを多く含む</p>
                <p>赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</p>
                <p>果実に多く含まれるブドウ糖には疲労回復効果がある</p>
                <h2 class="sub">良いブドウの選び方</h2>
                <p>軸がきれいな緑色をしている</p>
                <p>皮にブルーム(白い粉)がついている</p>
                <p>ハリがある</p>
            </div>
        </div>
        <div class="introduction-card" id="card3">
            <img src="/php/img/strawberry.jpg" alt="果物3" class="introduction-image">
            <div class="introduction-text bg-red">
                <h1 class="introduction-title">イチゴ</h1>
                <h2 class="sub">効能</h2>
                <p>豊富なビタミンCには美容効果がある</p>
                <p>貧血予防になる葉酸を含む</p>
                <p>血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</p>
                <h2 class="sub">良いイチゴの選び方</h2>
                <p>ヘタがピンとしている</p>
                <p>果実の先端まで赤い</p>
                <p>甘い香りがする</p>
            </div>
        </div>
        <div class="dots">
            <span class="dot dot-orange" data-target="card1"></span>
            <span class="dot dot-grape" data-target="card2"></span>
            <span class="dot dot-strawberry" data-target="card3"></span>
        </div>
    </div>

    <div class="contact">
        <h1 class="id" id="link3">お問い合わせ</h1>
        <br>
        <form id="contact-form" action="confirm.php" method="post">
            <input type="hidden" name="token" value="<?= htmlspecialchars($token, ENT_QUOTES) ?>">
            
            <div class="form-row">
                <div class="form-left"><p class="form-text">お名前</p></div>
                <div class="form-right">
                    <input type="text" id="name" name="name" maxlength="30" required value="<?php echo htmlspecialchars($data['name'] ?? '', ENT_QUOTES); ?>">
                    <?php if (isset($errors['name'])): ?>
                        <p class="error-msg"><?php echo htmlspecialchars($errors['name'], ENT_QUOTES); ?></p>
                    <?php endif; ?>
                    <p class="form-help">例）山田 太郎</p>
                </div>
            </div>

            <div class="form-row">
                <div class="form-left"><p class="form-text">ご年齢</p></div>
                <div class="form-right">
                    <select id="age" name="age" required>
                        <option value="">選択してください</option>
                        <?php foreach ($age_groups as $val): ?>
                            <option value="<?php echo htmlspecialchars($val, ENT_QUOTES); ?>" <?php if(($data['age'] ?? '') === $val) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($val, ENT_QUOTES); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errors['age'])): ?>
                        <p class="error-msg"><?php echo htmlspecialchars($errors['age'], ENT_QUOTES); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-row">
                <div class="form-left"><p class="form-text">性別</p></div>
                <div class="form-right">
                    <?php foreach ($genders as $key => $label): ?>
                        <label>
                            <input type="radio" name="gender" value="<?php echo htmlspecialchars($key, ENT_QUOTES); ?>" required <?php if(($data['gender'] ?? '') === $key) echo 'checked'; ?>> 
                            <?php echo htmlspecialchars($label, ENT_QUOTES); ?>
                        </label>
                    <?php endforeach; ?>
                    <?php if (isset($errors['gender'])): ?>
                        <p class="error-msg"><?php echo htmlspecialchars($errors['gender'], ENT_QUOTES); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-row">
                <div class="form-left"><p class="form-text">お問い合わせ内容</p></div>
                <div class="form-right">
                    <textarea id="inquiry" name="inquiry" rows="4" maxlength="1000" required><?php echo htmlspecialchars($data['inquiry'] ?? '', ENT_QUOTES); ?></textarea>
                    <?php if (isset($errors['inquiry'])): ?>
                        <p class="error-msg"><?php echo htmlspecialchars($errors['inquiry'], ENT_QUOTES); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form-row">
                <div class="form-left"><p class="form-text">ご要望</p></div>
                <div class="form-right">
                    <textarea id="request" name="request" rows="4" maxlength="1000" required><?php echo htmlspecialchars($data['request'] ?? '', ENT_QUOTES); ?></textarea>
                    <?php if (isset($errors['request'])): ?>
                        <p class="error-msg"><?php echo htmlspecialchars($errors['request'], ENT_QUOTES); ?></p>
                    <?php endif; ?>
                </div>
            </div> 
                <br>
            <div class="request-box">    
                <label>
                    <input type="checkbox" name="agree" value="yes" required> 問い合わせ情報を公開する
                </label>
            </div>
        </form>
    </div>
    <br>
    <div class="confirmation">
        <p class="send-text">上記の内容でお間違いなければ、送信ボタンを押してください</p>
        <br>
        <button type="submit" form="contact-form" class="submit-button">確認画面へ</button>
    </div>

    <footer class="footer">
        <p class="footer-text">2022 ©Carecon</p>
    </footer>

    <a href="#top">トップへ戻る</a>

    <script src="work.js"></script>
</body>
</html>