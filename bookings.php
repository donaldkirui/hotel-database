<?php
include 'db.php';

// Delete Booking
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $conn->prepare("CALL DeleteBooking(?)");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: bookings.php");
}

// Edit Booking
$editBooking = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM Bookings WHERE booking_id=$id");
    $editBooking = $res->fetch_assoc();
}

// Update Booking
if(isset($_POST['update_booking'])){
    $id = $_POST['booking_id'];
    $guest_id = $_POST['guest_id'];
    $room_id = $_POST['room_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("CALL UpdateBooking(?,?,?,?,?,?)");
    $stmt->bind_param("iissss", $id, $guest_id, $room_id, $check_in, $check_out, $status);
    $stmt->execute();
    $stmt->close();
    header("Location: bookings.php");
}

// Add Booking
if(isset($_POST['add_booking'])){
    $guest_id = $_POST['guest_id'];
    $room_id = $_POST['room_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("CALL AddBooking(?,?,?,?,?)");
    $stmt->bind_param("iisss", $guest_id, $room_id, $check_in, $check_out, $status);
    $stmt->execute();
    $stmt->close();
}

// Fetch Guests and Rooms for dropdowns
$guests = $conn->query("SELECT guest_id, CONCAT(first_name,' ',last_name) AS full_name FROM Guests");
$rooms = $conn->query("SELECT room_id, room_number FROM Rooms");

// Fetch all bookings
$result = $conn->query("SELECT b.booking_id, CONCAT(g.first_name,' ',g.last_name) AS guest_name, r.room_number, b.check_in, b.check_out, b.status
                        FROM Bookings b
                        JOIN Guests g ON b.guest_id = g.guest_id
                        JOIN Rooms r ON b.room_id = r.room_id");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Bookings - Redson Hotel</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <h2>Bookings</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Guest</th>
            <th>Room</th>
            <th>Check In</th>
            <th>Check Out</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['booking_id'] ?></td>
            <td><?= $row['guest_name'] ?></td>
            <td><?= $row['room_number'] ?></td>
            <td><?= $row['check_in'] ?></td>
            <td><?= $row['check_out'] ?></td>
            <td><?= $row['status'] ?></td>
            <td>
                <a href="bookings.php?edit=<?= $row['booking_id'] ?>">Edit</a> | 
                <a href="bookings.php?delete=<?= $row['booking_id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h3><?= $editBooking ? "Edit Booking" : "Add Booking" ?></h3>
    <form method="post">
        <?php if($editBooking): ?>
            <input type="hidden" name="booking_id" value="<?= $editBooking['booking_id'] ?>">
        <?php endif; ?>
        Guest:
        <select name="guest_id">
            <?php 
                $guests->data_seek(0);
                while($guest = $guests->fetch_assoc()): ?>
                <option value="<?= $guest['guest_id'] ?>" <?= $editBooking && $editBooking['guest_id']==$guest['guest_id'] ? "selected" : "" ?>>
                    <?= $guest['full_name'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        Room:
        <select name="room_id">
            <?php 
                $rooms->data_seek(0);
                while($room = $rooms->fetch_assoc()): ?>
                <option value="<?= $room['room_id'] ?>" <?= $editBooking && $editBooking['room_id']==$room['room_id'] ? "selected" : "" ?>>
                    <?= $room['room_number'] ?>
                </option>
            <?php endwhile; ?>
        </select><br>

        Check In: <input type="date" name="check_in" required value="<?= $editBooking['check_in'] ?? '' ?>"><br>
        Check Out: <input type="date" name="check_out" required value="<?= $editBooking['check_out'] ?? '' ?>"><br>
        Status:
        <select name="status">
            <?php 
                $statuses = ['Ongoing','Completed','Cancelled'];
                foreach($statuses as $s){
                    $sel = ($editBooking && $editBooking['status']==$s) ? "selected" : "";
                    echo "<option $sel>$s</option>";
                }
            ?>
        </select><br>

        <input type="submit" name="<?= $editBooking ? 'update_booking' : 'add_booking' ?>" value="<?= $editBooking ? 'Update Booking' : 'Add Booking' ?>">
    </form>
 <?php include 'footer.php'; ?>
    <script src="js/script.js"></script>
</body>
</html>
