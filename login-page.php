<?php
session_start();
if (isset($_SESSION["empData"])) {
    Header("Location: dashboard");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Login</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <?php include("component/header.php") ?>

    <style>
        .imges {
            background-image: url('assets/img/6364.jpg');
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            background-size: 100% 100%;
        }
    </style>

</head>

<body>
    <div class="imges">
        <main>
            <div class="container">

                <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">



                                <div class="card mb-3">

                                    <div class="card-body">
                                        <div class="pt-4 pb-2">
                                            <div class="d-flex justify-content-center py-4">
                                                <a class="logo d-flex align-items-center w-auto">
                                                    <img src="assets/img/saving.png" alt="" style="width: auto;">
                                                    <span class="d-none d-lg-block">ระบบติดตามเงินยืม</span>
                                                </a>
                                            </div><!-- End Logo -->

                                        </div>
                                        <form class="row g-3" id="login_form">
                                            <div class="col-12">
                                                <label for="yourUsername" class="form-label">ชื่อผู้ใช้</label>
                                                <div class="input-group has-validation">
                                                    <input type="text" class="form-control" id="Username" required>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label for="yourPassword" class="form-label">รหัสผ่าน</label>
                                                <input type="password" class="form-control" id="Password" required>
                                            </div>
                                            <hr style=" visibility: hidden;">
                                            <div class="col-12">
                                                <button class="btn btn-primary w-100" name="login" id="login_Btn">เข้าสู่ระบบ</button>
                                            </div>
                                            <hr style=" visibility: hidden;">
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </section>

            </div>
        </main><!-- End #main -->
    </div>

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <?php include("component/script.php"); ?>

    <script>
        var input = document.getElementById("login_form");
        input.addEventListener("submit", async function(event) {

            event.preventDefault();
            document.getElementById("login_Btn").click();

            var username
            var password

            username = document.getElementById('Username').value;
            password = document.getElementById('Password').value;

            username_check = document.querySelector('#Username');
            password_check = document.querySelector('#Password');

            if (username == '') {
                Swal.fire('กรุณากรอกชื่อผู้ใช้', '', 'info')
                username_check.style.border = "1px solid red";
                username_check.placeholder = "กรอกชื่อผู้ใช้";
                return;
            } else if (password == '') {
                Swal.fire('กรุณากรอกรหัสผ่าน', '', 'info')
                password_check.style.border = "1px solid red";
                password_check.placeholder = "กรอกรหัสผ่าน";
                return;
            }

            const jsondata = {
                username: username,
                password: password,
                loginSection: 1
            }
            const url = "./controller/loginController.php";

            await axios({
                method: 'post',
                url: url,
                data: jsondata,
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
            }).then((res) => {
                if (res.data.status == "login success") {
                    Swal.fire({
                        position: 'top-center',
                        icon: 'success',
                        title: 'เข้าสู่ระบบสำเร็จ',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        role_id = res.data.role_id;
                        // if (role_id == 5) {
                            window.location.href = "./dashboard.php";
                        // }
                    })
                } else {
                    Swal.fire({
                        icon: 'warning',
                        title: 'ไม่สามารถเข้าสู่ระบบได้',
                        text: 'ไม่พบข้อมูลผู้ใช้งาน',
                        showConfirmButton: false,
                        timer: 1500
                    })
                }
            })
        });
    </script>

</body>

</html>