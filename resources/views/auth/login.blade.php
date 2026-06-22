<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Mueblería El Roble</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #2C3E50 0%, #5C3A1A 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            max-width: 420px;
            margin: 0 auto;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            background: white;
            overflow: hidden;
        }
        .login-header {
            background: #2C3E50;
            color: white;
            padding: 25px 20px;
            text-align: center;
        }
        .login-header h3 { font-weight: 600; margin-bottom: 5px; }
        .login-header p { opacity: 0.8; font-size: 14px; }
        .login-body { padding: 30px; }
        .btn-login { background-color: #8B5A2B; color: white; font-weight: 600; }
        .btn-login:hover { background-color: #6B3E1A; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="login-header">
                <h3><i class="bi bi-house-door-fill"></i> Mueblería Andina</h3>
                <p>El Roble - Sistema de Control</p>
            </div>
            <div class="login-body">
                <h5 class="text-center mb-3">Iniciar Sesión</h5>
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Usuario o Correo Electrónico</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="login" class="form-control @error('login') is-invalid @enderror" 
                                placeholder="Ingrese su usuario" value="{{ old('login') }}" required>
                            @error('login')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" class="form-control @error('login') is-invalid @enderror" placeholder="Ingrese su contraseña" required>
                        </div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-login btn-lg">Iniciar Sesión</button>
                    </div>
                </form>
                <div class="text-center mt-3">
                    <small class="text-muted">Credenciales: admin / Admin123!</small>
                </div>
            </div>
            <div class="text-center py-2 bg-light" style="font-size: 11px; color: #999;">
                © 2026 Mueblería Andina El Roble - Todos los derechos reservados
            </div>
        </div>
    </div>
</body>
</html>