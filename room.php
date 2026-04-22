<?php include 'db.php'; ?>

<?php
$id = "";
$type = "";
$price = "";
$update = false;

if(isset($_POST['add'])){
    $conn->query("INSERT INTO Rooms_Tbl (room_type, price)
                  VALUES ('{$_POST['room_type']}','{$_POST['price']}')");
}

if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM Rooms_Tbl WHERE room_id=$id");
    $row = $result->fetch_assoc();

    $type = $row['room_type'];
    $price = $row['price'];
    $update = true;
}

if(isset($_POST['update'])){
    $conn->query("UPDATE Rooms_Tbl SET
        room_type='{$_POST['room_type']}',
        price='{$_POST['price']}'
        WHERE room_id={$_POST['id']}");
}

if(isset($_GET['delete'])){
    $conn->query("DELETE FROM Rooms_Tbl WHERE room_id=".$_GET['delete']);
}
?>

<h2>Room Management</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?= $id ?>">

    Room Type: <input type="text" name="room_type" value="<?= $type ?>" required>
    Price: <input type="number" name="price" value="<?= $price ?>" required>

    <?php if($update): ?>
        <button name="update">Update</button>
    <?php else: ?>
        <button name="add">Add</button>
    <?php endif; ?>
</form>

<br>

<table border="1">
<tr>
    <th>ID</th>
    <th>Room Type</th>
    <th>Price</th>
    <th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM Rooms_Tbl");
while($row = $result->fetch_assoc()){
?>
<tr>
    <td><?= $row['room_id'] ?></td>
    <td><?= $row['room_type'] ?></td>
    <td><?= $row['price'] ?></td>
    <td>
        <a href="?edit=<?= $row['room_id'] ?>"><button>Edit</button></a>
        <a href="?delete=<?= $row['room_id'] ?>"><button>Delete</button></a>
    </td>
</tr>
<?php } ?>
</table>

<br>
<a href="index.php"><button>Back</button></a>

