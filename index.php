<?php

// 1) Conexión a la base de datos 
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "tienda";

//Creamos la conexión usando MySQLi.
$mysqli = new mysqli($host, $user, $pass, $db);

// Validamos si ocurrió un error al conectar.
// si falla detenemos la ejecución.
if ($mysqli->connect_errno) {
  die("Error de conexión: " . $mysqli->connect_error);
}

// Manejo del formulario (INSERT) -----------------------
// Si llega una petición POST significa que el usuario envió el formulario.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Quitamos espacios y forzamos tipo numérico.
  $nombre = trim($_POST['nombre'] ?? '');
  $precio = floatval($_POST['precio'] ?? 0);

  // Validaciones mínimas del lado servidor.
  if ($nombre !== '' && $precio > 0) {
    // Usamos sentencia preparada para evitar inyecciones SQL.
    $stmt = $mysqli->prepare("INSERT INTO productos (nombre, precio) VALUES (?, ?)");
    $stmt->bind_param("sd", $nombre, $precio);
    $stmt->execute();
    $stmt->close();
  }

  // Redirigimos para evitar reenvío del formulario al refrescar.
  header("Location: index.php");
  exit;
}

// Si llega un parámetro GET 'toggle en este caso' cambiamos 0-'1 o 1-'0 con una sola consulta.
if (isset($_GET['toggle'])) {
  $id = intval($_GET['toggle']); // Convertimos a entero por seguridad.
  $mysqli->query("UPDATE productos SET adquirido = 1 - adquirido WHERE id = $id");

  // Redirigimos para limpiar la URL y recargar la lista.
  header("Location: index.php");
  exit;
}

// Obtenemos todos los productos del más reciente al más antiguo.
$res   = $mysqli->query("SELECT * FROM productos ORDER BY id DESC");
$items = $res->fetch_all(MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Tienda (mini)</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Estilos rápidos en línea para simplicidad en la práctica -->
  <style>
    body{font-family:Arial, sans-serif; max-width:720px; margin:24px auto;}
    table{width:100%; border-collapse:collapse;}
    td,th{border:1px solid #ddd; padding:8px; text-align:left;}
    form{margin:16px 0; display:flex; gap:12px; flex-wrap:wrap;}
    label{display:flex; flex-direction:column; font-size:14px;}
    .ok{color:green; font-weight:bold;}
    .btn{padding:6px 10px; text-decoration:none; border:1px solid #555; border-radius:6px;}
  </style>
</head>
<body>
  <h1>Inventario simple</h1>

  <!-- Formulario, asegura validación básica en el navegador -->
  <form method="post">
    <label>Nombre:
      <input name="nombre" required>
    </label>
    <label>Precio:
      <input name="precio" type="number" step="0.01" required>
    </label>
    <button>Agregar</button>
  </form>

  <!--Tabla con listado y acción 'Toggle' ------------->
  <table>
    <thead>
      <tr>
        <th>ID</th><th>Nombre</th><th>Precio</th><th>Adquirido</th><th>Acción</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach($items as $p): ?>
        <tr>
          <td><?= htmlspecialchars($p['id']) ?></td>
          <td><?= htmlspecialchars($p['nombre']) ?></td>
          <td><?= number_format($p['precio'], 2) ?></td>
          <td><?= $p['adquirido'] ? '<span class="ok">Sí</span>' : 'No' ?></td>
          <!-- Enlace que activa el 'toggle' del campo adquirido -->
          <td><a class="btn" href="?toggle=<?= intval($p['id']) ?>">Toggle</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</body>
</html>
