<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["cantidad"])) {

        $cantidad = intval($_POST["cantidad"]);

        if ($cantidad > 0) {

            $precio = 2000;
            $total = $precio * $cantidad;
            
            if($total > 40000)
                {

                $descuento = $total * 0.4;
                $total = $total - $descuento;

                }else{



                } 

            echo "El total es: " . $total;

        } else {
            echo "La cantidad debe ser mayor a 0.";
        }

    } else {
        echo "No se recibió la cantidad.";
    }

} else {
    echo "Acceso no permitido.";
}

?>
