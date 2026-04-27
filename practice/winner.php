<?php
include "database.php";


$sql = "
SELECT full_name, mobile
FROM campaign
GROUP BY full_name, mobile
ORDER BY COUNT(*) DESC, MIN(created_at) ASC
LIMIT 1
";

$result = $conn->query($sql);

if ($row = $result->fetch_assoc()) {
    echo 'Congratulations "' . $row['full_name'] .
         '"! You will be contacted via the number "' .
         $row['mobile'] . '".';
} else {
    echo "No entries found.";
}

$conn->close();
?>