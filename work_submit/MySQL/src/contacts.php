<?php
session_start();
// if ($_SERVER["REQUEST_METHOD"] != "POST") {
//     session_unset();
//     session_destroy();
//     header("Location: work.php");
//     exit;
// }
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="./css/contacts.css">
    <title>お問い合わせ-一覧</title>
</head>

<body>
    <div class="index">No.1</div>
    <div>
        <form class="submit-form" method="post" action="finished.php">
            <table>
                <tr>
                    <th>
                        <div class="th-text">
                            年齢
                        </div>
                    </th>
                    <td class="td-age">
                        <div class="td-text td-age">
                            xx
                        </div>
                    </td>
                    <th>
                        <div class="th-text">
                            性別
                        </div>
                    </th>
                    <td class="td-gender">
                        <div class="td-text">
                            xx
                        </div>
                    </td>
                    <th>
                        <div class="th-text">
                            質問
                        </div>
                    </th>
                    <td>
                        <div class="td-text">
                            xx
                        </div>
                    </td>
                </tr>
            </table>
        </form>
    </div>
    <div class="back-link">
        <a href="work.php">メインページに戻る</a>
    </div>
</body>

</html>