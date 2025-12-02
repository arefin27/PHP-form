<?php
include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Employee Management</title>
    <link rel="stylesheet" href="styles.css">

</head>
<body>
    <div class="header">
    <div class="headerLeft">
        <h2>Employee Management</h2>
    </div>
    <div class="headerRight">
        <div class="menu">
            <a href="index.php">Add Employee</a>
            <a href="listEmployee.php">List Employee</a>
        </div>
    </div>
    </div>
    <div class="listTitle">
        <h1>Employee List</h1>
    </div>
    <div class="listTable">

            <?php
            $sql = "SELECT * FROM employee";
            $result = $conn->query($sql);
            if($result->num_rows>0) { ?>
            <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Gender</th>
                <th>Designation</th>
                <th>Salary</th>
            </tr>
                <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                <td><?=$row['name']?></td>
                <td><?=$row['email']?></td>
                <td><?=$row['mobile']?></td>
                <td><?=$row['gender']?></td>
                <td><?=$row['designation']?></td>
                <td><?=$row['salary']?></td>
            </tr>
                <?php }
            } else { ?>
                <div class="error">
                <h2>No data in the table</h2>
                </div>
            <?php }
            ?>
        </table>
    </div>
</body>
</html>