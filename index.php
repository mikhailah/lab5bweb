<?php
$conn = mysqli_connect("localhost", "root", "", "lab_5b");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "SELECT matric, name, role FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>User List</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .container {
            width: 900px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #007bff;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        tr:hover {
            background: #f1f1f1;
        }

        .btn {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            margin: 2px;
        }

        .update {
            background: #28a745;
        }

        .delete {
            background: #dc3545;
        }

        .register {
            background: #007bff;
            margin-top: 20px;
            padding: 10px 18px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>User List</h1>

    <table>
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th>Actions</th>
        </tr>

        <?php
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['matric'] . "</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['role'] . "</td>";
            echo "<td>";
            echo "<a class='btn update' href='update.php?matric=" . $row['matric'] . "'>Update</a>";
            echo "<a class='btn delete' href='delete.php?matric=" . $row['matric'] . "' onclick='return confirm(\"Are you sure?\")'>Delete</a>";
            echo "</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <br>
    <a class="btn register" href="register.php">Register New User</a>
</div>

</body>
</html>