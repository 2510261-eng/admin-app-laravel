<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Crear Tarea</title>

<style>

body{

background:#1b1510;
color:white;
font-family:'Segoe UI',sans-serif;
padding:40px;

}


.container{

max-width:600px;
margin:auto;
background:#2b1b12;
padding:30px;
border-radius:15px;

}


h1{

color:#7BC96F;

}


input, textarea, select{

width:100%;
padding:12px;
margin:10px 0;

background:#1b1510;
color:white;

border:1px solid #4b3423;
border-radius:10px;

}


button{

background:#5FA052;
color:white;

padding:12px 25px;

border:none;
border-radius:10px;

cursor:pointer;

}


</style>

</head>


<body>


<div class="container">


<h1>
Crear tarea
</h1>



<form method="POST" action="{{ route('tasks.store') }}">

@csrf


<label>
Workspace
</label>


<select name="workspace_id">


@foreach($workspaces as $workspace)

<option value="{{ $workspace->id }}">

{{ $workspace->nombre }}

</option>

@endforeach


</select>



<label>
Título
</label>

<input 
type="text"
name="titulo"
placeholder="Título de tarea">



<label>
Descripción
</label>


<textarea 
name="descripcion"
placeholder="Descripción"></textarea>




<label>
Estado
</label>


<select name="estado">


<option value="pendiente">
Pendiente
</option>


<option value="en_progreso">
En progreso
</option>


<option value="completada">
Completada
</option>


</select>



<label>
Fecha límite
</label>


<input 
type="date"
name="fecha_limite">



<button type="submit">

Guardar tarea

</button>


</form>


</div>


</body>

</html>