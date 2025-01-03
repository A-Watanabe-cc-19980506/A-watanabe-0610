<?php
$dsn = "mysql:host=db;dbname=database;charset=utf8mb4";
$username = "user";
$password = "password";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 接続成功をサーバーログに記録
    error_log("success to connect to db");
} catch (PDOException $e) {
    die("failed to connect to db: " . $e->getMessage());
}

function createContact(
    PDO $pdo,
    string $name,
    string $age,
    string $gender,
    string $question,
    string $display_flg,
    ?string $request
){
    // ageが数値であることを確認
    if (!is_numeric($age)) {
        throw new InvalidArgumentException("Age must be a numeric value.");
    }
    // genderが数値であることを確認
    if (!is_numeric($gender)) {
        throw new InvalidArgumentException("Gender must be a numeric value.");
    }

    // 数値としてキャスト
    $age = (int)$age;
    $gender = (int)$gender;

    // display_flg を true/false に変換
    $display_flg = $display_flg === "1";

    try {
        $sql = <<<SQL
            INSERT INTO contact_info (name, age, gender, question, display_flg, request)
            VALUES (:name, :age, :gender, :question, :display_flg, :request)
            SQL;
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([
            ":name" => $name,
            ":age" => $age,
            ":gender" => $gender,
            ":question" => $question,
            ":display_flg" => (int)$display_flg,
            ":request" => $request,
        ]);
    }catch (PDOException $e) {
        error_log("failed to create contact_info: " . $e->getMessage());
        return false;
    }
}

function getContactList(PDO $pdo) {
    try {
        $sql = <<<SQL
        SELECT id, name, age, gender, question, display_flg, request
        FROM contact_info
        WHERE display_flg = true;
        SQL;
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("failed to fetch contacts: " . $e->getMessage());
        return []; 
    }
}
?>
