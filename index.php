<?php 
include "db.php"; 
$result= mysqli_query($con, "SELECT * FROM students"); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Student Form</h1>
    <form method="POST" action="create.php">
        <input type="text" name="Name" placeholder="Name" required>
        <input type="text" name="Class" placeholder="Class" required>
        <input type="text" name="Roll" placeholder="Roll" required>
        <button type="submit"> Submit </button>
</form>
<table>
    <tr>
        <th>Id</th>
        <th>Name</th>
        <th>Class</th>
        <th>Roll</th>
        <th>Action</th>
    </tr>
    <?php
    while($row=mysqli_fetch_assoc($result)){
    
    ?>
    <tr>
        <td><?= $row['id'] ?></td>
         <td><?= $row['name'] ?></td>
          <td><?= $row['class'] ?></td>
           <td><?= $row['roll'] ?></td>
           
          
    <td>
<a href="update.php?id=<?= $row['id'] ?>">Edit</a>
<a href="delete.php?id=<?= $row['id']  ?>">Delete</a>
    </td>             
</tr>

<?php } ?>

</table>

    </body>
</html>