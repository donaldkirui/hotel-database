<?php
include 'db.php';

// Delete Staff
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $stmt = $conn->prepare("CALL DeleteStaff(?)");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: staff.php");
}

// Edit Staff
$editStaff = null;
if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $res = $conn->query("SELECT * FROM Staff WHERE staff_id=$id");
    $editStaff = $res->fetch_assoc();
}

// Update Staff
if(isset($_POST['update_staff'])){
    $id = $_POST['staff_id'];
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $role = $_POST['role'];
    $phone = $_POST['phone'];
    $salary = $_POST['salary'];

    $stmt = $conn->prepare("CALL UpdateStaff(?,?,?,?,?,?)");
    $stmt->bind_param("sssssd", $id, $first, $last, $role, $phone, $salary);
    $stmt->execute();
    $stmt->close();
    header("Location: staff.php");
}

// Add Staff
if(isset($_POST['add_staff'])){
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $role = $_POST['role'];
    $phone = $_POST['phone'];
    $salary = $_POST['salary'];

    $stmt = $conn->prepare("CALL AddStaff(?,?,?,?,?)");
    $stmt->bind_param("ssssd", $first, $last, $role, $phone, $salary);
    $stmt->execute();
    $stmt->close();
}

$result = $conn->query("SELECT * FROM Staff");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Staff - Redson Hotel</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <h2>Staff</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Role</th>
            <th>Phone</th>
            <th>Salary</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['staff_id'] ?></td>
            <td><?= $row['first_name'].' '.$row['last_name'] ?></td>
            <td><?= $row['role'] ?></td>
            <td><?= $row['phone'] ?></td>
            <td><?= $row['salary'] ?></td>
            <td>
                <a href="staff.php?edit=<?= $row['staff_id'] ?>">Edit</a> | 
                <a href="staff.php?delete=<?= $row['staff_id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h3><?= $editStaff ? "Edit Staff" : "Add Staff" ?></h3>
    <form method="post">
        <?php if($editStaff): ?>
            <input type="hidden" name="staff_id" value="<?= $editStaff['staff_id'] ?>">
        <?php endif; ?>
        First Name: <input type="text" name="first_name" required value="<?= $editStaff['first_name'] ?? '' ?>"><br>
        Last Name: <input type="text" name="last_name" required value="<?= $editStaff['last_name'] ?? '' ?>"><br>
        Role: <input type="text" name="role" required value="<?= $editStaff['role'] ?? '' ?>"><br>
        Phone: <input type="text" name="phone" required value="<?= $editStaff['phone'] ?? '' ?>"><br>
        Salary: <input type="number" step="0.01" name="salary" required value="<?= $editStaff['salary'] ?? '' ?>"><br>
        <input type="submit" name="<?= $editStaff ? 'update_staff' : 'add_staff' ?>" value="<?= $editStaff ? 'Update Staff' : 'Add Staff' ?>">
    </form>
 <?php include 'footer.php'; ?>
    <script src="js/script.js"></script>
</body>
</html>
