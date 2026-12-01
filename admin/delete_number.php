<?php 
    session_start();
    include_once '../config/helpers.php'; 
    $id = htmlspecialchars($_GET['id']);
    $number = getData('numbers', 'user_id', $_SESSION['user_id']);
    
    if($_SESSION['role'] == 0 || $_SESSION['user_id'] == $number['user_id']) {
        $stmt = $con->prepare("DELETE FROM numbers WHERE id = ?");
        try {
            $stmt->execute([$id]); 
            header("location: ../admin/numbers.php");
            exit;
        } catch(PDOException $e) {
            echo $e->getMessage();
        }
    }

?>

