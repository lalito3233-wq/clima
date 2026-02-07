<?php
$proyecto = "Clima";
$grupo = "5B";


$ciudades = [
    "Ciudad de México" => ["lat" => 19.4326, "lon" => -99.1332],
    "Guadalajara"     => ["lat" => 20.6597, "lon" => -103.3496],
    "Monterrey"       => ["lat" => 25.6866, "lon" => -100.3161]
];

//ciudades
$ciudadSeleccionada = $_GET['ciudad'] ?? "Ciudad de México";
$latitud = $ciudades[$ciudadSeleccionada]['lat'];
$longitud = $ciudades[$ciudadSeleccionada]['lon'];


$apiUrl = "http://www.7timer.info/bin/api.pl?lon=$longitud&lat=$latitud&product=civil&output=json";
$response = @file_get_contents($apiUrl);
$datos = $response ? json_decode($response, true) : null;
$clima = $datos['dataseries'][0] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $proyecto; ?></title>
    <style>
        * {
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }
        body {
            margin: 0;
            min-height: 100vh;
            background: linear-gradient(135deg, #eef2f7, #dfe6ed);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            background: #ffffff;
            width: 340px;
            padding: 24px;
            border-radius: 14px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }
        h1 {
            margin: 0;
            font-size: 20px;
            color: #2d3436;
            text-align: center;
        }
        h2 {
            margin-top: 4px;
            font-size: 14px;
            color: #636e72;
            text-align: center;
            font-weight: normal;
        }
        .divider {
            height: 1px;
            background: #ecf0f1;
            margin: 16px 0;
        }
        label {
            font-size: 13px;
            color: #555;
        }
        select, button {
            width: 100%;
            margin-top: 6px;
            padding: 8px 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
        }
        button {
            background: #0984e3;
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 12px;
        }
        button:hover {
            background: #0873c7;
        }
        .info p {
            margin: 6px 0;
            font-size: 14px;
            color: #2d3436;
        }
        .error {
            color: #d63031;
            font-weight: 500;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="card">
    <h1>🌦 Servicio del Clima</h1>
    <h2><?php echo $proyecto . " · Grupo " . $grupo; ?></h2>

    <div class="divider"></div>

    <form method="get">
        <label>Selecciona una ciudad</label>
        <select name="ciudad">
            <?php foreach ($ciudades as $nombre => $coords): ?>
                <option value="<?php echo $nombre; ?>"
                    <?php echo ($nombre == $ciudadSeleccionada) ? "selected" : ""; ?>>
                    <?php echo $nombre; ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Consultar clima</button>
    </form>

    <div class="divider"></div>

    <?php if ($clima): ?>
        <div class="info">
            <p><strong>Ciudad:</strong> <?php echo $ciudadSeleccionada; ?></p>
            <p><strong>Temperatura:</strong> <?php echo $clima['temp2m']; ?> °C</p>
            <p><strong>Pronóstico:</strong> <?php echo $clima['weather']; ?></p>
            <p><strong>Viento:</strong>
                <?php echo $clima['wind10m']['direction']; ?>
                (<?php echo $clima['wind10m']['speed']; ?> km/h)
            </p>
        </div>
    <?php else: ?>
        <p class="error">No se pudo obtener el clima.</p>
    <?php endif; ?>
</div>

</body>
</html>
