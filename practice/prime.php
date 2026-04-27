<?php
    include "database.php";
    function isPrime($num){
        if($num<=1) return false;
        if($num==2) return true;
        for($i=3; $i*$i<=$num;$i++){
            if($num%$i==0){
                return false;
            }
        }
        return true;
    }
    foreach($_POST as $key=>$value){
        if($key==="nid" && is_numeric($value)){
            if(isPrime((int)$value)){
                echo "Prime Nid: ". $value . "<br>";
            }
        }
    }

    $sql = "INSERT INTO campaign 
                (voucher_id,full_name,voucher_date,nid,mobile)
                values(?,?,?,?,?)
            ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param(
        "issis",
        $_POST['id'],
        $_POST['name'],
        $_POST['date'],
        $_POST['nid'],
        $_POST['mobile']
    );
    $stmt->execute();
    $stmt->close();

    echo "<p>Submission successful.</p>";
?>