<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="./work.css">
</head>

<body>
    <?php
    $name = $_POST["name"];
    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $detail = $_POST["detail"];
    $ageDisp = "todo";
    $genderDisp = "todo test";

    ?>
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
                    echo $ageDisp;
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
                    echo $genderDisp;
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

</html>