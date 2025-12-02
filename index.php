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
        <div class="form">
        <form action="submit.php" method="POST">
            <div class="formItem">
                <label for="name">Name: </label>
                <input type="text" name="name" id="name" required>
            </div>
            <div class="formItem">
                <label for="email">Email: </label>
                <input type="email" name="email" id="email" required>
            </div>
            <div class="formItem">
                <label for="mobile">Mobile: </label>
                <input type="text" name="mobile" id="mobile">
            </div>
            <div class="formItem">
                <label for="gender">Gender: </label>
                <input type="radio" name="gender" id="male" value="male">
                <label for="male">Male</label>
                <input type="radio" name="gender" id="female" value="female">
                <label for="female">Female</label>
            </div>
            <div class="formItem">
                <label for="designation">Designation: </label>
                <input type="text" name="designation" id="designation" required>
            </div>
            <div class="formItem">
                <label for="salary">salary: </label>
                <input type="number" name="salary" id="salary" required>
            </div>
            <div class="formItem">
                <input type="submit" value="Submit">
            </div>
        </form>
    </div>
</body>
</html>