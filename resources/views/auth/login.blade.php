<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digitaliz@ - Iniciar Sesión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #f8f9fc;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            border-radius: 1rem;
            background: #fff;
            box-shadow: 0 0.5rem 2rem rgba(0, 0, 0, 0.1);
        }

        .brand-logo {
            text-align: center;
            margin-bottom: 2rem;
            color: #4e73df;
        }

        .btn-primary {
            background-color: #4e73df;
            border-color: #4e73df;
            padding: 0.75rem;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #2e59d9;
            border-color: #2653d4;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div class="brand-logo">
            <h2 class="font-weight-bold"><i class="fas fa-file-invoice me-2"></i>Digitaliz@</h2>
            <p class="text-muted small">Inicia sesión para acceder al sistema</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger small py-2">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label small font-weight-bold">Correo Electrónico</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required
                    autofocus>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label small font-weight-bold">Contraseña</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label small" for="remember">Recordarme</label>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Entrar al Sistema</button>
            </div>
        </form>
        <div class="mt-4 text-center">
            <p class="text-muted small">Robinson &copy; 2024</p>
        </div>
    </div>
</body>

</html>