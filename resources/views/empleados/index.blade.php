MOSTRAR LA LISTA DE EMPLEADOS
<table class="table table-light">
    <thead class="thead-light">
        <tr>
            <th>Nombre</th>
            <th>Apellido Paterno</th>
            <th>Apellido Materno</th>
            <th>Correo</th>
            <th>Foto</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($empleados as $empleado)
        <tr>
            <td></td>
            <td>{{$empleado->nombre}}</td>
            <td>{{$empleado->ApellidoPaterno}}</td>
            <td>{{$empleado->ApellidoMaterno}}</td>
            <td>{{$empleado->correo}}</td>
            <td>
                <img src="{{ asset('storage'.'/'.$empleado->foto) }}" width="100">
                
            </td>
            <td>
                <a href="{{url('/empleado/'.$empleado->id.'/edit')}}">
                    Editar
                </a>

                | 
                <form action="{{ url('/empleado/'.$empleado->id) }}" method="POST" >
                    @csrf
                    {{method_field('DELETE')}}
                    <button type="submit" onclick="return confirm('¿Estás seguro de que deseas eliminar a este empleado?');" value="Borrar">Borrar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>