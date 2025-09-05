<label for="Nombre">Nombre:</label>
    <input type="text" name="nombre" value="{{isset($empleado->nombre) ? $empleado->nombre : ''}}" id="nombre"><br>

    <label for="ApellidoPaterno">Apellido Paterno:</label>
    <input type="text" name="ApellidoPaterno" value="{{isset($empleado->ApellidoPaterno) ? $empleado->ApellidoPaterno : ''}}" id="ApellidoPaterno"><br>

    <label for="ApellidoMaterno">Apellido Materno:</label>
    <input type="text" name="ApellidoMaterno" value="{{isset($empleado->ApellidoMaterno) ? $empleado->ApellidoMaterno : ''}}" id="ApellidoMaterno"><br>

    <label for="correo">Correo:</label>
    <input type="text" name="correo" value="{{isset($empleado->correo) ? $empleado->correo : ''}}" id="correo"><br>

    <label for="foto">Foto:</label>
    @if(isset($empleado->foto))
    <img src="{{ asset('storage'.'/'.$empleado->foto) }}" width="100"  alt="">
    @endif
    <input type="file" name="foto" value="" id="foto"><br>

    <input type="submit" value="GuardarDatos">