<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LIBRERIA</title>
</head>
<body style="text-align: center; background-image: url('libre/Library.png');"> 
    <div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card" style="width: 40rem; background-color: green; padding: 15px;  margin: 10px; border-radius: 5px;">
            <div class="card-body">
                <h1>!Bienvenido a la biblioteca¡</h1>
    
                <form action="calculo.php" method="POST">
                <label>¿Cuántos libros atrasados vas a entregar?</label><br>
                <input type="number" name="libros" placeholder="ejemplo 2" min="1"><br><br>

                <label>¿Cuántos días de retraso tienes?</label><br>
                <input type="number" name="dias" placeholder="ejemplo 5" min="1" required><br><br>

                <button type="submit">Calcular</button>
            </div>
        </div>
    </div>       
</body>
</html>