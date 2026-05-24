<style>
       body{ font-family:Arial; background:#f4f6f9; padding:40px; }
     .contenedor{ width:500px; margin:auto; background:white; padding:30px; border-radius:10px; box-shadow:0px 0px 10px rgba(0,0,0,0.1); } 
     input{ width:100%; padding:10px; margin-top:5px; } button
     { background:#27ae60; color:white; border:none; padding:12px; width:100%; margin-top:20px; cursor:pointer; }
      </style>
<h1>Nuevo Empleado</h1>

</style>
<form action="{{ route('empleados.store') }}"
      method="POST">

    @csrf

    <input type="text"
           name="nombre"
           placeholder="Nombre">

    <br><br>

    <input type="text"
           name="cargo"
           placeholder="Cargo">

    <br><br>

    <input type="number"
           step="0.01"
           name="salario"
           placeholder="Salario">

    <br><br>

    <input type="date"
           name="fecha_contratacion">

    <br><br>

    <button type="submit">
        Guardar
    </button>

</form>