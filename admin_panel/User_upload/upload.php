<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Notes</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="shortcut icon" href="Images/logo.jpg" type="image/x-icon">
</head>
<body>
    <div class="container mt-5">
        <div class="card shadow-lg" style="background-color: #f8f9fa;">
            <div class="card-header bg-primary text-white">
                <h4>Request Study Notes</h4>
            </div>
            <div class="card-body">
                <form action="" method="POST">
                    <div class="form-group">
                        <label for="student_name">Student Name:</label>
                        <input type="text" id="student_name" name="student_name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="subject_name">Subject Name:</label>
                        <input type="text" id="subject_name" name="subject_name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="request_message">Request Message:</label>
                        <textarea id="request_message" name="request_message" class="form-control" rows="4" required></textarea>
                    </div>

                    <div>
                    
                    <input type="hidden" name="status" value="Pending">

                    <button type="submit" name="submit" class="btn btn-primary btn-block">Submit Request</button>
                </form>
            </div>
        </div>
    </div>

    <?php
    $link = mysqli_connect("localhost", "root", "", "online_study_material_management_system");
    if (!$link) {
        die("Connection failed: " . mysqli_connect_error());
    }

    if (isset($_POST['submit'])) {
        $student_name = $_POST['student_name'];
        $email = $_POST['email'];
        $subject_name = $_POST['subject_name'];
        $request_message = $_POST['request_message'];
        $status = $_POST['status'];

        $stmt = $link->prepare("INSERT INTO ask_notes (student_name, email, subject_name, request_message, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $student_name, $email, $subject_name, $request_message, $status);

        if ($stmt->execute()) {
            echo "<script>alert('Request submitted successfully-Stay tuned your will be publish on notification');</script>";
        } else {
            echo "<script>alert('Failed to submit request');</script>";
        }

        $stmt->close();
    }

    mysqli_close($link);
    ?>
</body>
</html>
