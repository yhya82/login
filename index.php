<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" id="SignUp" style="display: none;">
        <h1 class="form-title">Register</h1>
        <form method="POST" action="register.php">
            <label for="fname">First Name</label><br>
            <input type="text" name="fname" placeholder="First Name" required><br>
            <label for="lname">Last Name</label><br>
            <input type="text" name="lname" placeholder="Last Name"><br>
            <label for="email">Email</label><br>
            <input type="email" name="email" placeholder="email"><br>
            <label for="Password">Password</label><br>
            <input type="password" name="password" placeholder="password"><br>
            <input type="submit" class="btn" name="SignUp" value="signUp">
        </form>

        <div class="links">
            <p> Already have an Account?</p>
            <button id="signInButton">Sign In</button>
            </div>
        

    </div>


 <div class="container" id="SignIn">
        <h1 class="form-title">Sign In</h1>
        <form method="POST" action="register.php">
             <label for="email">Email</label><br>
            <input type="email" name="email" placeholder="email"><br> 
            <label for="Password">Password</label><br>
            <input type="password" name="password" placeholder="password"><br>
            <input type="submit" class="btn" name="SignIn" value="signIn"><br>
        </form>

        <div class="links">
            <p>Dont have an Account?</p>
            <button id="signUpButton">Sign Up</button>
            </div>
        

    </div>

</body>
<script src="script.js"></script>
</html>