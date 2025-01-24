<?php
session_start(); // セッションを開始

// フォームの入力データをセッションから取得
$form_name = $_SESSION['form_data']['name'];
$form_inquiry = $_SESSION['form_data']['inquiry'];
$form_gender = $_SESSION['form_data']['gender'];
$form_age = $_SESSION['form_data']['age'] ?? '';
$error_name = $_SESSION['error']['name'];
$error_inquiry = $_SESSION['error']['inquiry'];
$error_gender = $_SESSION['error']['gender'];



if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    unset($_SESSION['error']);
    unset($_SESSION['form_data']); // エラーセッションを削除
}


// TODO: 確認画面から「戻る」ボタン押下で戻ってきた場合、フォームの入力値を表示する

?>


<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/PHPproject.css">
    <title>株式会社LWF</title>
</head>

<body>
    <div class="fruits_page_all">
        <div class="hamburger" onclick="toggleMenu()">
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
        </div>
        <div class="overlay" id="overlay"></div>


        <div class="menu" id="menu">
            <ul class="hamburger_menu">
                <li class="hamburger_menu_link"><a href="#fruits_merits"
                        class="font_change fruits_humberger">果物のある生活</a>
                </li>
                <li class="hamburger_menu_link"><a href="#fruits_introduce"
                        class="font_change fruits_humberger">果物紹介</a>
                </li>
                <li class="hamburger_menu_link"><a href="#fruits_contact"
                        class="font_change fruits_humberger">お問い合わせ</a>
                </li>
            </ul>
        </div>
    </div>

    <nav class="fruits_header">
        <p class="font_change fruits_company">株式会社LWF</p>
        <div class="fruits_about">
            <a href="#fruits_merits" class="font_change fruits_select" id="link_fruits_merits">果物のある生活</a>
            <a href="#fruits_introduce" class="font_change fruits_select" id="link_fruits_introduce">果物紹介</a>
            <a href="#fruits_contact" class="font_change fruits_select">お問い合わせ</a>
        </div>
    </nav>
    <div class="fruits_promote">
        <h1 class="font_change fruits_main_img_txt">果物のある生活を</h1>
    </div>
    <h2 class="fruits_sub_ttl" id="fruits_merits">果物のある生活</h2>
    <div class="fruits_merits">


        <div class="fruits_merit">
            <h2 class="font_change circle fruits_main_ttl1">健康</h2>
            <h3 class="fruits_metit_sub_ttl">健康的な生活の助けに</h3>
            <div class="font_change fruits_merit_dtl">
                <p class="fruits_merit_dtl">いつの時代も、健康の悩みは尽きないものです。</p>
                <p class="fruits_merit_dtl">食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。</p>
                <p class="fruits_merit_dtl">そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。</p>
                <p class="fruits_merit_dtl">
                    認知機能を向上させる<strong>プラム、</strong>がんを抑える<strong>柑橘類、</strong>胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
                </p>

            </div>
        </div>
        <div class="fruits_merit">
            <h2 class="font_change circle fruits_main_ttl2">美容</h2>
            <h3 class="fruits_metit_sub_ttl">内側からキレイに</h3>
            <div class="font_change fruits_merit_dtl">
                <p class="fruits_merit_dtl">果物には美容効果もあります。</p>
                <p class="fruits_merit_dtl">酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。</p>
                <p class="fruits_merit_dtl">ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。</p>
                <p class="fruits_merit_dtl">知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。</p>
                <p class="fruits_merit_dtl">色々な果物を調べてみるのも楽しめるかもしれません。</p>
            </div>
        </div>
        <div class="fruits_merit">
            <h2 class="font_change circle fruits_main_ttl3">贈品</h2>
            <h3 class="fruits_metit_sub_ttl">友達から大切な人まで</h3>
            <div class="font_change fruits_merit_dtl">
                <p class="fruits_merit_dtl">最近果物を食べましたか？</p>
                <p class="fruits_merit_dtl">お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。</p>
                <p class="fruits_merit_dtl">日常的に買う人でない限り、果物には少し特別感があるでしょう。</p>
                <p class="fruits_merit_dtl">そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。</p>
                <p class="fruits_merit_dtl">何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。</p>

            </div>
        </div>
    </div>


    <h2 class="fruits_sub_ttl" id="fruits_introduce">果物紹介</h2>
    <div class="fruits_introduce" id="showOrange" style!="display: none;">
        <div class="fruits_introduce_img">
            <img src="img/orange.jpg" class="img_fruits">
        </div>
        <div class="orange orange fruits_introduce_content">
            <h1 class="font_change fruits_introduce_dtl_ttl">オレンジ</h1>
            <h2 class="font_change fruits_introduce_ttl_sub">効能</h2>
            <p class="font_change fruits_introduce_dtl_txt">
                豊富なビタミンCには美容効果がある<br>
                ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする<br>
                抗酸化作用のあるβカロテンを多く含み、がん予防効果がある</p>

            <h2 class="font_change fruits_introduce_ttl_sub">良いオレンジの選び方</h2>
            <p class="font_change fruits_introduce_dtl_txt">濃いオレンジ色でツヤがある<br>
                持つと重量感がある<br>
                皮が薄めでなめらか</p>
        </div>
    </div>
    <div class="fruits_introduce" id="showGrape" style="display: none;">
        <div class="fruits_introduce_img">
            <img src="img/grape.jpg" alt="" class="img_fruits">
        </div>
        <div class="grape fruits_introduce_content">
            <h1 class="font_change fruits_introduce_dtl_ttl">ブドウ</h1>
            <h2 class="font_change fruits_introduce_ttl_sub">効能</h2>
            <p class="font_change fruits_introduce_dtl_txt">
                豊眼精疲労に効果があるアントシアンを多く含む<br>
                赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる<br>
                果実に多く含まれるブドウ糖には疲労回復効果がある</p>

            <h2 class="font_change fruits_introduce_ttl_sub">良いブドウの選び方</h2>
            <p class="font_change fruits_introduce_dtl_txt">濃いオレンジ色でツヤがある
                軸がきれいな緑色をしている<br>
                皮にブルーム(白い粉)がついている<br>
                ハリがある</p>
        </div>
    </div>
    <div class="fruits_introduce" id="showStrawberry" style="display: none;">
        <div class="fruits_introduce_img">
            <img src="img/strawberry.jpg" alt="" class="img_fruits">
        </div>
        <div class="strawberry fruits_introduce_content">
            <h1 class="font_change fruits_introduce_dtl_ttl">イチゴ</h1>
            <h2 class="font_change fruits_introduce_ttl_sub">効能</h2>
            <p class="font_change fruits_introduce_dtl_txt">
                豊富なビタミンCには美容効果がある<br>
                貧血予防になる葉酸を含む<br>
                血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む</p>

            <h2 class="font_change fruits_introduce_ttl_sub">良いイチゴの選び方</h2>
            <p class="font_change fruits_introduce_dtl_txt">
                ヘタがピンとしている<br>
                果実の先端まで赤い<br>
                甘い香りがする</p>
        </div>
    </div>
    </div>
    <div class="fruits_introduce_btn">
        <button class="fruits_btn orange_btn" id="orangeButton"></button>
        <button class="fruits_btn grape_btn" id="grapeButton"></button>
        <button class="fruits_btn strawberry_btn" id="strawberryButton"></button>
    </div>





    <div class="contact" id="fruits_contact">
        <h2 class="fruits_sub_ttl">お問い合わせ</h2>
        <form method="post" action="/contactform/confirm.php">
            <table class="fruits_contact_table">
                <tbody>
                    <tr class="table_tr">
                        <th class="font_change table_th">
                            お名前
                        </th>
                        <td class="table_td">
                            <input type="text" id="name" name="name" class="contact_input shorter" value="<?php echo htmlspecialchars($form_name, ENT_QUOTES, 'UTF-8'); ?>" required maxlength="30"><br>
                            <small class="error" style="color: red;"><?= htmlspecialchars($error_name, ENT_QUOTES, 'UTF-8') ?></small>
                        </td>
                    </tr>
                    <tr class="table_tr">
                        <th class="font_change table_th">
                            ご年齢
                        </th>
                        <td class="table_td">
                            <?php
                            $ageselected = [
                                "20歳未満",
                                "20～29歳",
                                "30～39歳",
                                "40～49歳",
                                "50～59歳",
                                "60～69歳",
                                "70歳以上",
                            ];
                            $selected_age = $_SESSION['form_data']['age'] ?? '';
                            ?>
                            <select name="age" id="age" class="contact_input shorter">
                                <?php foreach ($ageselected as $value): ?>
                                    <option value="<?= htmlspecialchars($value); ?>"
                                        <?= $value === $selected_age ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($value); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr class="table_tr">
                        <th class="font_change table_th">
                            性別
                        </th>
                        <td class="table_td">
                            <label for="male">
                                <input type="radio" name="gender" value="男性"
                                    <?php echo ($form_gender === '男性') ? 'checked' : ''; ?> required id='male'>男性
                            </label><br>
                            <label for="female">
                                <input type="radio" name="gender" value="女性"
                                    <?php echo ($form_gender === '女性') ? 'checked' : ''; ?> id='female'>女性
                            </label><br>
                            <?php if (empty($form_gender)): ?>
                                <small class="error" style="color: red;"><?= htmlspecialchars($error_gender, ENT_QUOTES, 'UTF-8') ?></small>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr class="table_tr">
                        <th class="font_change table_th">
                            お問い合わせ内容
                        </th>
                        <td class="table_td">
                            <textarea id="inquiry" name="inquiry" class="contact_input taller" required maxlength="1000"><?php echo htmlspecialchars($_POST['inquiry'], ENT_QUOTES, 'UTF-8'); ?></textarea><br>
                            <small class="error" style="color: red;"><?= htmlspecialchars($error_inquiry, ENT_QUOTES, 'UTF-8') ?></small>

                        </td>
                    </tr>
                </tbody>
            </table>
            <p class="font_change">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <input type="submit" value="送信">
        </form>
    </div>

    <footer class="Carecon_footer">
        <p class="font_change tsuba">2022 ©Carecon</p>
    </footer>
</body>
<script src="js/handson.js"></script>

</html>