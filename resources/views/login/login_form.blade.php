<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Rawadishes Login</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">
    <div class="card shadow p-4" style="width: 390px;">
        <article class="card-body text-center">
            <i class="fa fa-user-circle fa-5x text-primary mb-3"></i> 
            <h4 class="card-title mb-4 mt-1">Sign in</h4>
            <hr>
            @if(session('message'))
                <p class="text-success">{{ session('message') }}</p>
            @endif
            <form method="POST" action="{{ route('login_form.submit') }}">
                @csrf
                <div class="form-group text-left">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fa fa-user"></i></span>
                        </div>
                        <input name="username" class="form-control" placeholder="Username" type="text" required>
                    </div>
                </div>
                
                <div class="form-group text-left">
    <div class="input-group">
        <div class="input-group-prepend">
            <span class="input-group-text"><i class="fa fa-lock"></i></span>
        </div>
        <input id="password" name="password" class="form-control" placeholder="******" type="password" required>
        <div class="input-group-append">
            <span class="input-group-text" onclick="togglePassword()" style="cursor: pointer;">
                <i class="fa fa-eye" id="toggleIcon"></i>
            </span>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const passwordField = document.getElementById("password");
    const toggleIcon = document.getElementById("toggleIcon");

    if (passwordField.type === "password") {
        passwordField.type = "text";
        toggleIcon.classList.remove("fa-eye");
        toggleIcon.classList.add("fa-eye-slash");
    } else {
        passwordField.type = "password";
        toggleIcon.classList.remove("fa-eye-slash");
        toggleIcon.classList.add("fa-eye");
    }
}
</script>

                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block"> Login </button>
                </div>
                
               <p><a href="{{ route('password.request') }}" class="btn btn-link">Forgot password?</a></p>

            </form>
        </article>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
