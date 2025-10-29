<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PruebaDatos</title>
</head>
<body>
    
    <?php
    use alexagotseva\pc\Datos\DatosComponentes;
        require_once "../src/data/DatosComponentes.php";

        // if ($_SERVER["REQUEST_METHOD"] =="POST") {

        // }
        
        echo "<pre>";
        print_r(DatosComponentes::obtenerDatos("ram"));
        echo "</pre>";

        // Funciona con todos, tanto placa, como ram y cpu.

        // echo "<pre>";
        // print_r(DatosComponentes::obtenerDatos("cpu"));
        // echo "</pre>";
        // echo "<pre>";
        // print_r(DatosComponentes::obtenerDatos("placa"));
        // echo "</pre>";


    ?>

</body>
</html>