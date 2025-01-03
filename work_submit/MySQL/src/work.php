<?php
include "constants.php";

session_start();

// セッションからエラーメッセージや入力値を取得
$errors = $_SESSION["errors"] ?? [];
$old = $_SESSION["old"] ?? [];

// セッションデータをクリア
unset($_SESSION["errors"]);
unset($_SESSION["old"]);

?>

<html>
  <head>
    <title>株式会社LWF</title>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="work.css" />
    <meta
      name="viewport"
      content="width=device-width,initial-scale=1.0,minimum-scale=1.0"
    />
  </head>
  <body>
    <nav class="global-nav">
      <div class="global-nav__logo">
        <p class="global-nav__company-name">株式会社LWF</p>
      </div>
      <div class="global-nav__menu">
        <ul class="global-nav__links">
          <li class="global-nav__link-item">
            <a href="#lwf_link" class="global-nav__link">果物のある生活</a>
          </li>
          <li class="global-nav__link-item">
            <a href="#introduction_link" class="global-nav__link">果物紹介</a>
          </li>
          <li class="global-nav__link-item">
            <a href="#inquiry_link" class="global-nav__link">お問い合わせ</a>
          </li>
          <li class="global-nav__link-item">
            <a href="./question_list.php" class="global-nav__link">お問い合わせ一覧</a>
          </li>
        </ul>
      </div>
    </nav>
    <div class="nav-drawer">
      <input
        id="nav-drawer__input"
        type="checkbox"
        class="nav-drawer__checkbox"
      />
      <label for="nav-drawer__input" class="nav-drawer__open">
        <span class="nav-drawer__icon"></span>
      </label>
      <label for="nav-drawer__input" class="nav-drawer__close"></label>
      <div class="nav-drawer__content">
        <ul class="nav-drawer__links">
          <li class="nav-drawer__link-item">
            <a href="#lwf_link" class="nav-drawer__link">果物のある生活</a>
          </li>
          <li class="nav-drawer__link-item">
            <a href="#introduction_link" class="nav-drawer__link">果物紹介</a>
          </li>
          <li class="nav-drawer__link-item">
            <a href="#inquiry_link" class="nav-drawer__link">お問い合わせ</a>
          </li>
        </ul>
      </div>
    </div>
    <main>
      <div class="top-area">
        <div class="top-area__text-box">
          <p class="top-area__text">果物のある生活を</p>
        </div>
      </div>
      <div class="main-content">
        <h2 id="lwf_link" class="content__title">果物のある生活</h2>
        <div class="main-content__sections">
          <div class="section section--health">
            <div class="section__header section--health__header">
              <h2 class="section__title">健康</h2>
            </div>
            <div class="section__body">
              <div class="section__explanation">
                <h3 class="section__subtitle">健康的な生活の助けに</h3>
                <p class="section__text">
                  いつの時代も、健康の悩みは尽きないものです。
                </p>
                <p class="section__text">
                  食事、運動、睡眠などに気を遣っても、日々の生活に追われてなかなかリズムを守れないという方も多いのではないでしょうか。
                </p>
                <p class="section__text">
                  そんなあなたにおススメしたいのが、食事に果物を一品足す習慣です。
                </p>
                <p class="section__text">
                  認知機能を向上させる<strong>プラム</strong>、がんを抑える<strong>柑橘類</strong>、胃腸の不快感を和らげる<strong>キウイ</strong>など挙げればきりがないほどです。
                </p>
              </div>
            </div>
          </div>
          <div class="section section--beauty">
            <div class="section__header section--beauty__header">
              <h2 class="section__title">美容</h2>
            </div>
            <div class="section__body">
              <h3 class="section__subtitle">内側からキレイに</h3>
              <div class="section__explanation">
                <p class="section__text">果物には美容効果もあります。</p>
                <p class="section__text">
                  酸化はシミ・シワ・たるみの原因になりますが、<strong>ぶどう</strong>に含まれるアントシアンは体の酸化を防ぎます。
                </p>
                <p class="section__text">
                  ビタミンCたっぷりの<strong>柿</strong>は、肌ツヤをよくするコラーゲンを作りやすくします。
                </p>
                <p class="section__text">
                  知る人ぞ知る<strong>カムカム</strong>には、美白効果があるエラグ酸が含まれています。
                </p>
                <p class="section__text">
                  色々な果物を調べてみるのも楽しめるかもしれません。
                </p>
              </div>
            </div>
          </div>
          <div class="section section--gift">
            <div class="section__header section--gift__header">
              <h2 class="section__title">贈品</h2>
            </div>
            <div class="section__body">
              <div class="section__explanation">
                <h3 class="section__subtitle">友達から大切な人まで</h3>
                <p class="section__text">最近果物を食べましたか？</p>
                <p class="section__text">
                  お祝い事や自分へのご褒美以外に、果物を食べる機会はあまりないと思います。
                </p>
                <p class="section__text">
                  日常的に買う人でない限り、果物には少し特別感があるでしょう。
                </p>
                <p class="section__text">
                  そんな果物を、あなたの友人や大切な人に贈ってみてはいかがですか。
                </p>
                <p class="section__text">
                  何気ない日常でも、特別なお祝いでも、きっと喜ばれるでしょう。
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="fruit-gallery-section">
        <h2 id="introduction_link" class="content__title">果物紹介</h2>
        <div class="gallery">
          <div class="gallery__item gallery__item--orange active">
            <div class="gallery__image-wrapper">
              <img class="gallery__image" src="img/orange.jpg" alt="オレンジ" />
            </div>
            <div class="gallery__content gallery__content--orange">
              <h3 class="gallery__content-title">オレンジ</h3>
              <h4 class="gallery__content-subtitle">効能</h4>
              <ul class="gallery__list">
                <li class="gallery__list-item">
                  豊富なビタミンCには美容効果がある
                </li>
                <li class="gallery__list-item">
                  ビタミンの1種であるヘスペリジンは血液の流れを良くし、むくみを抑え代謝を良くする
                </li>
                <li class="gallery__list-item">
                  抗酸化作用のあるβカロテンを多く含み、がん予防効果がある
                </li>
              </ul>
              <h4 class="gallery__content-subtitle">良いオレンジの選び方</h4>
              <ul class="gallery__list">
                <li class="gallery__list-item">濃いオレンジ色でツヤがある</li>
                <li class="gallery__list-item">持つと重量感がある</li>
                <li class="gallery__list-item">皮が薄めでなめらか</li>
              </ul>
            </div>
          </div>

          <div class="gallery__item gallery__item--grape">
            <div class="gallery__image-wrapper">
              <img class="gallery__image" src="img/grape.jpg" alt="ブドウ" />
            </div>
            <div class="gallery__content gallery__content--grape">
              <h3 class="gallery__content-title">ブドウ</h3>
              <h4 class="gallery__content-subtitle">効能</h4>
              <ul class="gallery__list">
                <li class="gallery__list-item">
                  眼精疲労に効果があるアントシアンを多く含む
                </li>
                <li class="gallery__list-item">
                  赤ブドウに含まれるレスベラトロールは発がん抑制作用があるとされる
                </li>
                <li class="gallery__list-item">
                  果実に多く含まれるブドウ糖には疲労回復効果がある
                </li>
              </ul>
              <h4 class="gallery__content-subtitle">良いブドウの選び方</h4>
              <ul class="gallery__list">
                <li class="gallery__list-item">軸がきれいな緑色をしている</li>
                <li class="gallery__list-item">
                  皮にブルーム(白い粉)がついている
                </li>
                <li class="gallery__list-item">ハリがある</li>
              </ul>
            </div>
          </div>

          <div class="gallery__item gallery__item--strawberry">
            <div class="gallery__image-wrapper">
              <img
                class="gallery__image"
                src="img/strawberry.jpg"
                alt="イチゴ"
              />
            </div>
            <div class="gallery__content gallery__content--strawberry">
              <h3 class="gallery__content-title">イチゴ</h3>
              <h4 class="gallery__content-subtitle">効能</h4>
              <ul class="gallery__list">
                <li class="gallery__list-item">
                  豊富なビタミンCには美容効果がある
                </li>
                <li class="gallery__list-item">貧血予防になる葉酸を含む</li>
                <li class="gallery__list-item">
                  血糖値の上昇やコレステロールの吸収を抑えるペクチンを含む
                </li>
              </ul>
              <h4 class="gallery__content-subtitle">良いイチゴの選び方</h4>
              <ul class="gallery__list">
                <li class="gallery__list-item">ヘタがピンとしている</li>
                <li class="gallery__list-item">果実の先端まで赤い</li>
                <li class="gallery__list-item">甘い香りがする</li>
              </ul>
            </div>
          </div>
        </div>

        <div class="fruit-gallery-section__select-area">
          <div class="fruit-gallery-section__button-wrapper">
            <div
              class="fruit-gallery-section__button fruit-gallery-section__button--1"
            ></div>
          </div>
          <div class="fruit-gallery-section__button-wrapper">
            <div
              class="fruit-gallery-section__button fruit-gallery-section__button--2"
            ></div>
          </div>
          <div class="fruit-gallery-section__button-wrapper">
            <div
              class="fruit-gallery-section__button fruit-gallery-section__button--3"
            ></div>
          </div>
        </div>
      </div>

      <div id="inquiry_link" class="inquiry">
        <h2 class="content__title">お問い合わせ</h2>
        <form action="contact_handler.php" method="post" class="inquiry__form">
          <div class="inquiry__form-group">
            <div class="inquiry__form-item">
              <div class="inquiry__form-label-container">
                <strong class="inquiry__form-label">お名前</strong>
              </div>
              <div class="inquiry__form-input-container">
                <input
                  id="name"
                  type="text"
                  name="name"
                  value="<?php echo htmlspecialchars($old["name"] ?? "", ENT_QUOTES, "UTF-8"); ?>"
                  class="inquiry__form-input"
                  required
                  maxlength="30"
                />
                <?php if (!empty($errors["name"])): ?>
                    <p class="error_msg"><?php echo htmlspecialchars($errors["name"], ENT_QUOTES, "UTF-8"); ?></p>
                <?php else: ?>
                  <p class="inquiry__form-text">例)山田 太郎</p>
                <?php endif; ?>
              </div>
            </div>
            <div class="inquiry__form-item">
              <div class="inquiry__form-label-container">
                <strong class="inquiry__form-label">ご年齢</strong>
              </div>
              <div class="inquiry__form-input-container">
                <select
                  class="inquiry__form-select"
                  type="select"
                  name="age"
                  value="<?php echo htmlspecialchars($old["age"] ?? "1", ENT_QUOTES, "UTF-8"); ?>"
                  required
                >
                  <?php
                    foreach($OPTIONS as $value => $label) {
                      echo "<option value=\"$value\">$label</option>";
                    }
                  ?>
                </select>
                <?php if (!empty($errors["age"])): ?>
                    <p class="error_msg"><?php echo htmlspecialchars($errors["age"], ENT_QUOTES, "UTF-8"); ?></p>
                <?php endif; ?>
              </div>
            </div>
            <div class="inquiry__form-item">
              <div class="inquiry__form-label-container">
                <strong class="inquiry__form-label">性別</strong>
              </div>
              <div class="inquiry__form-input-container">
                <div>
                  <input
                    class="inquiry__form-radio"
                    id="radio1"
                    type="radio"
                    name="gender"
                    value="1"
                    required
                    <?php echo $old["gender"] === "1" ? "checked" : ""; ?>
                    /><label for="radio1">男性</label>
                </div>
                <div>
                  <input
                    class="inquiry__form-radio"
                    id="radio2"
                    type="radio"
                    name="gender"
                    value="2"
                    <?php echo $old["gender"]  === "2" ? "checked" : ""; ?>
                  /><label for="radio2">女性</label>
                </div>
                <?php if (!empty($errors["gender"])): ?>
                    <p class="error_msg"><?php echo htmlspecialchars($errors["gender"], ENT_QUOTES, "UTF-8"); ?></p>
                <?php endif; ?>
              </div>
            </div>
            <div class="inquiry__form-item">
              <div class="inquiry__form-label-container">
                <strong class="inquiry__form-label">お問い合わせ内容</strong>
              </div>
              <div class="inquiry__form-input-container">
                <textarea
                  class="inquiry__form-textarea"
                  name="content"
                  required
                  maxlength="1000"
                ><?php echo htmlspecialchars($old["content"] ?? "", ENT_QUOTES, "UTF-8"); ?></textarea>
                <?php if (!empty($errors["content"])): ?>
                    <p class="error_msg"><?php echo htmlspecialchars($errors["content"], ENT_QUOTES, "UTF-8"); ?></p>
                <?php endif; ?>
              </div>
            </div>
            <div class="inquiry__form-item">
              <div class="inquiry__form-label-container">
                <strong class="inquiry__form-label">ご要望</strong>
              </div>
              <div class="inquiry__form-input-container">
                <textarea
                  class="inquiry__form-textarea"
                  name="request"
                  maxlength="1000"
                ><?php echo htmlspecialchars($old["request"] ?? "", ENT_QUOTES, "UTF-8"); ?></textarea>
                <?php if (!empty($errors["request"])): ?>
                    <p class="error_msg"><?php echo htmlspecialchars($errors["request"], ENT_QUOTES, "UTF-8"); ?></p>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <div style="width: 100%; height: 50px; text-align: center">
            <div style="width: 500px; margin: 20px auto">
              <input type="checkbox" name="display_flg" value="1">
              <p style="display: inline;">問い合わせ内容を公開する</p>
            </div>
          </div>
          <div class="inquiry__form-submit">
            <p class="inquiry__confirm-text">
              上記の内容でお間違いなければ、送信ボタンを押してください。
            </p>
            <div class="inquiry__form-button-container">
              <button class="inquiry__form-button" type="submit">送信</button>
            </div>
          </div>
        </form>
      </div>
    </main>
    <footer>
      <p class="footer__text">2022 ©Carecon</p>
    </footer>
    <!-- スクリプト -->
    <script src="work.js"></script>
  </body>
</html>