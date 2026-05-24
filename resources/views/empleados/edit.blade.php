<style>
    <style>
       body{ font-family:Arial; background:#f4f6f9; padding:40px; }
     .contenedor{ width:500px; margin:auto; background:white; padding:30px; border-radius:10px; box-shadow:0px 0px 10px rgba(0,0,0,0.1); } 
     input{ width:100%; padding:10px; margin-top:5px; } button
     { background:#27ae60; color:white; border:none; padding:12px; width:100%; margin-top:20px; cursor:pointer; }
      </style>
</style>
<h1>Editar Empleado</h1>

<form action="{{ route('empleados.update', $empleado->id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <input type="text"
           name="nombre"
           value="{{ $empleado->nombre }}">

    <br><br>

    <input type="text"
           name="cargo"
           value="{{ $empleado->cargo }}">

    <br><br>

    <input type="number"
           step="0.01"
           name="salario"
           value="{{ $empleado->salario }}">

    <br><br>

    <input type="date"
           name="fecha_contratacion"
           value="{{ $empleado->fecha_contratacion }}">

    <br><br>

    <button type="submit">
        Actualizar
    </button>

</form>