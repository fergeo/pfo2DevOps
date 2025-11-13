<?php
// index.php - simple homepage that lists records from geografia.paises
// Base de datos: geografia
// Tabla: paises
// Host (contenedor MySQL en docker-compose): mysqlPFO2
// Puerto interno: 3306

$DB_HOST = 'mysqlPFO2';
$DB_PORT = 3306;
$DB_NAME = 'geografia';
$DB_USER = 'fernando';
$DB_PASS = '12345';

// Crear conexión
$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

// Verificar conexión
if ($mysqli->connect_errno) {
    http_response_code(500);
    echo "<h1>Error de conexión a la base de datos</h1>";
    echo "<p>Detalle: " . htmlspecialchars($mysqli->connect_error) . "</p>";
    exit;
}

// Consulta SQL
$sql = "SELECT idPaises, nombre, superficie, capital, poblacion, cantEstados FROM paises ORDER BY idPaises";
$result = $mysqli->query($sql);

if ($result === false) {
    http_response_code(500);
    echo "<h1>Error en la consulta</h1>";
    echo "<p>" . htmlspecialchars($mysqli->error) . "</p>";
    $mysqli->close();
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Listado de Países</title>
<style>
body { font-family: Arial, Helvetica, sans-serif; margin: 24px; background:#f7f7f7; color:#222; }
h1 { color:#1a73e8; }
table { border-collapse: collapse; width:100%; background:#fff; box-shadow:0 1px 3px rgba(0,0,0,0.06); }
th, td { padding:8px 12px; border:1px solid #e6e6e6; text-align:left; }
th { background:#f1f5f9; }
.container { max-width:1000px; margin:0 auto; }
.small { color:#666; font-size:0.9rem; }
</style>
</head>
<body>
<div class="container">
  <h1>Listado de países</h1>
  <p class="small">
    Datos cargados desde la tabla <strong>paises</strong> (base: <?php echo htmlspecialchars($DB_NAME); ?>).
  </p>
  <?php if ($result->num_rows === 0): ?>
    <p>No hay registros.</p>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Superficie (km²)</th>
          <th>Capital</th>
          <th>Población</th>
          <th>Estados</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['idPaises']); ?></td>
            <td><?php echo htmlspecialchars($row['nombre']); ?></td>
            <td><?php echo htmlspecialchars($row['superficie']); ?></td>
            <td><?php echo htmlspecialchars($row['capital']); ?></td>
            <td><?php echo htmlspecialchars($row['poblacion']); ?></td>
            <td><?php echo htmlspecialchars($row['cantEstados']); ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php endif; ?>
  <p class="small">
    Si no ves datos, comprobá que el contenedor <code>mysqlPFO2</code> esté corriendo y que la base <code>geografia</code> y la tabla <code>paises</code> existan.
  </p>
</div>
</body>
</html>
<?php
$result->free();
$mysqli->close();
?>
