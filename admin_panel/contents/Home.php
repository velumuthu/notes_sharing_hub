<?php
if (!isset($_SESSION['SuperAdmin']) || $_SESSION['SuperAdmin'] != 'true') {
    echo "<script>window.location.replace('Login.php?user_type=SuperAdmin');</script>";
    exit();
}

$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'online_study_material_management_system';
$connection = mysqli_connect($host, $username, $password, $dbname) or die('Could not connect to MySQL');

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id']) && isset($_POST['status'])) {
    $id = mysqli_real_escape_string($connection, $_POST['id']);
    $status = mysqli_real_escape_string($connection, $_POST['status']);

    if (in_array($status, ['Pending', 'Approved'])) {
        $update_query = "UPDATE ask_notes SET status='$status' WHERE id='$id'";
        mysqli_query($connection, $update_query);
    }
}

$res = mysqli_query($connection, "SELECT * FROM ask_notes");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h4 class="mb-4 text-center">Admin Panel - Approve Student Requests</h4>
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>Email</th>
                    <th>Subject Name</th>
                    <th>Request Message</th>
                    <th>Status</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_array($res)) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['student_name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td><?php echo $row['subject_name']; ?></td>
                        <td><?php echo $row['request_message']; ?></td>
                        <td>
                            <form method="post" action="delete_request.php">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <select name="status" onchange="this.form.submit()" class="form-control">
                                    <option value="Pending" <?php echo ($row['status'] == 'Pending') ? "selected" : ""; ?>>Pending</option>
                                    <option value="Approved" <?php echo ($row['status'] == 'Approved') ? "selected" : ""; ?>>Approved</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>

<?php
mysqli_close($connection);
?>