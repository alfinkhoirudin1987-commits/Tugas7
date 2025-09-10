<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah User</title>
</head>
<body>
    <h2>Tambah User</h2>
    <form method="post">
        Username: <input type="text" name="username"><br><br>
        Password: <input type="password" name="password"><br><br>
        Role:
        <select name="role">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select><br><br>
        <input type="submit" name="submit" value="Simpan">
    </form>
    <?php
    if(isset($_POST['submit'])){
        $username = $_POST['username'];
        $password = $_POST['password'];
        $role     = $_POST['role'];

        $sql = "INSERT INTO user (username, password, role) 
                VALUES ('$username', '$password', '$role')";
        if(mysqli_query($conn, $sql)){
            echo "User berhasil ditambah. <a href='index.php'>Kembali</a>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
    ?>
</body>
</html>
