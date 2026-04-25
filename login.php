<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="
background: url('assets/background.jpeg');
background-size: cover;
background-position: center;
background-repeat: no-repeat;
height:100vh;
display:flex;
align-items:center;
justify-content:center;
">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card p-4 shadow" style="border-radius:15px; background: rgba(255,255,255,0.9);">
    <h4 class="text-center">Login Admin</h4>

    <form action="cek_login.php" method="POST">
        <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
        <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

        <button class="btn btn-primary w-100">Login</button>
    </form>

</div>

</div>
</div>
</div>

</body>
</html>