<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['old'] = $_POST;
}

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];

unset($_SESSION['errors'], $_SESSION['old']);

$ages = [
    "" => "選択してください",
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
    <title>株式会社LWF</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="work.css">
</head>

<body>    
<header class="header-wrapper">
    <div class="header-inner">
        <div class="brand-area">
            <p class="brand-name">株式会社LWF</p>
        </div>

        <nav class="header">
            <ul class="nav-list">
                <li><a href="#life_section">果物のある生活</a></li>
                <li><a href="#fruit_section">果物紹介</a></li>
                <li><a href="#contact_section">お問い合わせ</a></li>
                <li><a href="list.php">お問い合わせ一覧</a></li>
            </ul>
        </nav>
    </div>
</header>

 <!-- mobile navigation -->
    <div class="mobile-menu">
        <input type="checkbox" id="menuToggle" class="menu-hidden">

        <label for="menuToggle" class="menu-open">
            <span></span>
        </label>

        <label for="menuToggle" class="menu-close menu-hidden"></label>

        <div class="menu-panel">
            <ul class="nav-list">
                <li><a href="#life_section">果物のある生活</a></li>
                <li><a href="#fruit_section">果物紹介</a></li>
                <li><a href="#contact_section">お問い合わせ</a></li>
                <li><a href="list.php">お問い合わせ一覧</a></li>
            </ul>
        </div>
    </div>
<main>

    <!-- 画面TOP -->
    <section class="top-area">
        <div class="top-message">
            <p class="top-text">果物のある生活を</p>
        </div>
    </section>

    <!-- lifestyle -->
    <section id="life_section" class="section-block">
        <h2 class="section-title">果物のある生活</h2>
        <div class="card-container">

            <!-- 健康 -->
            <article class="info-card">
                <div class="card-header theme-1">
                    <h2 class="card-title fade-in-title">健康</h2>
                </div>

                <div class="card-body">
                    <h3>健康的な生活の助けに</h3>
                    <p class="fade-in-text">いつの時代も、健康の悩みは尽きないものです。</p>
                    <p class="fade-in-text">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                    <p class="fade-in-text">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                    <p class="fade-in-text">認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。</p>
                </div>
            </article>

            <!-- 美容 -->
            <article class="info-card">
                <div class="card-header theme-2">
                    <h2 class="card-title fade-in-title">美容</h2>
                </div>

                <div class="card-body">
                    <h3>内側からキレイに</h3>
                    <p class="fade-in-text">果物には美容効果もあります。</p>
                    <p class="fade-in-text">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
                    <p class="fade-in-text">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                    <p class="fade-in-text">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
                    <p class="fade-in-text">色々な果物を調べてみるのも楽しめるかもしれません。</p>
                </div>
            </article>

            <!-- 贈品 -->
            <article class="info-card">
                <div class="card-header theme-3">
                    <h2 class="card-title fade-in-title">贈品</h2>
                </div>

                <div class="card-body">
                    <h3>友達から大切な人まで</h3>
                    <p class="fade-in-text">最近果物を食べましたか？</p>
                    <p class="fade-in-text">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                    <p class="fade-in-text">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                    <p class="fade-in-text">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                    <p class="fade-in-text">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                </div>
            </article>
        </div>
    </section>

    <!-- gallery -->
    <section id="fruit_section" class="section-block">
        <h2 class="section-title">果物紹介</h2>
        <div class="slider-wrapper">

            <!-- オレンジ -->
            <div class="slide-item active-slide">
                <div class="image-area">
                    <img src="img/orange.jpg" alt="orange">
                </div>
                <div class="slide-content type-1">
                    <h3>オレンジ</h3>

                    <h4>効能</h4>
                    <ul>
                        <li>豊富なビタミンCには美容効果がある</li>
                        <li>ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                        <li>抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                    </ul>

                    <h4>良いオレンジの選び方</h4>
                    <ul>
                        <li>濃いオレンジ色でツヤがある</li>
                        <li>持つと重量感がある</li>
                        <li>皮が薄めでなめらか</li>
                    </ul>
                </div>
            </div>

            <!-- ブドウ -->
            <div class="slide-item">
                <div class="image-area">
                    <img src="img/grape.jpg" alt="grape">
                </div>
                <div class="slide-content type-2">
                    <h3>ブドウ</h3>

                    <h4>効能</h4>
                    <ul>
                        <li>眼精疲労に効果があるアントシアンを多く含む</li>
                        <li>赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                        <li>果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                    </ul>

                    <h4>良いブドウの選び方</h4>
                    <ul>
                        <li>軸がきれいな緑色をしている</li>
                        <li>皮にブルーム(白い粉)がついている</li>
                        <li>ハリがある</li>
                    </ul>
                </div>
            </div>

            <!-- イチゴ -->
            <div class="slide-item">
                <div class="image-area">
                    <img src="img/strawberry.jpg" alt="strawberry">
                </div>
                <div class="slide-content type-3">
                    <h3>イチゴ</h3>

                    <h4>効能</h4>
                    <ul>
                        <li>豊富なビタミンCには美容効果がある</li>
                        <li>貧血予防になる葉酸を含む</li>
                        <li>血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                    </ul>

                    <h4>良いイチゴの選び方</h4>
                    <ul>
                        <li>ヘタがピンとしている</li>
                        <li>果実の先端まで赤い</li>
                        <li>甘い香りがする</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- ボタン -->
        <div class="slider-control">
            <span class="dot dot-1"></span>
            <span class="dot dot-2"></span>
            <span class="dot dot-3"></span>
        </div>
    </section>

    <!-- contact -->
    <section id="contact_section" class="section-block">
        <h2 class="section-title">お問い合わせ</h2>
        <div class="contact-wrapper">
            <form class="contact-form" action="confirm.php" method="post">
                <div class="form-box">

                    <div class="form-group">
                        <label>お名前</label>
                        <div class="input-area">
                            <input
                                type="text"
                                name="name"
                                maxlength="30"
                                value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                                required> <?php if(isset($errors['name'])): ?>
                                <p class="error"><?= htmlspecialchars($errors['name']) ?></p>
                            <?php endif; ?>
                            <p class="note">例)山田 太郎</p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>ご年齢</label>
                        <div class="input-area">
                            <select name="age" required> <option value="">選択してください</option>
                                <?php foreach($ages as $value => $label): ?>
                                    <?php if($value !== ""): ?>
                                        <option value="<?= $value ?>"
                                          <?= (($old['age'] ?? '') == $value) ? 'selected' : '' ?>>
                                         <?= $label ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                            <?php if(isset($errors['age'])): ?>
                                <p class="error"><?= htmlspecialchars($errors['age']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>性別</label>
                        <div class="input-area radio-area">
                            <label>
                                <input
                                    type="radio"
                                    name="gender"
                                    value="1"
                                    <?= (($old['gender'] ?? '') == '1') ? 'checked' : '' ?>
                                    required>男性 </label>
                            <label>
                                <input
                                    type="radio"
                                    name="gender"
                                    value="2"
                                    <?= (($old['gender'] ?? '') == '2') ? 'checked' : '' ?>>女性
                            </label>
                            <?php if(isset($errors['gender'])): ?>
                                <p class="error"><?= htmlspecialchars($errors['gender']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>お問い合わせ内容</label>
                        <div class="input-area">
                            <textarea name="content" maxlength="1000" required><?= htmlspecialchars($old['content'] ?? '') ?></textarea> <?php if(isset($errors['content'])): ?>
                                <p class="error"><?= htmlspecialchars($errors['content']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- ご要望 -->
                <div class="form-group">
                    <label>ご要望</label>
                    <div class="input-area">
                        <textarea name="request" maxlength="1000"><?= htmlspecialchars($old['request'] ?? '') ?></textarea>

                        <?php if(isset($errors['request'])): ?>
                            <p class="error"><?= htmlspecialchars($errors['request']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- お問い合わせ公開 -->
                <div class="publish-checkbox">
                    <label>
                        <input
                            type="checkbox"
                            name="display_flg"
                            value="1"
                            <?= isset($old['display_flg']) ? 'checked' : '' ?>
                        >
                        問い合わせ内容を公開する
                    </label>
                </div>

                <p class="confirm-message">
                    上記の内容でお間違いなければ、送信ボタンを押してください。
                </p>

                <div class="submit-area">
                    <input type="submit" value="送信">
                </div>
            </form>
        </div>
    </section>
</main>

<footer class="site-footer">
    <p>2022 ©Carecon</p>
</footer>

<script src="work.js"></script>

</body>
</html>