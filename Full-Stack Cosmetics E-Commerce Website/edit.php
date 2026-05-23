<!doctype html>
<body>
<!DOCTYPE html>
<html>
<head>
    <title>Update all records from Database</title>
    <link rel="stylesheet" href="project.css">
     
</head>
<body>

<?php
include "server1.php";
$id = $_GET['id'];
$qry1 = mysqli_query($db, "select * from product where id='$id'"); 
$data = mysqli_fetch_array($qry1);
if(isset($_POST['update']))
{
    $productname = $_POST['productname'];
    $color = $_POST['color'];
    $price = $_POST['price'];
    $sql1 = "update product set productname='$productname', color='$color', price='$price' where id='$id'";
    $edit = mysqli_query($db, $sql1);
    if($edit)
    {
        mysqli_close($db);
        header("location:products.php");
    }
    else
    {
        echo mysqli_error();
    }
}
?>

<h2 id="update">Update Data</h2>

<form method="POST">
    <label for="productname" class="label-edit">Name:</label>
    <input type="text" name="productname" class="input-edit" value="<?php echo $data['productname'] ?>" placeholder="Enter Product Name" Required>
    <label for="color" class="label-edit">Color:</label>
    <input type="text" name="color" class="input-edit" value="<?php echo $data['color'] ?>">
    <label for="price" class="label-edit">Price:</label>
    <input type="text" name="price" class="input-edit" value="<?php echo $data['price'] ?>">
    <input type="submit" name="update" value="Update" class="button-edit">
</form>

</body>
</html>
