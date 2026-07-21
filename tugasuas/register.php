<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Daftar | Ruang Kaos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    background:rgba(0,0,0,.45);
    font-family:Arial, Helvetica, sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.register-box{
    width:700px;
    background:#f8f5ef;
    border-radius:18px;
    padding:35px;
    position:relative;
    box-shadow:0 10px 30px rgba(0,0,0,.3);
}

.close{
    position:absolute;
    top:15px;
    right:25px;
    text-decoration:none;
    color:#777;
    font-size:40px;
}

.small-title{
    text-align:center;
    color:#888;
    letter-spacing:4px;
    font-size:14px;
}

h1{
    text-align:center;
    font-weight:bold;
    margin-bottom:25px;
}

.menu{
    display:flex;
    gap:15px;
    margin-bottom:25px;
}

.menu button{
    width:100%;
    height:50px;
    border-radius:8px;
    border:2px solid #222;
    font-weight:bold;
}

.menu .active{
    background:#222;
    color:white;
}

.form-control{
    height:55px;
    border:2px solid #333;
    border-radius:8px;
}

.register-btn{
    width:100%;
    height:55px;
    background:#222;
    color:white;
    border:none;
    border-radius:8px;
    font-weight:bold;
}

.bottom{
    text-align:center;
    margin-top:25px;
}

.bottom a{
    color:#d13d2f;
    font-weight:bold;
    text-decoration:none;
}

</style>

</head>

<body>

<div class="register-box">

<a href="index.html" class="close">&times;</a>

<div class="small-title">
KARTU AKSES MEMBER
</div>

<h1>DAFTAR AKUN</h1>

<div class="menu">

<button onclick="location='login.php'">
MASUK
</button>

<button class="active">
DAFTAR
</button>

</div>

<form action="proses_register.php" method="POST">

<div class="mb-3">

<label>Nama</label>

<input
type="text"
name="nama"
class="form-control"
placeholder="Masukkan nama"
required>

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
placeholder="Minimal 6 karakter"
required>

</div>

<button class="register-btn">
DAFTAR SEKARANG
</button>

</form>

<div class="bottom">

Sudah punya akun?

<a href="login.php">
Masuk di sini
</a>

</div>

</div>

</body>
</html>