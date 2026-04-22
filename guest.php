<?php include 'db.php'; ?>

<?php
$id = "";
$fname = "";
$lname = "";
$update = false;

if(isset($_POST['add'])){
    $conn->query("INSERT INTO Guests_Tbl (firstname, lastname)
                  VALUES ('{$_POST['firstname']}','{$_POST['lastname']}')");
}

if(isset($_GET['edit'])){
    $id = $_GET['edit'];
    $result = $conn->query("SELECT * FROM Guests_Tbl WHERE guest_id=$id");
    $row = $result->fetch_assoc();

    $fname = $row['firstname'];
    $lname = $row['lastname'];
    $update = true;
}


if(isset($_POST['update'])){
    $conn->query("UPDATE Guests_Tbl SET
        firstname='{$_POST['firstname']}',
        lastname='{$_POST['lastname']}'
        WHERE guest_id={$_POST['id']}");
}

if(isset($_GET['delete'])){
    $conn->query("DELETE FROM Guests_Tbl WHERE guest_id=".$_GET['delete']);
}
?>

<h2>Guest Management</h2>

<form method="POST">
    <input type="hidden" name="id" value="<?= $id ?>">

    First Name: <input type="text" name="firstname" value="<?= $fname ?>" required>
    Last Name: <input type="text" name="lastname" value="<?= $lname ?>" required>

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
    <th>First Name</th>
    <th>Last Name</th>
    <th>Action</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM Guests_Tbl");
while($row = $result->fetch_assoc()){
?>
<tr>
    <td><?= $row['guest_id'] ?></td>
    <td><?= $row['firstname'] ?></td>
    <td><?= $row['lastname'] ?></td>
    <td>
        <a href="?edit=<?= $row['guest_id'] ?>"><button>Edit</button></a>
        <a href="?delete=<?= $row['guest_id'] ?>"><button>Delete</button></a>
    </td>
</tr>
<?php } ?>
</table>

<br>
<a href="index.php"><button>Back</button></a>