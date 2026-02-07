<?php
    session_start();

    $ageOption = [
        "1" => '20歳未満',
        "2" => '20~29歳',
        "3" => '30~39歳',
        "4" => '40~49歳',
        "5" => '50~59歳',
        "6" => '60~69歳',
        "7" => '70歳以上'
    ];


    $form = $_SESSION['form'] ?? [
        'name' => '',
        'age' => '',
        'sex' => '',
        'inquiry' => '',
        ];

    $errors = $_SESSION['errors'] ?? [];

    unset($_SESSION['errors']);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $form['name'] = trim($_POST['name'] ?? '');
        $form['age'] = $_POST['age'] ?? '';
        $form['sex'] = $_POST['sex'] ?? '';
        $form['inquiry'] = trim($_POST['inquiry'] ?? '');

        // バリデーション
        $errors = [];

        if ($form['name'] === '') {
            $errors['name'] = 'この項目は必須です。';
        } elseif (mb_strlen($form['name'], 'UTF-8') > 30) {
            $errors['name'] = 'この項目は30文字以内で入力してください。';
        }

        if ($form['age'] === '') {
            $errors['age'] = 'この項目は必須です。';
        }

        if ($form['sex'] === '') {
            $errors['sex'] = 'この項目は必須です。';
        }

        if ($form['inquiry'] === '') {
            $errors['inquiry'] = 'この項目は必須です。';
        } elseif (mb_strlen($form['inquiry'], 'UTF-8') > 1000) {
            $errors['inquiry'] = 'この項目は1000文字以内で入力してください。';
        }

        // セッションに保存
        $_SESSION['form'] = $form;

        // 分岐
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            header('Location: index.php#section03');
            exit;
        }

        header('Location: confirmation.php');
        exit;
    }
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>株式会社LWF</title>
</head>
<body>
    <!--work_01-->
    <header>
        <nav id="head_container">
            <div class="head_logo">
                <p>株式会社LWF</p>
            </div>
            <div class="head_tab">
                <ul class="list_div">
                    <li><a href="#section01">果物のある生活</a></li>
                    <li><a href="#section02">果物紹介</a></li>
                    <li><a href="#section03">お問い合わせ</a></li>
                </ul>
            </div>
        </nav>
        <!--work_08(ハンバーガーメニュー)-->
        <div id="nav_drawer">
            <input id="nav_input" type="checkbox" class="nav_unshown">
            <label id="nav_open" for="nav_input">
                <span></span>
            </label>
            <label id="nav_close" for="nav_input"></label>
            <div id="nav_content">
                <ul class="nav_div">
                    <li class="nav_list"><a href="#section01">果物のある生活</a></li>
                    <li class="nav_list"><a href="#section02">果物紹介</a></li>
                    <li class="nav_list"><a href="#section03">お問い合わせ</a></li>
                </ul>
            </div>
        </div>
    </header>
    <!--work_02-->
    <main>
        <div class="main_img">
            <div class="textbox">
                <p id="img_text">果物のある生活を</p>
            </div>
        </div>
    <!--work_03-->
        <section class="section01">
            <h2  class="section01_title anchor" id="section01">果物のある生活</h2>
            <div class="card_container">
                <div class="card">
                    <div class="circle health_color" id="health_color">
                        <h2 class="health_text">健康</h2>
                    </div> 
                    <div class="card_body">
                        <div class="health_body">
                            <h3>健康的な生活の助けに</h3>
                            <div class="scroll_text">
                                <p>いつの時代も、健康の悩みは尽きないものです。</p>
                                <p>食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                                <p>そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                                <p>認知機能を向上させる<span>プラム</span>、がんを抑える<span>柑橘類</span>、胃腸の不快感を和らげる<span>キウイ</span>など挙げればきりがないほどです。</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="circle beauty_color" id="beauty_color">
                        <h2 class="beauty_text">美容</h2>
                    </div> 
                    <div class="card_body">
                        <div class="health_body">
                        <h3>内側からキレイに</h3>
                        <div class="scroll_text">
                            <p>果物には美容効果もあります。</p>
                            <p>酸化はシミ・シワ・たるみの原因になりますが、<span>ぶどう</span>に含まれるアントシアンは体の酸化を防ぎます。</p>
                            <p>ビタミンCたっぷりの<span>柿</span>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                            <p>知る人ぞ知る<span>カムカム</span>には、美白効果があるエラグ酸が含まれています。</p>
                            <p>色々な果物を調べてみるのも楽しめるかもしれません。</p>
                        </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="circle gift_color" id="gift_color">
                        <h2 class="gift_text">贈品</h2>
                    </div>
                    <div class="card_body">
                        <div class="health_body">
                            <h3>友達から大切な人まで</h3>
                            <div class="scroll_text">
                                <p>最近果物を食べましたか？</p>
                                <p>お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                                <p>日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                                <p>そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                                <p>何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!--work_04-->
        <section class="section02">
            <h2 class="section02_title anchor" id="section02">果物紹介</h2>
            <div class="gallery">
                <div class="gallery_fruit show_orange" id="gallery_orange">
                    <div class="fruit_img">
                        <img src="img/orange.jpg" alt="オレンジの画像">
                    </div>
                    <div class="fruit_text text_orange">
                        <div class="fruit_text_inner">
                            <h3>オレンジ</h3>
                            <h4>効能</h4>
                            <ul>
                                <li>豊富なビタミンCには美容効果がある</li>
                                <li>ビタミンの1種であるヘスベリジンは血液の流れを良くし、むくみを抑え代謝を良くする</li>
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
                </div>
                <div class="gallery_fruit" id="gallery_grape">
                    <div class="fruit_img">
                        <img src="img/grape.jpg" alt="ブドウの画像">
                    </div>
                    <div class="fruit_text text_grape">
                        <div class="fruit_text_inner">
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
                </div>
                <div class="gallery_fruit" id="gallery_strawberry">
                    <div class="fruit_img">
                        <img src="img/strawberry.jpg" alt="いちごの画像">
                    </div>
                    <div class="fruit_text text_strawberry">
                        <div class="fruit_text_inner">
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
            </div>
            <!--work_05-->
            <div class="fruit_slider">
                <div class="button_cover">
                    <div class="slider_button" id="orange"></div>
                </div>
                <div class="button_cover">
                    <div class="slider_button" id="grape"></div>
                </div>
                <div class="button_cover">
                    <div class="slider_button" id="strawberry"></div>
                </div>
            </div>
        </section>
        <!--work_06-->
        <section class="contact_section">
        <h2 class="contact_title anchor" id="section03">お問い合わせ</h2>
        <div class="contact_container">
            <form class="form_container" action="#section03" method="post">
            <div class="form_row">
                <div class="form_item">
                    <label class="form_item_text" for="name">お名前</label>
                </div>
                <div class="form_content">
                    <input
                        class="form_input <?= !empty($errors['name']) ? 'is-error' : '' ?>"
                        id="name"
                        type="text"
                        name="name"
                        value="<?= htmlspecialchars($form['name'], ENT_QUOTES, 'UTF-8') ?>"
                    >
                    <p class="form_text">例）山田 太郎</p>
                    <?php if (!empty($errors['name'])): ?>
                        <p class="error_text"><?= htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form_row">
                <div class="form_item">
                    <label class="form_item_text" for="age">ご年齢</label>
                </div>
                <div class="form_content">
                    <select class="select_age <?= !empty($errors['age']) ? 'is-error' : '' ?>" id="age" name="age">
                        <option value="">選択してください</option>
                        <?php foreach ($ageOption as $key => $value): ?>
                        <option
                            value="<?= htmlspecialchars($key, ENT_QUOTES, 'UTF-8') ?>"
                            <?= ($form['age'] === $key) ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (!empty($errors['age'])): ?>
                        <p class="error_text"><?= htmlspecialchars($errors['age'], ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="form_row sex_row">
                <div class="form_item">
                    <label class="form_item_text" for="sex">性別</label>
                </div>
                <div class="form_content">
                <div class="form_radio">
                    <label class="form_radio_man">
                    <input
                        type="radio"
                        id="man"
                        name="sex"
                        value="男性"
                        <?= ($form['sex'] === '男性') ? 'checked' : '' ?>
                    >
                    男性
                    </label>
                    <label class="form_radio_woman">
                    <input
                        type="radio"
                        id="woman"
                        name="sex"
                        value="女性"
                        <?= ($form['sex'] === '女性') ? 'checked' : '' ?>
                    >
                    女性
                    </label>
                </div>
                <?php if (!empty($errors['sex'])): ?>
                    <p class="error_text"><?= htmlspecialchars($errors['sex'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                </div>
            </div>
            <div class="form_row inquiry_row">
                <div class="form_item">
                <label class="form_item_text" for="inquiry">お問い合わせ内容</label>
                </div>
                <div class="form_content">
                <textarea
                    class="form_inquiry <?= !empty($errors['inquiry']) ? 'is-error' : '' ?>"
                    id="inquiry"
                    name="inquiry"
                ><?= htmlspecialchars($form['inquiry'], ENT_QUOTES, 'UTF-8') ?></textarea>

                <?php if (!empty($errors['inquiry'])): ?>
                    <p class="error_text"><?= htmlspecialchars($errors['inquiry'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>
                </div>
                </div>
                    <p class="check_text">上記内容で間違いなければ、送信ボタンを押してください。</p>
                <div class="submit_button">
                    <input type="submit" value="送信">
                </div>
            </form>
        </div>
    </section>
    </main>
    <!--work_07-->
    <footer>
        <p>2023 &copy; Carecon</p>
    </footer>
    <script src="work.js"></script>
</body>
</html>