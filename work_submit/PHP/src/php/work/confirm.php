<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="./work.css">
</head>

<body>
    <?php
    $name = $_POST["name"];
    $detail = $_POST["detail"];
    function displayAge(){
        $age = $_POST["age"];
        switch ($age){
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
    function displayGender(){
        $gender = $_POST["gender"];
        if($gender == "male"){
            return "男性";
        }else{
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
                        echo $name;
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
                        echo $detail;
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