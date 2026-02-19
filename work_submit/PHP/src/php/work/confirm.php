<?php
    session_start();
    $_SESSION["name"] = $_POST["name"];
    $_SESSION["age"] = $_POST["age"];
    $_SESSION["gender"] = $_POST["gender"];
    $_SESSION["detail"] = $_POST["detail"];
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="./work.css">
</head>

<body>
    <?php

    function validateInput($pRequired, $pMaxLength, $pValue)
    {
        if ($pRequired && empty($pValue)) {
            return false;
        }
        if ($pMaxLength != null && mb_strlen($pValue) > $pMaxLength) {
            return false;
        }
        return true;
    }

    function returnErrorMsg($pTarget, $pMaxLength, $pValue, $pFieldId) {
        if(empty($pValue)){
            $errorMessage = "{$pTarget}は必須です。";
        } else{
            $errorMessage = "{$pTarget}は{$pMaxLength}桁以内で入力してください。";
        }
        $_SESSION["errorMessage"] = $errorMessage;
        $_SESSION["errorField"] = $pFieldId;
        header("Location: work.php");
        exit;
    }

    function displayName()
    {
        $name = $_POST["name"];
        if (!validateInput(true, 30, $name)) {
            returnErrorMsg("お名前", 30, $name, "input-name");
        }
        return htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    }
    function displayDetail()
    {
        $detail = $_POST["detail"];
        if (!validateInput(true, 1000, $detail)) {
            returnErrorMsg("お問い合わせ内容", 1000, $detail, "input-detail");
        }
        return htmlspecialchars($detail, ENT_QUOTES, 'UTF-8');
    }
    function displayAge()
    {
        $age = $_POST["age"];
        if (!validateInput(true, null, $age)) {
            returnErrorMsg("ご年齢", null, $age, "combo-age");
        }
        switch ($age) {
            case 0:
                return "20歳未満";
                break;
            case 1:
                return "20~29歳";
                break;
            case 2:
                return "30~39歳";
                break;
            case 3:
                return "40~49歳";
                break;
            case 4:
                return "50~59歳";
                break;
            case 5:
                return "60~69歳";
                break;
            case 6:
                return "70歳以上";
                break;
        }
    }
    function displayGender()
    {
        $gender = $_POST["gender"];
        if (!validateInput(true, null, $gender)) {
            returnErrorMsg("性別", null, $gender, "male");
        }
        if ($gender == "male") {
            return "男性";
        } else {
            return "女性";
        }
    }

    ?>
    <form class="submit-form" method="post" action="finished.php">
        <table>
            <tr>
                <th>
                    <p class="form-label">お名前</p>
                </th>
                <td>
                    <div class="form-field">
                        <?php
                        echo displayName();
                        ?>
                    </div>
                </td>
            </tr>
            <tr>
                <th>
                    <p class="form-label">ご年齢</p>
                </th>
                <td>
                    <div class="form-field">
                        <?php
                        echo displayAge();
                        ?>
                    </div>
                </td>
            </tr>
            <tr>
                <th>
                    <p class="form-label">性別</p>
                </th>
                <td>
                    <div class="form-field">
                        <?php
                        echo displayGender();
                        ?>
                    </div>
                </td>
            </tr>
            <tr>
                <th>
                    <p class="form-label">お問い合わせ内容</p>
                </th>
                <td>
                    <div class="form-field">
                        <?php
                        echo displayDetail();
                        ?>
                    </div>
                </td>
            </tr>
        </table>
        <p class="contact-describe">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
        <div class="index-button">
            <button id="btn-send" type="submit" class="button">送信</button>
            <button id="btn-back" type="button" class="button">戻る</button>
        </div>
    </form>
    <script src="confirm.js"></script>
</body>

</html>