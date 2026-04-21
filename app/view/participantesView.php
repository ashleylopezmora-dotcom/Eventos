<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Lista de Participantes</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/participantes.css">
  <link rel="stylesheet" href="assets/css/DataTables/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="assets/css/DataTables/css/dataTables.bootstrap4.min.css">
</head>
<body>

  <div class="container">
    <h1 class="my-4">Lista de Participantes</h1>
    <table id="userTable" class="table table-striped table-bordered" style="width:100%">
      <thead>
        <tr>
            <th>Id</th>
            <th>Cedula</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        </tbody>
    </table>

    <div class="button-container mt-3">
      <a href="?" class="btn btn-secondary">Menu Principal</a>
    </div>
  </div>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

  <script src="assets/js/DataTables/datatables.min.js"></script>
  <script src="assets/js/DataTables/js/dataTables.bootstrap4.min.js"></script>

  <script src="assets/js/participantes.js"></script>

</body>
</html>