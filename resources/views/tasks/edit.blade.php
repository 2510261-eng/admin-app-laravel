<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Editar tarea</title>


<style>

body{

    background:#1b1510;

    color:white;

    font-family:'Segoe UI', sans-serif;

    padding:40px;

}


.container{

    max-width:600px;

    margin:auto;

    background:#2b1b12;

    padding:30px;

    border-radius:20px;

    border:1px solid #4b3423;

}


h1{

    color:#7BC96F;

    margin-bottom:25px;

}


label{

    display:block;

    margin-top:15px;

    margin-bottom:8px;

    color:#ddd;

}


input,
textarea,
select{


    width:100%;

    padding:12px;

    border-radius:10px;

    border:1px solid #4b3423;

    background:#1b1510;

    color:white;

}


textarea{

    height:100px;

    resize:none;

}


button{

    margin-top:25px;

    background:#5FA052;

    color:white;

    border:none;

    padding:12px 25px;

    border-radius:10px;

    cursor:pointer;

    font-weight:bold;

}


button:hover{

    background:#7BC96F;

    color:#1b1510;

}


a{

    color:#7BC96F;

    text-decoration:none;

}


</style>

</head>


<body>


<div class="container">


<h1>
✏️ Editar tarea
</h1>



<form action="{{route('tasks.update',$task->id)}}" method="POST">


@csrf

@method('PUT')



<label>
Workspace
</label>


<select name="workspace_id">


@foreach($workspaces as $workspace)


<option
value="{{$workspace->id}}"

@if($task->workspace_id == $workspace->id)

selected

@endif

>

{{$workspace->nombre}}

</option>


@endforeach


</select>




<label>
Título
</label>


<input

type="text"

name="titulo"

value="{{$task->titulo}}"



>



<label>
Descripción
</label>


<textarea name="descripcion">{{$task->descripcion}}</textarea>




<label>
Estado
</label>


<select name="estado">


<option value="pendiente"

@if($task->estado == 'pendiente')

selected

@endif

>

Pendiente

</option>



<option value="completada"

@if($task->estado == 'completada')

selected

@endif

>

Completada

</option>


</select>




<label>
Fecha límite
</label>


<input

type="date"

name="fecha_limite"

value="{{$task->fecha_limite}}"

>




<button type="submit">

Guardar cambios

</button>



</form>



<br>


<a href="{{route('dashboard')}}">

← Volver al dashboard

</a>



</div>


</body>

</html>
