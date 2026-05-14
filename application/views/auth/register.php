<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body{
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #4f46e5, #9333ea);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card{
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .form-control{
            border-radius: 10px;
        }

        .btn-custom{
            background: linear-gradient(90deg,#6366f1,#9333ea);
            border: none;
            border-radius: 10px;
            transition: 0.3s;
        }

        .btn-custom:hover{
            transform: scale(1.03);
        }

        .title{
            font-weight: 600;
            color: #333;
        }

        .link{
            text-decoration: none;
            color: #6366f1;
        }
    </style>
</head>

<body>

<div class="container">
<div class="row justify-content-center">
<div class="col-md-4">

<div class="card p-4">

    <h3 class="text-center title mb-3">Create Account</h3>

    <input type="text" id="name" class="form-control mt-2" placeholder="Full Name">

    <input type="email" id="email" class="form-control mt-3" placeholder="Email Address">

    <input type="password" id="password" class="form-control mt-3" placeholder="Password">

    <select id="role" class="form-control mt-3">
        <option value="employee">Employee</option>
        <option value="admin">Admin</option>
    </select>

    <button class="btn btn-custom w-100 mt-4" id="regBtn">Register</button>

    <p class="text-center mt-3">
        Already have an account? 
        <a href="<?= base_url('login') ?>" class="link">Login</a>
    </p>

</div>

</div>
</div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$('#regBtn').click(function(){

    $.ajax({
        url: "<?= base_url('auth/save_register') ?>",
        type: "POST",
        dataType: "json",
        data: {
            name: $('#name').val(),
            email: $('#email').val(),
            password: $('#password').val(),
            role: $('#role').val()
        },
        success: function(res){
            if(res.status == 'success'){
                alert('Registered Successfully');
                window.location.href = "<?= base_url('login') ?>";
            }else{
                alert('Something went wrong');
            }
        }
    });

});
</script>

</body>
</html>

