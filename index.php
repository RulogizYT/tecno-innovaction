<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
  $conexion = new mysqli("localhost", "root", "", "ingenieria_info");
  $conexion->set_charset("utf8mb4");

  $conexion->query("CREATE TABLE IF NOT EXISTS visitas (
      id INT AUTO_INCREMENT PRIMARY KEY,
      fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  )");

  $conexion->query("INSERT INTO visitas (fecha) VALUES (NOW())");

  $result = $conexion->query("SELECT COUNT(*) AS total FROM visitas");
  $fila = $result->fetch_assoc();
  $visitas = (int)$fila['total'];
} catch (Exception $e) {
  $visitas = 0;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ingeniería Informática</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
body{margin:0;font-family:Segoe UI;background:#f4f6f8}
header{background:#0a2540;color:#fff;padding:20px}
nav a{color:#fff;margin-right:10px;text-decoration:none}
.card{background:#fff;margin:30px auto;padding:30px;max-width:900px;border-radius:15px}
.stat{background:#1d4ed8;color:white;padding:20px;border-radius:12px;margin:10px;display:inline-block}
</style>
</head>
<body>
<header>
  <div style="display:flex;align-items:center;gap:15px">
    <img src="logo info.png" alt="Logo Ingeniería Informática" style="height:55px">
    <h2>Ingeniería Informática</h2>
  </div>
  <nav>
    <a href="index.php" class="nav-btn">Inicio</a>
    <a href="caracteristicas.php" class="nav-btn">Características</a>
    <a href="perfil.php" class="nav-btn">Perfil</a>
    <a href="campo.php" class="nav-btn">Campo Laboral</a>
    <a href="admin.php" class="nav-btn">Administrador</a>
  </nav>
</header>


<div class="card">
<h1>Ingeniería Informática</h1>
<p>Carrera enfocada en el desarrollo de software y tecnología.</p>
<div class="stat">
<h2><?php echo $visitas; ?></h2>
<p>Visitas</p>
</div>
</div>
</body>
</html>
