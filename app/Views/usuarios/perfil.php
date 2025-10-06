<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titulo ?></title>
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
        .avatar-circle {
            border: 4px solid #667eea;
            transition: all 0.3s ease;
        }
        .avatar-circle:hover {
            transform: scale(1.05);
            border-color: #764ba2;
        }
        .info-card {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: none;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .info-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn-custom {
            border-radius: 25px;
            padding: 8px 20px;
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
        .badge-admin {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
        }
        .badge-user {
            background: linear-gradient(135deg, #4ecdc4 0%, #44a08d 100%);
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header text-white">
                        <h4><i class="fas fa-user-circle"></i> <?= $titulo ?></h4>
                        <small>Gestiona tu información personal</small>
                    </div>
                    
                    <div class="card-body">
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success">
                                <?= session()->getFlashdata('success') ?>
                            </div>
                        <?php endif; ?>

                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger">
                                <?= session()->getFlashdata('error') ?>
                            </div>
                        <?php endif; ?>

                        <!-- Avatar -->
                        <div class="text-center mb-4">
                            <?php if ($usuario['avatar']): ?>
                                <img src="<?= base_url($usuario['avatar']) ?>" alt="Avatar" class="rounded-circle avatar-circle" style="width: 150px; height: 150px; object-fit: cover;">
                            <?php else: ?>
                                <div class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center avatar-circle" style="width: 150px; height: 150px;">
                                    <span style="font-size: 3rem; color: white;">👤</span>
                                </div>
                            <?php endif; ?>
                            
                            <form action="<?= base_url('/perfil') ?>" method="post" enctype="multipart/form-data" class="mt-3">
                                <div class="mb-3">
                                    <input type="file" class="form-control" name="avatar" accept="image/*" id="avatarInput">
                                </div>
                                <div class="d-flex gap-2 justify-content-center">
                                    <button type="submit" class="btn btn-primary-custom btn-custom btn-sm">
                                        <i class="fas fa-upload"></i> Cambiar Avatar
                                    </button>
                                    <?php if ($usuario['avatar']): ?>
                                        <button type="submit" name="quitar" value="1" class="btn btn-danger btn-custom btn-sm">
                                            <i class="fas fa-trash"></i> Quitar Avatar
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </div>

                        <!-- Información del Usuario -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="card info-card">
                                    <div class="card-body">
                                        <h6><i class="fas fa-id-card text-primary"></i> ID de Usuario</h6>
                                        <p class="mb-0"><?= $usuario['id'] ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card info-card">
                                    <div class="card-body">
                                        <h6><i class="fas fa-user text-primary"></i> Nombres</h6>
                                        <p class="mb-0"><?= $usuario['nombres'] ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card info-card">
                                    <div class="card-body">
                                        <h6><i class="fas fa-users text-primary"></i> Apellidos</h6>
                                        <p class="mb-0"><?= $usuario['apellidos'] ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card info-card">
                                    <div class="card-body">
                                        <h6><i class="fas fa-at text-primary"></i> Usuario</h6>
                                        <p class="mb-0"><?= $usuario['nomusuario'] ?></p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card info-card">
                                    <div class="card-body">
                                        <h6><i class="fas fa-shield-alt text-primary"></i> Nivel</h6>
                                        <span class="badge <?= $usuario['nivelacceso'] === 'ADMIN' ? 'badge-admin' : 'badge-user' ?> px-3 py-2">
                                            <?= $usuario['nivelacceso'] ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card info-card">
                                    <div class="card-body">
                                        <h6><i class="fas fa-calendar text-primary"></i> Registro</h6>
                                        <p class="mb-0"><?= date('d/m/Y', strtotime($usuario['create_at'])) ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Botones -->
                        <div class="text-center mt-4">
                            <a href="<?= base_url('/dashboard') ?>" class="btn btn-primary-custom btn-custom me-2">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                            <a href="<?= base_url('/logout') ?>" class="btn btn-outline-secondary btn-custom">
                                <i class="fas fa-sign-out-alt"></i> Salir
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('avatarInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Buscar la imagen del avatar o crear una nueva
                    let avatarImg = document.querySelector('img[alt="Avatar"]');
                    if (!avatarImg) {
                        // Si no hay imagen, reemplazar el div con emoji
                        const avatarDiv = document.querySelector('.text-center.mb-4');
                        avatarDiv.innerHTML = '<img src="' + e.target.result + '" alt="Avatar" class="rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">' + avatarDiv.innerHTML;
                    } else {
                        avatarImg.src = e.target.result;
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>