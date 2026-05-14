<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body{
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg,#0f172a,#1e293b);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card{
            backdrop-filter: blur(15px);
            background: rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
            color: #fff;
        }

        .form-control{
            background: rgba(255,255,255,0.1);
            border: none;
            color: #fff;
            border-radius: 10px;
        }

        .form-control::placeholder{
            color: #ccc;
        }

        .form-control:focus{
            background: rgba(255,255,255,0.15);
            color: #fff;
            box-shadow: none;
        }

        .btn-login{
            background: linear-gradient(90deg,#6366f1,#9333ea);
            border: none;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-login:hover{
            transform: scale(1.05);
        }

        .input-group-text{
            background: rgba(255,255,255,0.1);
            border: none;
            color: #fff;
        }

        .link{
            color: #a5b4fc;
            text-decoration: none;
        }

        .link:hover{
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="container">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="login-card">

    <h3 class="text-center mb-3">Welcome Back 👋</h3>

    <div id="msg"></div>

    <!-- Email -->
    <div class="input-group mt-3">
        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
        <input type="email" id="email" class="form-control" placeholder="Email">
    </div>

    <!-- Password -->
    <div class="input-group mt-3">
        <span class="input-group-text"><i class="bi bi-lock"></i></span>
        <input type="password" id="password" class="form-control" placeholder="Password">
        <span class="input-group-text" id="togglePass" style="cursor:pointer;">
            <i class="bi bi-eye"></i>
        </span>
    </div>

    <!-- Login Button -->
    <button class="btn btn-login w-100 mt-4" id="loginBtn">
        <span id="btnText">Login</span>
        <span id="loader" class="spinner-border spinner-border-sm d-none"></span>
    </button>

    <!-- Links -->
    <p class="text-center mt-3">
        Don’t have an account? 
        <a href="<?= base_url('register') ?>" class="link">Register</a>
    </p>

</div>

</div>
</div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>

// 👁 Toggle Password
$('#togglePass').click(function(){
    let input = $('#password');
    let type = input.attr('type') === 'password' ? 'text' : 'password';
    input.attr('type', type);
});

// 🔥 Login AJAX
$('#loginBtn').click(function(){

    $('#btnText').hide();
    $('#loader').removeClass('d-none');

    $.ajax({
        url: "<?= base_url('auth/login') ?>",
        type: "POST",
        dataType: "json",
        data: {
            email: $('#email').val(),
            password: $('#password').val()
        },
        success: function(res){

            $('#btnText').show();
            $('#loader').addClass('d-none');

            if(res.status == 'success'){
                window.location.href = "<?= base_url('dashboard') ?>";
            } else {
                $('#msg').html('<div class="alert alert-danger">'+res.msg+'</div>');
            }

        }
    });

});
</script>

</body>
</html>
