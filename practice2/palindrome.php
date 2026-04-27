<?php
include "db.php";

$name = $_POST['name'];
$word = $_POST['word'];

function isPalindrome($word) {
    $len = 0;
    while (isset($word[$len])) $len++;

    for ($i = 0; $i < $len / 2; $i++) {
        if ($word[$i] != $word[$len - $i - 1]) return false;
    }
    return true;
}

if (isPalindrome($word)) {

    $status = "Passed";
    $violation = "Clean";

    $stmt = $conn->prepare("
        INSERT INTO survivors (name, word, round_status, violation_status)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param("ssss", $name, $word, $status, $violation);
    $stmt->execute();

    echo "Data stored successfully.";
} else {
    echo "Not stored (failed round).";
}
?>