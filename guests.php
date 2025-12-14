<?php
include 'db.php';

// Delete Guest
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $conn->prepare("CALL DeleteGuest(?)");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: guests.php");
}

// Edit Guest
$editGuest = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM Guests WHERE guest_id=$id");
    $editGuest = $res->fetch_assoc();
}

// Update Guest
if(isset($_POST['update_guest'])){
    $id = $_POST['guest_id'];
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("CALL UpdateGuest(?,?,?,?,?)");
    $stmt->bind_param("issss", $id, $first, $last, $phone, $email);
    $stmt->execute();
    $stmt->close();
    header("Location: guests.php");
}

// Add Guest
if(isset($_POST['add_guest'])){
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("CALL AddGuest(?,?,?,?)");
    $stmt->bind_param("ssss", $first, $last, $phone, $email);
    $stmt->execute();
    $stmt->close();
}

$result = $conn->query("SELECT * FROM Guests");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Guests - Redson Hotel</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <h2>Guests</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['guest_id'] ?></td>
            <td><?= $row['first_name'] ?></td>
            <td><?= $row['last_name'] ?></td>
            <td><?= $row['phone'] ?></td>
            <td><?= $row['email'] ?></td>
            <td>
                <a href="guests.php?edit=<?= $row['guest_id'] ?>">Edit</a> | 
                <a href="guests.php?delete=<?= $row['guest_id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h3><?= $editGuest ? "Edit Guest" : "Add Guest" ?></h3>
    <form method="post">
        <?php if($editGuest): ?>
            <input type="hidden" name="guest_id" value="<?= $editGuest['guest_id'] ?>">
        <?php endif; ?>
        First Name: <input type="text" name="first_name" required value="<?= $editGuest['first_name'] ?? '' ?>"><br>
        Last Name: <input type="text" name="last_name" required value="<?= $editGuest['last_name'] ?? '' ?>"><br>
        Phone: <input type="text" name="phone" required value="<?= $editGuest['phone'] ?? '' ?>"><br>
        Email: <input type="email" name="email" required value="<?= $editGuest['email'] ?? '' ?>"><br>
        <input type="submit" name="<?= $editGuest ? 'update_guest' : 'add_guest' ?>" value="<?= $editGuest ? 'Update Guest' : 'Add Guest' ?>">
    </form>
 <?php include 'footer.php'; ?>
    <script src="js/script.js"></script>
</body>
</html>
