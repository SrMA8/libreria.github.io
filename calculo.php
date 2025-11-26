<?php
if ($_POST) {
    $libros = $_POST['libros'];   
    $dias = $_POST['dias'];      

    $multa_base = 5 * $libros;          
    $multa_dias = 2 * $dias * $libros;  

    $total = $multa_base + $multa_dias;

    if ($dias == 0) {
        $total = $total * 0.80; 
    }

    echo "<h3>Total a pagar: $" . $total . "</h3>";
}
?>