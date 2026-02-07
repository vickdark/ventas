<?php
include('../app/config.php');
session_start();

// Recuperar el email ingresado si existe
$email_anterior = '';
if(isset($_SESSION['email_ingresado'])){
    $email_anterior = $_SESSION['email_ingresado'];
    unset($_SESSION['email_ingresado']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Ventas | Inicio de Sesión</title>

    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../public/templeates/AdminLTE-3.2.0/plugins/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../public/templeates/AdminLTE-3.2.0/dist/css/adminlte.min.css">
    <!-- SweetAlert2 -->
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), 
                        url("<?php echo '../public/images/wallhaven-o5wrw5_1920x1080.png'; ?>") no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        .login-box {
            width: 420px;
            position: relative;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 30px;
            transition: all 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 30px 60px -12px rgba(0, 0, 0, 0.6);
        }

        .brand-text {
            font-weight: 800;
            font-size: 2rem;
            color: #1e293b;
            text-align: center;
            letter-spacing: -1px;
        }

        .brand-text span {
            color: #4361ee;
        }

        .login-box-msg {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 30px;
            text-align: center;
            font-weight: 500;
        }

        .form-control {
            border-radius: 12px;
            height: 50px;
            border: 1.5px solid #e2e8f0;
            background-color: #f8fafc;
            padding-left: 15px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: #4361ee;
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
        }

        .input-group-text {
            background-color: transparent;
            border: none;
            color: #4361ee;
            font-size: 1.1rem;
        }

        .input-group-append {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
            border: none;
            border-radius: 12px;
            height: 50px;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.5px;
            margin-top: 10px;
            box-shadow: 0 10px 15px -3px rgba(67, 97, 238, 0.3);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(67, 97, 238, 0.4);
            opacity: 0.95;
        }

        .footer-text {
            margin-top: 30px;
            font-size: 0.75rem;
            color: #94a3b8;
            text-align: center;
            font-weight: 500;
        }

        /* Logo en círculo flotante */
        .logo-container {
            position: absolute;
            top: 0;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 100;
        }

        .logo-circle {
            width: 110px;
            height: 110px;
            background: #fff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            padding: 10px;
            border: 4px solid #f8fafc;
        }

        .logo-circle img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .login-card {
            margin-top: 60px; /* Espacio para que el logo respire */
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 60px 30px 30px 30px; /* Padding superior extra para el logo */
            transition: all 0.3s ease;
            position: relative;
        }
    </style>
</head>
<body class="hold-transition login-page">

<?php
if(isset($_SESSION['mensaje'])){
    $respuesta = $_SESSION['mensaje'];
    $icono = isset($_SESSION['icono']) ? $_SESSION['icono'] : 'error';
    ?>
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        Toast.fire({
            icon: '<?php echo $icono; ?>',
            title: '<?php echo $respuesta; ?>'
        });
    </script>
    <?php
    unset($_SESSION['mensaje']);
    unset($_SESSION['icono']);
}
?>

<div class="login-box">
    <div class="login-card">
        <div class="logo-container">
            <div class="logo-circle">
                <img src="../public/images/logo.png" alt="Logo">
            </div>
        </div>
        <div class="card-header">
            <div class="brand-text">SISTEMA DE <span>VENTAS</span></div>
            <p class="login-box-msg">Control de Inventario</p>
        </div>
        <div class="card-body">
            <form action="../app/controllers/login/ingreso.php" method="post">
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Correo Electrónico" value="<?php echo htmlspecialchars($email_anterior); ?>" required>
                    <div class="input-group-append">
                        <div class="input-group-text">
                            <span class="fas fa-envelope"></span>
                        </div>
                    </div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" name="password_user" id="password_user" class="form-control" placeholder="Contraseña" required>
                    <div class="input-group-append" style="cursor: pointer" onclick="togglePassword()">
                        <div class="input-group-text">
                            <span id="eye-icon" class="fas fa-eye"></span>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    INGRESAR <i class="fas fa-sign-in-alt ml-2"></i>
                </button>
            </form>

            <div class="footer-text">
                &copy; <?php echo date('Y'); ?> Sistema de Ventas MambaCode - Todos los derechos reservados.
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="../public/templeates/AdminLTE-3.2.0/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../public/templeates/AdminLTE-3.2.0/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

<script>
    function togglePassword() {
        var passwordInput = document.getElementById('password_user');
        var eyeIcon = document.getElementById('eye-icon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }
</script>
</body>
</html>

