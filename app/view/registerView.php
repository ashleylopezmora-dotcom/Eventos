<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Participantes</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/registerParticipantes.css">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4"><?php echo isset($userData) ? 'Modificar Participante' : 'Registro de Participantes'; ?></h2>
    <form method="post" class="form-box border p-4 rounded bg-light shadow-sm">
        <?php if(isset($userData)): ?>
            <input type="hidden" name="id" value="<?php echo $userData['id']; ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label for="cedula" class="form-label">Cédula</label>
            <input type="text" class="form-control" id="cedula" pattern="[0-9]{5,15}" title="Solo números. Mínimo 5 y máximo 15 dígitos" name="cedula"  placeholder="12345678" value="<?php echo $userData['cedula'] ?? ''; ?>" required>
        </div>

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" pattern="[A-Za-z ]{3,30}" title="Solo letras. Entre 2 y 30 caracteres" name="nombre" placeholder="Pedro" value="<?php echo $userData['nombre'] ?? ''; ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$" placeholder="ejemplo@correo.com" value="<?php echo $userData['email'] ?? ''; ?>" required title="Debe tener el formato correcto: ejemplo@dominio.com">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary"><?php echo isset($userData) ? 'Guardar Cambios' : 'Registrar'; ?></button>
            <a href="?" class="btn btn-secondary">Menú Principal</a>
        </div>
    </form>
</div>

<?php if(isset($result)) {echo $result;} else{echo "";}?>
<!-- Bootstrap Bundle JS local -->
<script src="assets/bootstrap/js/bootstrap.bundle.js"></script>
</body>
</html>
