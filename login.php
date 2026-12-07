<!--
Nama  : Rizqi Noor Barokah
Kelas : TI-2A
NIM   : 250202028 
-->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Login</title>
</head>
<body>
    <h1>Login PHP</h1>

    <form action="proses_login.php" method="post">

        <label for="username">username</label>
        <input type="text" name="username" id="username" maxlength="50" required>
        <br><br>

        <label for="password">Password</label>
        <input type="password" name="password" id="password" maxlength="100" required>
        <br><br>

        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>