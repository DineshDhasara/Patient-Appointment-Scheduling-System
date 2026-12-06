<?php
session_start();
include 'db.php';
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Cancel Appointment</title>
</head>
<body>
    <h2>Cancel Appointment</h2>
    <form action="cancel_appointment.php" method="post">
        <label>Appointment ID:</label>
        <input type="text" name="appointment_id" required><br>
        <button type="submit" name="cancel">Cancel</button>
    </form>

    <?php
    if(isset($_POST['cancel'])) {
        $appointment_id = $_POST['appointment_id'];

        $stmt = $conn->prepare("UPDATE appointments SET status='Cancelled' WHERE id = ?");
        $stmt->bind_param("i", $appointment_id);
        if ($stmt->execute()) {
            echo "Appointment Cancelled!";
        } else {
            echo "Error cancelling appointment.";
        }
    }
    ?>
</body>
</html>
