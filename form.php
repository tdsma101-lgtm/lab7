
<?php
header("Content-Type: text/plain; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $surname = trim($_POST["surname"] ?? "");
    $group = trim($_POST["group"] ?? "");

    if ($name && $surname && $group) {
        echo "Анкету успішно надіслано! Студент: $name $surname, група: $group";
    } else {
        echo "Заповніть усі поля!";
    }
} else {
    echo "Помилка запиту!";
}
?>
