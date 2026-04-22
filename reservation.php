<?php include 'db.php'; ?>

<?php
$id = "";
$guest_id = "";
$room_id = "";
$date = "";
$update = false;

if(isset($_POST['add'])){
    $conn->query("INSERT INTO Reservation_Tbl (guest_id, room_id, date)
                  VALUES ('{$_POST['guest_id']}','{$_POST['room_id']}','{$_POST['date']}')");
}

if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM Reservation_Tbl WHERE reservation_id=$id");
    $row = $result->fetch_assoc();

    $guest_id = $row['guest_id'];
    $room_id = $row['room_id'];
    $date = $row['date'];
    $update = true;
}

if(isset($_POST['update'])){
    $conn->query("UPDATE Reservation_Tbl SET
        guest_id='{$_POST['guest_id']}',
        room_id='{$_POST['room_id']}',
        date='{$_POST['date']}'
        WHERE reservation_id={$_POST['id']}");
}

if(isset($_GET['delete'])){
    $conn->query("DELETE FROM Reservation_Tbl WHERE reservation_id=".$_GET['delete']);
}
?>

<h2>Reservation</h2>

<form method="POST">
<input type="hidden" name="id" value="<?= $id ?>">

Guest:
<select name="guest_id">
<?php
$guests = $conn->query("SELECT * FROM Guests_Tbl");
while($g = $guests->fetch_assoc()){
    $selected = ($g['guest_id'] == $guest_id) ? "selected" : "";
    echo "<option value='{$g['guest_id']}' $selected>{$g['firstname']} {$g['lastname']}</option>";
}
?>
</select>

Room:
<select name="room_id">
<?php
$rooms = $conn->query("SELECT * FROM Rooms_Tbl");
while($r = $rooms->fetch_assoc()){
    $selected = ($r['room_id'] == $room_id) ? "selected" : "";
    echo "<option value='{$r['room_id']}' $selected>{$r['room_type']}</option>";
}
?>
</select>

Date:
<input type="date" name="date" value="<?= $date ?>" required>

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
    <th>Guest Name</th>
    <th>Room Type</th>
    <th>Date</th>
    <th>Price</th>
    <th>Action</th>
</tr>

<?php
$query = "
SELECT r.reservation_id,
       g.firstname, g.lastname,
       rm.room_type, rm.price,
       r.date
FROM Reservation_Tbl r
INNER JOIN Guests_Tbl g ON r.guest_id = g.guest_id
INNER JOIN Rooms_Tbl rm ON r.room_id = rm.room_id
";

$result = $conn->query($query);

while($row = $result->fetch_assoc()){
?>
<tr>
    <td><?= $row['reservation_id'] ?></td>
    <td><?= $row['firstname']." ".$row['lastname'] ?></td>
    <td><?= $row['room_type'] ?></td>
    <td><?= $row['date'] ?></td>
    <td><?= $row['price'] ?></td>
    <td>
        <a href="?edit=<?= $row['reservation_id'] ?>"><button>Edit</button></a>
        <a href="?delete=<?= $row['reservation_id'] ?>"><button>Delete</button></a>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a href="index.php"><button>Back</button></a>