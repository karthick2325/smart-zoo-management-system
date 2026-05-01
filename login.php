<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Smart Zoo Management System - Login</title>
    <link rel="stylesheet" href="css/login.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<div class="bg"></div>

<div class="main-wrapper">

    <!-- ZOO STAFF LOGIN (Zoo Keeper + Vet Doctor AUTO) -->
    <div class="panel left-panel">
        <h2 class="panel-title">SMART ZOO<br><span>MANAGEMENT SYSTEM</span></h2>
        <div class="panel-subtitle">ANIMAL HEALTH MONITORING</div>

        <div class="icon-row">
            <div class="circle-icon">💓</div>
            <div class="circle-icon">📈</div>
            <div class="circle-icon">🔬</div>
        </div>

        <div class="login-title">ZOO STAFF LOGIN</div>

        <form action="php/login.php" method="POST">
            <input type="text" name="email" placeholder="EMAIL" required>
            <input type="password" name="password" placeholder="PASSWORD" required>
            <button class="btn" type="submit">LOGIN</button>
        </form>

        <div class="bottom-icon">📝</div>
    </div>


    <!-- ADMIN LOGIN -->
    <div class="panel center-panel">
        <div class="admin-logo">🐾</div>
        <h2 class="admin-title">ADMIN LOGIN</h2>

        <form action="php/login.php" method="POST">
            <div class="input-group">
                <input type="text" name="email" placeholder="EMAIL" required>
                <span class="input-icon">👤</span>
            </div>

            <div class="input-group">
                <input type="password" name="password" placeholder="PASSWORD" required>
                <span class="input-icon">🔒</span>
            </div>

            <input type="hidden" name="role" value="ADMIN">

            <button class="btn" type="submit">LOGIN</button>
        </form>

        <div class="social-icons">
            <div class="social-circle">👤</div>
            <div class="social-circle">📷</div>
            <div class="social-circle">✉️</div>
        </div>
    </div>


    <!-- VISITOR LOGIN -->
    <div class="panel right-panel">
        <div class="visitor-logo">🧑‍🤝‍🧑</div>
        <h2 class="panel-title">VISITOR LOGIN</h2>

        <form action="php/login.php" method="POST">
            <input type="text" name="email" placeholder="EMAIL" required>
            <input type="password" name="password" placeholder="PASSWORD" required>
            <input type="hidden" name="role" value="VISITOR">
            <button class="btn" type="submit">LOGIN</button>
        </form>

        <a href="register.html" class="register-text">Register New Visitor</a>
    </div>

</div>

</body>
</html>
