
<?php
include '../config.php';

$id=$_GET['id'];

$result=$conn->query("SELECT * FROM movies WHERE id=$id");
$row=$result->fetch_assoc();

if(isset($_POST['update'])){

$title=$_POST['title'];
$desc=$_POST['description'];

$conn->query("UPDATE movies SET title='$title',description='$desc' WHERE id=$id");

echo "Updated";
}
?>

<form method="post">
Title <input name="title" value="<?php echo $row['title']; ?>"><br>
Description <textarea name="description"><?php echo $row['description']; ?></textarea><br>
<button name="update">Update</button>
</form>
