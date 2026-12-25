
<?php 
// memulai session atau melanjutkan session yang sudah ada
session_start(); 

// menyertakan code dari file koneksi
include "koneksi.php";

// check jika sudah ada user yang login arahkan ke halaman admin
if (isset($_SESSION['username'])) { 
    header("location:admin.php");
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | My Daily Journal</title>
    <link rel="icon" href="img/logo.png" />

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous"
    />
</head>

<body class="bg-danger-subtle">

    <div class="container mt-5 pt-5">
        <div class="row">
            <div class="col-12 col-sm-8 col-md-6 m-auto">
                <div class="card border-0 shadow rounded-5">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="bi bi-person-circle h1 display-4"></i>
                            <p>Welcome to My Daily Journal</p>
                            <hr />
                        </div>

                        <form action="" method="post" id="loginForm">
                            <input
                                type="text"
                                name="user"
                                id="user"
                                class="form-control my-4 py-2 rounded-4"
                                placeholder="Username"
                            />

                            <input
                                type="password"
                                name="pass"
                                id="pass"
                                class="form-control my-4 py-2 rounded-4"
                                placeholder="Password"
                            />

                            <div class="text-center my-3 d-grid">
                                <button type="submit" class="btn btn-danger rounded-4">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php

    // check apakah ada request dengan method POST
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        // ambil nilai input
        $userInput = $_POST['user'] ?? '';
        $passInput = $_POST['pass'] ?? '';

        // cek username kosong
        if ($userInput == "") {
            echo "<script>alert('Username tidak boleh kosong!');</script>";
        }

        // cek password kosong
        elseif ($passInput == "") {
            echo "<script>alert('Password tidak boleh kosong!');</script>";
        }

        else {

            // simpan username
            $username = $userInput;

            // prepared statement
            $stmt = $conn->prepare("SELECT * FROM user WHERE username=?");

            // parameter binding
            $stmt->bind_param("s", $username);

            // jalankan query
            $stmt->execute();

            // ambil hasil query
            $hasil = $stmt->get_result();

            // ambil data user
            $row = $hasil->fetch_array(MYSQLI_ASSOC);

            // cek username dan password
            if (!empty($row) && password_verify($passInput, $row['password'])) {

                // simpan username dalam session
                $_SESSION['username'] = $row['username'];

                // arahkan ke halaman admin
                header("location:admin.php");
                exit;

            } else {

                echo "<script>alert('Username atau password salah!');</script>";

            }

            $stmt->close();
        }
    }

    ?>

    <script>
        document.getElementById("loginForm").addEventListener("submit", function(event) {

            const user = document.getElementById("user").value.trim();
            const pass = document.getElementById("pass").value.trim();

            if (user === "") {
                alert("Username tidak boleh kosong!");
                event.preventDefault();
                return;
            }

            if (pass === "") {
                alert("Password tidak boleh kosong!");
                event.preventDefault();
                return;
            }

        });
    </script>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"
    ></script>

</body>
</html>
