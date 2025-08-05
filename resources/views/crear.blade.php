<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center> Vista Crear </center>

    <br>

    <form action= "{{route('producto.formdata')}}" method="POST">
        @csrf

    <label>
        nombre:
        <input type="text" name="nombre">

    </label><br>

    <label>
        precio:
        <input type="text" name="precio">

    </label><br>

    <label>
        existencias:
        <input type="text"name="existencias">

    </label><br>

    boton type submit:
    <button type="submit">Enviar</button>
    <br>

    </form>


</body>
</html>
