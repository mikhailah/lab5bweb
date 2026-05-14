<?php
$conn = mysqli_connect("localhost", "root", "", "lab_5b");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Pastikan matric dihantar
if (!isset($_GET['matric'])) {
    die("No matric provided.");
}

$matric = $_GET['matric'];

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $sql = "UPDATE users
            SET name='$name',
                password='$password',
                role='$role'
            WHERE matric='$matric'";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}


$sql = "SELECT * FROM users WHERE matric='$matric'";
$result = mysqli_query($conn, $sql);

// Jika data tiada
if (mysqli_num_rows($result) == 0) {
    die("User not found.");
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .container {
            width: 420px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background: #218838;
        }

        a {
            margin-left: 10px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Update User</h1>

    <form method="post">
        <label>Matric:</label>
        <input type="text" value="<?php echo $row['matric']; ?>" readonly>

        <label>Name:</label>
        <input type="text" name="name"
               value="<?php echo $row['name']; ?>" required>

        <label>Password:</label>
        <input type="text" name="password"
               value="<?php echo $row['password']; ?>" required>

        <label>Role:</label>
        <select name="role" required>
            <option value="student"
                <?php if ($row['role'] == 'student') echo 'selected'; ?>>
                Student
            </option>
            <option value="lecturer"
                <?php if ($row['role'] == 'lecturer') echo 'selected'; ?>>
                Lecturer
            </option>
        </select>

        <input type="submit" name="update" value="Update">
        <a href="index.php">Cancel</a>
    </form>
</div>

</body>
</html>