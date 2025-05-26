<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <?php
    include 'php/connection.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $fullname = $_POST['fullname'];
        $contact = $_POST['contact'];
        $permission = $_POST['permission'];
        $gender = $_POST['gender'];
        $password = $_POST['password'];
        $email = $_POST['email'];
        $confirm_password = $_POST['confirm_password'];
        $status = 1;

        if ($password !== $confirm_password) {
            echo "<script>
                alert('Passwords do not match');
                window.location.href = 'userregister.php'; 
              </script>";
            exit;
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $photo_path = '';
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
            $target_dir = "profile/";
            $target_file = $target_dir . basename($_FILES["photo"]["name"]);

            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0755, true);
            }

            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)) {
                $photo_path = $target_file;
            } else {
                echo "<script>
                    alert('Sorry, there was an error uploading your file.');
                    window.location.href = 'userregister.php'; 
                  </script>";
                exit;
            }
        }

        $stmt = $conn->prepare("INSERT INTO user_tbl (fullname, email, phone, permission, gender, password, status, profile) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssss", $fullname, $email, $contact, $permission, $gender, $hashed_password, $status, $photo_path);

        if ($stmt->execute()) {
            echo "<script>
                                        Swal.fire({
                                            title: 'Success!',
                                            text: 'New user registered successfully',
                                            icon: 'success',
                                            confirmButtonText: 'OK'
                                        }).then(() => {
                                            window.location.href = 'userregister.php';
                                        });
                                      </script>";
        } else {
            echo "<script>
                                        Swal.fire({
                                            title: 'Error!',
                                            text: 'Error: " . $stmt->error . "',
                                            icon: 'error',
                                            confirmButtonText: 'OK'
                                        });
                                      </script>";
        }

        $stmt->close();
    }

    $conn->close();
    ?>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>