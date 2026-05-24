<!DOCTYPE html>
<html>
<head>
    <title>Empleados</title>

    <style>

        body{
            font-family:Arial;
            background:#f4f6f9;
            padding:40px;
        }

        .contenedor{
            width:90%;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0px 0px 10px rgba(0,0,0,0.1);
        }

        h1{
            color:#2c3e50;
        }

        .btn{
            text-decoration:none;
            padding:10px 15px;
            border-radius:5px;
            color:white;
            font-weight:bold;
            border:none;
            cursor:pointer;
        }

        .nuevo{
            background:#27ae60;
        }

        .editar{
            background:#2980b9;
        }

        .eliminar{
            background:#c0392b;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        th{
            background:#34495e;
            color:white;
            padding:12px;
        }

        td{
            padding:12px;
            border-bottom:1px solid #ddd;
        }

        tr:hover{
            background:#f2f2f2;
        }

    </style>

</head>
<body>

<div class="contenedor">

<h1>Lista de Empleados</h1>

<a class="btn nuevo"
   href="{{ route('empleados.create') }}">

   Nuevo Empleado

</a>

<table>

<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Cargo</th>
    <th>Salario</th>
    <th>Fecha</th>
    <th>Acciones</th>
</tr>

@foreach($empleados as $empleado)

<tr>

    <td>{{ $empleado->id }}</td>
    <td>{{ $empleado->nombre }}</td>
    <td>{{ $empleado->cargo }}</td>
    <td>{{ $empleado->salario }}</td>
    <td>{{ $empleado->fecha_contratacion }}</td>

    <td>

        <a class="btn editar"
           href="{{ route('empleados.edit', $empleado->id) }}">

           Editar

        </a>

        <form action="{{ route('empleados.destroy', $empleado->id) }}"
              method="POST"
              style="display:inline;">

            @csrf
            @method('DELETE')

            <button class="btn eliminar"
                    type="submit">

                    Eliminar

            </button>

        </form>

    </td>

</tr>

@endforeach

</table>

</div>

</body>
</html>

