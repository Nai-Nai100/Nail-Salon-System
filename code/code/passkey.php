<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['passkey_submit'])) {
    $passkey = $_POST['passkey'];
    if ($passkey === "1234") { // Replace with dynamic validation logic
        $data = $_SESSION['user_data'];
        $file = $_SESSION['file_data'];

        $pwd = password_hash($data['password'], PASSWORD_DEFAULT);
        $target_dir = "profilepic/";
        $target_file = $target_dir . basename($file['name']);
        move_uploaded_file($file['tmp_name'], $target_file);

        $query = "INSERT INTO tbluser (name, email, password, address, cno, security_question, security_answer, profile_pic) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $mysql->prepare($query);
        $stmt->bind_param("ssssssss", $data['fullName'], $data['email'], $pwd, $data['add'], $data['cno'], $data['securityQuestion'], $data['securityAnswer'], $file['name']);
        $stmt->execute();

        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid passkey']);
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Passkey</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <form id="passkeyForm">
        <input type="password" name="passkey" placeholder="Enter Passkey" required>
        <button type="submit">Submit</button>
    </form>

    <script>
        document.getElementById('passkeyForm').addEventListener('submit', function(event) {
            event.preventDefault();

            const formData = new FormData(this);
            fetch('passkey.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire('Success', 'You are registered!', 'success')
                            .then(() => window.location.href = 'home.php');
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                });
        });
    </script>
</body>

</html>