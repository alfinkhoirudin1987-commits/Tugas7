<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>
    <h2>Edit User</h2>
    <?php
    $id = $_GET['id'];
    $result = mysqli_query($conn, "SELECT * FROM user WHERE id_user=$id");
    $row = mysqli_fetch_assoc($result);
    ?>
    <form method="post">
        Username: <input type="text" name="username" value="<?php echo $row['username']; ?>"><br><br>
        Password: <input type="text" name="password" value="<?php echo $row['password']; ?>"><br><br>
        Role:
        <select name="role">
            <option value="user" <?php if($row['role']=='user') echo "selected"; ?>>User</option>
            <option value="admin" <?php if($row['role']=='admin') echo "selected"; ?>>Admin</option>
        </select><br><br>
        <input type="submit" name="update" value="Update">
    </form>
    <?php
    if(isset($_POST['update'])){
        $username = $_POST['username'];
        $password = $_POST['password'];
        $role     = $_POST['role'];

        $sql = "UPDATE user SET 
                username='$username', password='$password', role='$role' 
                WHERE id_user=$id";
        if(mysqli_query($conn, $sql)){
            echo "User berhasil diupdate. <a href='index.php'>Kembali</a>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
    ?>
</body>
</html>
