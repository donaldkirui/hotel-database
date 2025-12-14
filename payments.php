<?php
include 'db.php';

// Delete Payment
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $conn->prepare("CALL DeletePayment(?)");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: payments.php");
}

// Edit Payment
$editPayment = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM Payments WHERE payment_id=$id");
    $editPayment = $res->fetch_assoc();
}

// Update Payment
if(isset($_POST['update_payment'])){
    $id = $_POST['payment_id'];
    $booking_id = $_POST['booking_id'];
    $amount = $_POST['amount'];
    $date = $_POST['payment_date'];
    $method = $_POST['method'];

    $stmt = $conn->prepare("CALL UpdatePayment(?,?,?,?,?)");
    $stmt->bind_param("idsss", $id, $booking_id, $amount, $date, $method);
    $stmt->execute();
    $stmt->close();
    header("Location: payments.php");
}

// Add Payment
if(isset($_POST['add_payment'])){
    $booking_id = $_POST['booking_id'];
    $amount = $_POST['amount'];
    $date = $_POST['payment_date'];
    $method = $_POST['method'];

    $stmt = $conn->prepare("CALL AddPayment(?,?,?,?)");
    $stmt->bind_param("idss", $booking_id, $amount, $date, $method);
    $stmt->execute();
    $stmt->close();
}

// Fetch Bookings for dropdown
$bookings = $conn->query("SELECT b.booking_id, CONCAT(g.first_name,' ',g.last_name,' - Room ',r.room_number) AS desc_booking
                          FROM Bookings b
                          JOIN Guests g ON b.guest_id = g.guest_id
                          JOIN Rooms r ON b.room_id = r.room_id");

// Fetch all payments
$result = $conn->query("SELECT p.payment_id, CONCAT(g.first_name,' ',g.last_name) AS guest_name, r.room_number, p.amount, p.payment_date, p.method
                        FROM Payments p
                        JOIN Bookings b ON p.booking_id = b.booking_id
                        JOIN Guests g ON b.guest_id = g.guest_id
                        JOIN Rooms r ON b.room_id = r.room_id");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payments - Redson Hotel</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <h2>Payments</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Guest</th>
            <th>Room</th>
            <th>Amount</th>
            <th>Date</th>
            <th>Method</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['payment_id'] ?></td>
            <td><?= $row['guest_name'] ?></td>
            <td><?= $row['room_number'] ?></td>
            <td><?= $row['amount'] ?></td>
            <td><?= $row['payment_date'] ?></td>
            <td><?= $row['method'] ?></td>
            <td>
                <a href="payments.php?edit=<?= $row['payment_id'] ?>">Edit</a> | 
                <a href="payments.php?delete=<?= $row['payment_id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h3><?= $editPayment ? "Edit Payment" : "Add Payment" ?></h3>
    <form method="post">
        <?php if($editPayment): ?>
            <input type="hidden" name="payment_id" value="<?= $editPayment['payment_id'] ?>">
        <?php endif; ?>

        Booking:
        <select name="booking_id">
            <?php $bookings->data_seek(0); while($b = $bookings->fetch_assoc()): ?>
                <option value="<?= $b['booking_id'] ?>" <?= $editPayment && $editPayment['booking_id']==$b['booking_id'] ? "selected" : "" ?>>
                    <?= $b['desc_booking'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        Amount: <input type="number" step="0.01" name="amount" required value="<?= $editPayment['amount'] ?? '' ?>"><br>
        Date: <input type="date" name="payment_date" required value="<?= $editPayment['payment_date'] ?? '' ?>"><br>
        Method:
        <select name="method">
            <?php $methods = ['Cash','Card','M-Pesa']; 
                foreach($methods as $m){
                    $sel = $editPayment && $editPayment['method']==$m ? "selected" : "";
                    echo "<option $sel>$m</option>";
                }
            ?>
        </select><br>

        <input type="submit" name="<?= $editPayment ? 'update_payment' : 'add_payment' ?>" value="<?= $editPayment ? 'Update Payment' : 'Add Payment' ?>">
    </form>
 <?php include 'footer.php'; ?>
    <script src="js/script.js"></script>
</body>
</html>
