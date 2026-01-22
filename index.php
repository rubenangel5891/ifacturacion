<?php 

require_once "Config/Config.php";   // Importa la configuración de la base de datos

$ruta = !empty($_GET['url']) ? $_GET['url'] : 'Home'; 
$array = explode("/", $ruta);
$controlador = $array[0];   // Captura el nombre del controlador
$metodo = "index";          // Método por defecto
$parametro = "";         // Parámetro por defecto   

if(!empty($array[1])){      //  Verifica si hay un método especificado
    $metodo = $array[1];
}

if(!empty($array[2])){   // Verifica si hay un parámetro especificado   
    for($i=2; $i<count($array); $i++){
        $parametro .= $array[$i].",";
    }
    $parametro = trim($parametro, ","); // Elimina la coma final
}

require_once "Config/App/autoload.php";     // Carga automática de clases autoload

$rutaControlador = "Controllers/".$controlador.".php";  // Contruye la ruta del controlador
if(file_exists($rutaControlador)){      // Verifica si el archivo del controlador existe
    require_once $rutaControlador;      // Incluye el archivo del controlador
    $controlador = new $controlador;    // Crea una instancia del controlador    
    if(method_exists($controlador, $metodo)){   // Verifica si el método existe en el controlador
        $controlador->$metodo($parametro);  // Llama al método del controlador con el parámetro
    }else{
        echo "No existe el método";
    }
}else{
    echo "No existe el controlador";
}
