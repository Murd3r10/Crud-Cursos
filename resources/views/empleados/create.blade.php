<form action="{{url('/empleado')}}" method="post" enctype="multipart/form-data">
    <label for="Nombre">Nombre:</label>
    <input type="text" id="Nombre" name="Nombre">
    <br>
    <label for="ApellidoPaterno">Apellido Paterno:</label>
    <input type="text" id="ApellidoPaterno" name="ApellidoPaterno">
    <br>
    <label for="ApellidoMaterno">Apellido Materno:</label>
    <input type="text" id="ApellidoMaterno" name="ApellidoMaterno">
    <br>
    <label for="Correo">Correo:</label>
    <input type="text" id="Correo" name="Correo">
    <br>
    <label for="Foto">Foto:</label>
    <input type="text" id="Foto" name="Foto">
    <br>
    <input type="submit" value="Guardar Datos">
</form>