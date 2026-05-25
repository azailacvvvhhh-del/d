<?php include 'db.php';
if (isset($_POST['go'])) {
    $uid = $_SESSION['user']['id']; 
    $room = $_POST['room']; 
    $sd = $_POST['date']; 
    $pm = $_POST['pay'];
    mysqli_query($db, "INSERT INTO applications (user_id, room_type, start_date, payment_method) VALUES ($uid, '$room', '$sd', '$pm')");
    header('Location: profile.php');
}
?>