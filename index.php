<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data User</title>
</head>
<body>
    <h2>Data User</h2>
    <a href="tambah.php">+ Tambah User</a>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Password</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
        <?php
        $sql = "SELECT * FROM user";
        $result = mysqli_query($conn, $sql);
        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>
                <td>".$row['id_user']."</td>
                <td>".$row['username']."</td>
                <td>".$row['password']."</td>
                <td>".$row['role']."</td>
                <td>
                    <a href='edit.php?id=".$row['id_user']."'>Edit</a> | 
                    <a href='hapus.php?id=".$row['id_user']."' onclick='return confirm(\"Yakin?\")'>Hapus</a>
                </td>
            </tr>";
        }
        ?>
    </table>
</body>
</html>
