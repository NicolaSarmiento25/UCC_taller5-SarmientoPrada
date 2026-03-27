<?php
    // 1. Capturar datos del formulario
    $nombres = $_POST['nombres'];
    $fecha = $_POST['fecha_nacimiento'];
    $genero = $_POST['genero'];
    $fecha_visita = $_POST['fecha_visita'];
    $nombre_medico = $_POST['nombre_medico'];
    $genero_medicamentos = $_POST['genero_medicamentos'] ?? '';
    
    // 2. GUARDAR EN ARCHIVO PLANO .TXT
    $archivo = "Pacientes.txt";
    $file = fopen($archivo, "a");
    $texto = "Nombre: " . $nombres . " / Fecha: " . $fecha . " / Genero: " . $genero . " / Fecha de visita: " . $fecha_visita . " / Nombre del medico: " . $nombre_medico . " / Genero medicamentos: " . $genero_medicamentos . "\n";
    fwrite($file, $texto);
    fclose($file);

    // 3. GUARDAR EN ARCHIVO PLANO .JSON
    $archivo = "Pacientes.json";
    $file = fopen($archivo, "a");
    $datos = array(
        "nombre" => $nombres,
        "fecha_nacimiento" => $fecha,
        "genero" => $genero,
        "fecha_visita" => $fecha_visita,
        "nombre_medico" => $nombre_medico,
        "genero_medicamentos" => $genero_medicamentos
    );
    $json = json_encode($datos);
    fwrite($file, $json . "\n");
    fclose($file);


    // 4. GUARDAR EN BASE DE DATOS
    $conexion = new mysqli("localhost", "root", "root", "hospital");
        if ($conexion->connect_error) {
            die("Error de conexion: " . $conexion->connect_error);
        }
    // insertar datos
    $sql = "INSERT INTO pacientes(nombre, fecha, genero)
        VALUES ('$nombres', '$fecha', '$genero')";
        if ($conexion->query($sql)) {
            echo "<h3>Datos guardados correctamente</h3>";
        } else {
            echo "Error: " . $conexion->error;
        }

    $id_paciente = $conexion->insert_id;

    $sql_visita = "INSERT INTO Visitas(id_paciente, fecha_visita, nombre_medico, genero_medicamentos)
        VALUES ('$id_paciente', '$fecha_visita', '$nombre_medico', '$genero_medicamentos')";
        if ($conexion->query($sql_visita)) {
            echo "<h3>Datos de visita guardados correctamente</h3>";
        } else {
            echo "Error: " . $conexion->error;
        }
    $conexion->close();

?>
