<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="form-card">
        <div class="form-group">
        <h1>Form Login</h1>
        <form action="proses_login.php" method="post">
            <label for="username">Username:</label>
            <input  type="text" 
                    name="username" 
                    id="username" 
                    class="form-control"
                    placeholder="Masukan Username" 
                    required><br><br>

            <label for="password">Password:</label>
            <input  type="password" 
                    name="password" 
                    id="password" 
                    class="form-control" 
                    placeholder="Masukan Password" 
                    required><br><br>

            <button type="submit" name="login" class="btn-submit"> Login </button>
        </form>
        </div>
    </main>
</body>
</html>