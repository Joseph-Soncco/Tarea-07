<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px 15px 0 0 !important;
            border: none;
        }
        .btn-custom {
            border-radius: 25px;
            padding: 10px 25px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header text-white">
                        <h3><i class="fas fa-sign-in-alt"></i> Login</h3>
                        <small>Sistema de gestión de usuarios</small>
                    </div>
                    
                    <div class="card-body">
                        <?php if (session()->getFlashdata('error_nomuser')): ?>
                            <div class="alert alert-danger">
                                <?= session()->getFlashdata('error_nomuser') ?>
                            </div>
                        <?php endif; ?>

                        <?php if (session()->getFlashdata('error_password')): ?>
                            <div class="alert alert-danger">
                                <?= session()->getFlashdata('error_password') ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('/login') ?>" method="post">
                            <div class="mb-3">
                                <label class="form-label">Usuario</label>
                                <input type="text" class="form-control" name="nomusuario" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contraseña</label>
                                <input type="password" class="form-control" name="claveacceso" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary-custom btn-custom">
                                    <i class="fas fa-sign-in-alt"></i> Entrar
                                </button>
                            </div>
                        </form>

                        <div class="mt-3 p-2 bg-light rounded">
                            <small>
                                <strong>Prueba:</strong><br>
                                admin / Admin789*<br>
                                joseph / User789*
                            </small>
                        </div>

                        <div class="text-center mt-3">
                            <a href="<?= base_url('/registro') ?>" class="btn btn-outline-success btn-custom">
                                <i class="fas fa-user-plus"></i> Registrarse
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>