<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar Sesión - Conecta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl3j1Q4v9v4q6M3A0K2z1v7k6J8l9m5n3p2q1r0s9t8u7v6w5x4y3z2A1B0C9D" crossorigin="anonymous">
@include('preferences')
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">Conecta</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-10">
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <h2 class="card-title mb-3">Iniciar Sesión</h2>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input type="email" name="email" id="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">Recordarme</label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Iniciar Sesión</button>

                        <p class="mt-3 text-center">
                            <a href="#" class="link-secondary">Crear cuenta</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="border-top mt-5 text-center py-3 text-muted">
    <p>&copy; 2026 Conecta - Comunicación Inclusiva</p>
</footer>

</body>
</html>