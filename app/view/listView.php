<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Lista de Participantes</title>
  <link rel="stylesheet" href="../eventos/assets/css/participantes.css">
</head>
<body>

  <div class="container">
    <h1>Lista de Participantes</h1>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Cedula</th>
          <th>Nombre</th>
          <th>Email</th>
          <th>Estado</th>
        </tr>
      </thead>
      <tbody>
        <!-- Se realiza un bucle (foreach) para mostrar los usuarios -->
      <?php foreach($result as $users){?>
        <tr>
          <td><?php echo $users["id"]; ?></td>
          <td><?php echo $users["nombre"]; ?></td>
          <td><?php echo $users["cedula"]; ?></td>
          <td><?php echo $users["email"]; ?></td>
          <td><?php echo $users["estado"]; ?></td>
        </tr>
        <?php }?>
        <!-- Se cierra el ciclo -->
      </tbody>
    </table>

    <div class="button-container">
      <a href="?" class="btn">Menu Principal</a>
    </div>
  </div>

</body>
</html>