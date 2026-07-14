<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Login - LabQR</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#eef2f7;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:Arial, Helvetica, sans-serif;
}

.login-box{

    width:420px;
    background:#fff;
    padding:35px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.15);
    position:relative;

}

/* Tombol Close */

.close-btn{

    position:absolute;
    top:12px;
    right:12px;

    width:28px;
    height:28px;

    border-radius:50%;

    background:#dc3545;
    color:#fff;

    display:flex;
    justify-content:center;
    align-items:center;

    text-decoration:none;

    font-size:13px;

    transition:.3s;

}

.close-btn:hover{

    background:#bb2d3b;
    color:#fff;
    transform:rotate(90deg) scale(1.1);

}

.login-box h2{

    color:#0d6efd;
    font-weight:bold;
    text-align:center;

}

.login-box p{

    color:gray;
    text-align:center;
    margin-bottom:30px;

}

.password-box{

    position:relative;

}

.password-box button{

    position:absolute;
    top:50%;
    right:10px;
    transform:translateY(-50%);
    border:none;
    background:none;
    cursor:pointer;
    font-size:20px;

}

.btn{

    width:100%;

}

</style>

</head>

<body>

<div class="login-box">

    <!-- Tombol Kembali -->
    <a href="index.php" class="close-btn" title="Kembali ke Beranda">
        <i class="bi bi-x-lg"></i>
    </a>

    <h2>LabQR</h2>

    <p>Laboratory Information System</p>

    <form action="proses_login.php" method="POST">

        <div class="mb-3">

            <label class="form-label">Username</label>

            <input
            type="text"
            name="username"
            class="form-control"
            placeholder="Masukkan Username"
            required>

        </div>

        <div class="mb-3">

            <label class="form-label">Password</label>

            <div class="password-box">

                <input
                type="password"
                id="password"
                name="password"
                class="form-control"
                placeholder="Masukkan Password"
                required>

                <button type="button" onclick="showPassword()">

                    <i id="icon" class="bi bi-eye"></i>

                </button>

            </div>

        </div>
</br>

        <div class="row">

            <div class="col-6">

                <button type="submit" class="btn btn-primary">

                    <i class="bi bi-box-arrow-in-right"></i>

                    Login

                </button>

            </div>

            <div class="col-6">

                <button type="reset" class="btn btn-secondary">

                    <i class="bi bi-eraser"></i>

                    Hapus

                </button>

            </div>

        </div>

        <div class="text-center mt-4">

            <p>Belum punya akun?</p>

            <a href="register.php" class="btn btn-success">

                <i class="bi bi-person-plus-fill"></i>

                Daftar Akun

            </a>

        </div>

    </form>

</div>

<script>

function showPassword(){

    var x = document.getElementById("password");

    var icon = document.getElementById("icon");

    if(x.type === "password"){

        x.type = "text";
        icon.className = "bi bi-eye-slash";

    }else{

        x.type = "password";
        icon.className = "bi bi-eye";

    }

}

</script>

</body>
</html>