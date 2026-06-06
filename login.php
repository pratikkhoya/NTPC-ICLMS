<?php
session_start();
include 'config/db.php';

$error = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email' AND status='active'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){

        $user = mysqli_fetch_assoc($result);

        if(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Wrong password";
        }

    } else {
        $error = "User not found or inactive";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>NTPC ICLMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#83aff2;">

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-header bg-dark text-white">
                   <div class="d-flex align-items-center justify-content-center mb-3">
    <img src="/NTPC-ICLMS/assets/ntpc_logo (1).png"
         alt="NTPC Logo"
         width="80"
         height="80"
         class="me-2">

    <h4 class="text-white m-0">ICLMS</h4>
</div>
                </div>

                <div class="card-body">

                    <?php if($error != "") { ?>
                        <div class="alert alert-danger">
                            <?php echo $error; ?>
                        </div>
                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   required>
                        </div>

                        <button type="submit"
                                name="login"
                                class="btn btn-primary w-100">
                            Login
                        </button>

                    </form>

                </div>

            </div>

            <div class="text-center mt-3 text-muted">
                Integrated Coal and Land Management System
            </div>

        </div>

    </div>

</div>

</body>