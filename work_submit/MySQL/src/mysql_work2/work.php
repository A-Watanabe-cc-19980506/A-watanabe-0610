<?php
session_start();

// CSRFトークン
if (empty($_SESSION['csrf_token'])) {
    //ランダムのやつ
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$token = $_SESSION['csrf_token'];

$error = [];
$old = [];

// セッションにエラー情報がある場合は取り出す
if (!empty($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
if (!empty($_SESSION['form'])) {
    $old = $_SESSION['form'];
    unset($_SESSION['form']);
}


// POSTで送信された場合のバリデーション処理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        // トークンがないか違うときは処理を止める
        die('不正なアクセスです');
    }
    $old = $_POST; // 入力値を保持

    if (empty($_POST["name"])) {
        $error['name'] = "この項目は必須です。";
    } elseif (mb_strlen($_POST["name"]) > 30) {
        $error['name'] = "30文字以内で入力してください。";
    }

    if (empty($_POST["age"])) {
        $error['age'] = "この項目は必須です。";
    }

    if (empty($_POST["gender"])) {
        $error['gender'] = "この項目は必須です。";
    }

    if (empty($_POST["content"])) {
        $error['content'] = "この項目は必須です。";
    } elseif (mb_strlen($_POST["content"]) > 1000) {
        $error['content'] = "1000文字以内で入力してください。";
    }

    if (isset($_POST["request"]) && mb_strlen($_POST["request"]) > 1000) {
        $error['request'] = "ご要望は1000文字以内で入力してください。";
    }

    if (empty($error)) {
        $_SESSION['form'] = $_POST;
        header('Location: confirm.php');
        exit();
    }
    if (!empty($error)) {
        $_SESSION['error'] = $error;
        $_SESSION['form'] = $_POST; // 入力値も保存して戻す
        header('Location: work.php#inquiry-link');
        exit();
    }
}

// サニタイズ関数
function escapeHtml($str)
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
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
    <!--グローバルナビ-->
    <nav id="global-nav">
        <div class="logo-div">
            <p class="company-name">株式会社LWF</p>
        </div>
        <div class="main-nav">
            <ul class="link-nav">
                <li class="global-link">
                    <a href="#lwf-link" class="global-anchor">果物のある生活</a>
                </li>
                <li class="global-link">
                    <a href="#introduction-link" class="global-anchor">果物紹介</a>
                </li>
                <li class="global-link">
                    <a href="#inquiry-link" class="global-anchor">お問い合わせ</a>
                </li>
                <li class="global-link">
                    <a href="list.php" class="global-anchor">お問い合わせ一覧</a>
                </li>
            </ul>
        </div>
    </nav>
    <!--ハンバーガーメニュー-->
    <div id="ham-menu">
        <input id="ham-input" type="checkbox" class="ham-invisible">

        <!-- 開くボタン -->
        <label id="ham-open" for="ham-input">
            <span></span>
        </label>

        <!-- メニュー中身 -->
        <div id="ham-content">
            <ul class="link-nav">
                <li class="global-link">
                    <a href="#lwf-link" class="global-anchor">果物のある生活</a>
                </li>
                <li class="global-link">
                    <a href="#introduction-link" class="global-anchor">果物紹介</a>
                </li>
                <li class="global-link">
                    <a href="#inquiry-link" class="global-anchor">お問い合わせ</a>
                </li>
            </ul>
        </div>

        <!-- 背景（閉じる用） -->
        <label id="ham-close" for="ham-input" class="ham-bg"></label>
    </div>
    <!--メインコンテンツ-->
    <div id="main-contents">
        <div class="top-area">
            <div class="text-box">
                <p class="inner-text fade-in">果物のある生活を</p>
            </div>
        </div>
        <!--健康・美容・贈品のセクション-->
        <h2 id="lwf-link" class="sub-title">果物のある生活</h2>

        <div class="content-1">

            <!--health-->
            <div class="content-child">
                <div class="cc-title cc-color-health">
                    <h2 class="circle-title ct-effection-health">健康</h2>
                </div>
                <div>
                    <div class="explain-section">
                        <h3 class="explain-content">健康的な生活の助けに</h3>
                        <p class="text-content tx-effection">いつの時代も、健康の悩みは尽きないものです。</p>
                        <p class="text-content tx-effection">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。
                        </p>
                        <p class="text-content tx-effection">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                        <p class="text-content tx-effection">
                            認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
                        </p>
                    </div>
                </div>
            </div>

            <!--beauty-->
            <div class="content-child">
                <div class="cc-title cc-color-beauty">
                    <h2 class="circle-title ct-effection-beauty">美容</h2>
                </div>
                <div>
                    <div class="explain-section">
                        <h3 class="explain-content">内側からキレイに</h3>
                        <p class="text-content tx-effection">果物には美容効果もあります。</p>
                        <p class="text-content tx-effection">
                            酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。
                        </p>
                        <p class="text-content tx-effection">
                            ビタミンCたっぷりの柿は、肌ツヤをよくするコラーゲンを作りやすくします。
                        </p>
                        <p class="text-content tx-effection">
                            知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。
                        </p>
                        <p class="text-content tx-effection">色々な果物を調べてみるのも楽しめるかもしれません。</p>
                    </div>
                </div>
            </div>
            <!--gift-->
            <div class="content-child">
                <div class="cc-title cc-color-gift">
                    <h2 class="circle-title ct-effection-gift">贈品</h2>
                </div>
                <div>
                    <div class="explain-section">
                        <h3 class="explain-content">友達から大切な人まで</h3>
                        <p class="text-content tx-effection">最近果物を食べましたか？</p>
                        <p class="text-content tx-effection">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                        <p class="text-content tx-effection">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                        <p class="text-content tx-effection">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                        <p class="text-content tx-effection">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                    </div>
                </div>
            </div>
        </div>
        <!--gallery start-->
        <h2 id="introduction-link" class="sub-title">果物紹介</h2>
        <div class="gallery">
            <!--orange-->
            <div class="slider-div">
                <div class="photo-div">
                    <img class="photo" src="img/orange.jpg">
                </div>
                <div class="slider-content slider-orange">
                    <h3 class="content-title">オレンジ</h3>
                    <h4 class="content-subtitle">効能</h4>
                    <ul class="content-ul">
                        <li class="slider-text">豊富なビタミンCには美容効果がある</li>
                        <li class="slider-text">ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
                        <li class="slider-text">抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</li>
                    </ul>
                    <h4 class="content-subtitle">良いオレンジの選び方</h4>
                    <ul class="content-ul">
                        <li class="slider-text">濃いオレンジ色でツヤがある</li>
                        <li class="slider-text">持つと重量感がある</li>
                        <li class="slider-text">皮が薄めでなめらか</li>
                    </ul>
                </div>
            </div>
            <!--grape-->
            <div class="slider-div sd-hide">
                <div class="photo-div">
                    <img class="photo" src="img/grape.jpg">
                </div>
                <div class="slider-content slider-grape">
                    <h3 class="content-title">ブトウ</h3>
                    <h4 class="content-subtitle">効能</h4>
                    <ul class="content-ul">
                        <li class="slider-text">眼精疲労に効果があるアントシアンを多く含む</li>
                        <li class="slider-text">赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる</li>
                        <li class="slider-text">果実に多く含まれるブドウ糖には疲労回復効果がある</li>
                    </ul>
                    <h4 class="content-subtitle">良いブドウの選び方</h4>
                    <ul class="content-ul">
                        <li class="slider-text">軸がきれいな緑色をしている</li>
                        <li class="slider-text">皮にブルーム(白い粉)がついている</li>
                        <li class="slider-text">ハリがある</li>
                    </ul>
                </div>
            </div>
            <!--strawberry-->
            <div class="slider-div sd-hide">
                <div class="photo-div">
                    <img class="photo" src="img/strawberry.jpg">
                </div>
                <div class="slider-content slider-strawberry">
                    <h3 class="content-title">いちご</h3>
                    <h4 class="content-subtitle">効能</h4>
                    <ul class="content-ul">
                        <li class="slider-text">豊富なビタミンCには美容効果がある</li>
                        <li class="slider-text">貧血予防になる葉酸を含む</li>
                        <li class="slider-text">血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</li>
                    </ul>
                    <h4 class="content-subtitle">良いイチゴの選び方</h4>
                    <ul class="content-ul">
                        <li class="slider-text">ヘタがピンとしている</li>
                        <li class="slider-text">果実の先端まで赤い</li>
                        <li class="slider-text">甘い香りがする</li>
                    </ul>
                </div>
            </div>
        </div>
        <!--gallery end-->
        <!--gallery selection-->
        <div class="select-area">
            <div class="button-cover">
                <div class="select-button select-yellow"></div>
            </div>
            <div class="button-cover">
                <div class="select-button select-purple"></div>
            </div>
            <div class="button-cover">
                <div class="select-button select-red"></div>
            </div>
        </div>
        <!--inquiry-->
        <h2 id="inquiry-link" class="sub-title">お問い合わせ</h2>
        <div class="inquiry">
            <form id="main-form" action="confirm.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                <div class="form-contents">
                    <!-- お名前 -->
                    <div class="form-row">
                        <div class="form-item"><strong>お名前</strong></div>
                        <div class="edit-box">
                            <input class="form-input" type="text" name="name" maxlength="30" value="<?= escapeHtml($old['name'] ?? '') ?>" required>
                            <?php if (!empty($error['name'])): ?>
                                <p class="form-text" style="color:red;"><?= $error['name'] ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- ご年齢 -->
                    <div class="form-row">
                        <div class="form-item"><strong>ご年齢</strong></div>
                        <div class="edit-box">
                            <?php
                            $ages = [
                                "1" => "20歳未満",
                                "2" => "20〜29歳",
                                "3" => "30〜39歳",
                                "4" => "40〜49歳",
                                "5" => "50〜59歳",
                                "6" => "60〜69歳",
                                "7" => "70歳以上"
                            ];
                            ?>
                            <select class="form-select" name="age" required>
                                <option value="">選択してください</option>
                                <?php foreach ($ages as $key => $label): ?>
                                    <option value="<?= $key ?>" <?= (isset($old['age']) && $old['age'] == $key) ? 'selected' : '' ?>>
                                        <?= $label ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (!empty($error['age'])): ?>
                                <p class="form-text" style="color:red;"><?= $error['age'] ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- 性別 -->
                    <div class="form-row">
                        <div class="form-item"><strong>性別</strong></div>
                        <div class="edit-box">
                            <div>
                                <input type="radio" id="male" name="gender" value="1" required <?= (isset($old['gender']) && $old['gender'] === '1') ? 'checked' : '' ?>>
                                <label for="male">男性</label>
                            </div>
                            <div>
                                <input type="radio" id="female" name="gender" value="2" <?= (isset($old['gender']) && $old['gender'] === '2') ? 'checked' : '' ?>>
                                <label for="female">女性</label>
                            </div>
                            <?php if (!empty($error['gender'])): ?>
                                <p class="form-text" style="color:red;"><?= $error['gender'] ?></p>
                            <?php endif; ?>
                        </div>
                    </div>


                    <!-- お問い合わせ内容 -->
                    <div class="form-row">
                        <div class="form-item"><strong>お問い合わせ内容</strong></div>
                        <div class="edit-box">
                            <textarea class="form-textarea" name="content" maxlength="1000" required><?= escapeHtml($old['content'] ?? '') ?></textarea>
                            <?php if (!empty($error['content'])): ?>
                                <p class="form-text" style="color:red;"><?= $error['content'] ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- ご要望 -->
                    <div class="form-row">
                        <div class="form-item"><strong>ご要望</strong></div>
                        <div class="edit-box">
                            <textarea class="form-textarea" name="request" maxlength="1000"><?= escapeHtml($old['request'] ?? '') ?></textarea>
                            <?php if (!empty($error['request'])): ?>
                                <p class="form-text" style="color:red;"><?= $error['request'] ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- お問い合わせ内容の公開　-->
                <div style="width: 100%; height: 50px; text-align: center;">
                    <input type="hidden" name="display_flg" value="0">
                    <div style="width: 500px; margin: 20px auto;">
                        <input style="transform:scale(1);" type="checkbox" name="display_flg" value="1">
                        <p style="font-family: Serif; display:inline;">問い合わせ内容を公開する</p>
                    </div>
                </div>

                <!-- 送信 -->
                <p class="confirm-text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
                <div class="button-div">
                    <input class="form-button" type="submit" value="送信">
                </div>
            </form>
        </div>
        <footer>
            <p class="footer-text">2022 ©Carecon</p>
        </footer>
    </div>
    <script src="work.js"></script>
</body>

</html>