<?php
include 'db.php';

// Delete Room
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $conn->prepare("CALL DeleteRoom(?)");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: rooms.php");
}

// Edit Room
$editRoom = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM Rooms WHERE room_id=$id");
    $editRoom = $res->fetch_assoc();
}

// Update Room
if(isset($_POST['update_room'])){
    $id = $_POST['room_id'];
    $number = $_POST['room_number'];
    $type = $_POST['room_type'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("CALL UpdateRoom(?,?,?,?,?)");
    $stmt->bind_param("issds", $id, $number, $type, $price, $status);
    $stmt->execute();
    $stmt->close();
    header("Location: rooms.php");
}

// Add Room
if(isset($_POST['add_room'])){
    $number = $_POST['room_number'];
    $type = $_POST['room_type'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("CALL AddRoom(?,?,?,?)");
    $stmt->bind_param("ssds", $number, $type, $price, $status);
    $stmt->execute();
    $stmt->close();
}

// Fetch all rooms
$result = $conn->query("SELECT * FROM Rooms");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rooms - Redson Hotel</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <h2>Rooms</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Number</th>
            <th>Type</th>
            <th>Price</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['room_id'] ?></td>
            <td><?= $row['room_number'] ?></td>
            <td><?= $row['room_type'] ?></td>
            <td><?= $row['price'] ?></td>
            <td><?= $row['status'] ?></td>
            <td>
                <a href="rooms.php?edit=<?= $row['room_id'] ?>">Edit</a> | 
                <a href="rooms.php?delete=<?= $row['room_id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h3><?= $editRoom ? "Edit Room" : "Add Room" ?></h3>
    <form method="post">
        <?php if($editRoom): ?>
            <input type="hidden" name="room_id" value="<?= $editRoom['room_id'] ?>">
        <?php endif; ?>
        Room Number: <input type="text" name="room_number" required value="<?= $editRoom['room_number'] ?? '' ?>"><br>
        Room Type: <input type="text" name="room_type" required value="<?= $editRoom['room_type'] ?? '' ?>"><br>
        Price: <input type="number" step="0.01" name="price" required value="<?= $editRoom['price'] ?? '' ?>"><br>
        Status:
        <select name="status">
            <?php 
                $statuses = ['Available','Occupied','Maintenance'];
                foreach($statuses as $s){
                    $sel = ($editRoom && $editRoom['status']==$s) ? "selected" : "";
                    echo "<option $sel>$s</option>";
                }
            ?>
        </select><br>
        <input type="submit" name="<?= $editRoom ? 'update_room' : 'add_room' ?>" value="<?= $editRoom ? 'Update Room' : 'Add Room' ?>">
    </form>
 <?php include 'footer.php'; ?>
    <script src="js/script.js"></script>
</body>
</html>
