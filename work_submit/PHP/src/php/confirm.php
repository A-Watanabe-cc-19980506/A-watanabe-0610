<?php
    $Flag = 0;
    if (!empty($_POST['confirm'])){ // 入力画面の値が空ではなかったら１に変更
        $Flag = 1;
    }elseif (!empty($_POST['submit'])){ // 送信画面の値が空じゃなかったら２に変更
        $Flag = 2;
    }else { 
        $Flag = 0; 
    }
    ?>
    <?php if ($Flag === 0) :?> <!-- 入力画面 -->
    <div class="inquiry">
        <form class="main_form" method="POST" action="confirm.php">
            <div>
                <!-- 名前 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong>お名前</strong>
                    </div>
                    <div class="form_content">
                        <input class="form_input" type="text" name="name" value="<?php if (!empty($_POST['name'])){ echo $_POST['name'];} ?>" maxlength="30" required><br>
                        <p class="form_text">例)山田 太郎</p>
                    </div>
                </div>
                <!-- 年齢 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong>ご年齢</strong>
                    </div>
                    <div class="form_content">
                        <select class="form_select" type="select" name="age" required>
                            <?php
                            $age = [
                                1 => "20歳未満",
                                2 => "20～29歳",
                                3 => "30～39歳",
                                4 => "40～49歳",
                                5 => "50～59歳",
                                6 => "60～69歳",
                                7 => "70歳以上",
                            ];
                            foreach ($age as $key => $value) {
                                $age .= "<option value=".$key;
                                $age .= ">".$value."</option>";
                            }
                            echo $age;
                            ?>
                        </select>
                    </div>
                </div>
                <!-- 性別 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong>性別</strong>
                    </div>
                    <div class="form_content">
                        <div>
                            <input class="form_radio" id="radio1" type="radio" name="gender" value="<?php if (!empty($_POST['gender'])){ echo $_POST['gender'];} ?>" required>
                            <label for="radio1">男性</label>
                        </div>
                        <div>
                            <input class="form_radio" id="radio2" type="radio" name="gender" value="<?php if (!empty($_POST['gender'])){ echo $_POST['gender'];} ?>" required>
                            <label for="radio2">女性</label>
                        </div>
                    </div>
                </div>
                <!-- お問い合わせ内容 -->
                <div class="form_row">
                    <div class="form_item">
                        <strong>お問い合わせ内容</strong>
                    </div>
                    <div class="form_content">
                        <textarea class="form_textarea" name="content" value="<?php if (!empty($_POST['content'])){ echo hsc($_POST['content']);} ?>" maxlength="1000" required></textarea>
                    </div>
                </div>
            </div>
            <p class="confirm_text">上記の内容でお間違いなければ、送信ボタンを押してください。</p>
            <div class="button_div">
                <input class="form_button" name="confirm" type="submit" value="送信">
            </div>
        </form>
        <?php endif; ?>