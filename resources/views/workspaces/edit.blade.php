<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Editar Workspace</title>


<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}


body{

    background:#1b1510;
    color:white;

}


.container{

    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

}



.card{

    background:#2b1b12;

    border:1px solid #4b3423;

    width:450px;

    padding:35px;

    border-radius:20px;

}



h1{

    color:#7BC96F;

    margin-bottom:25px;

    text-align:center;

}



label{

    color:#ddd;

    font-weight:600;

}



input,
textarea{


    width:100%;

    margin-top:8px;

    margin-bottom:20px;

    padding:12px;

    background:#1b1510;

    color:white;

    border:1px solid #4b3423;

    border-radius:10px;

}



textarea{

    height:120px;

    resize:none;

}



button{

    width:100%;

    background:#5FA052;

    color:white;

    padding:12px;

    border:none;

    border-radius:10px;

    font-weight:bold;

    cursor:pointer;

    transition:.3s;

}



button:hover{

    background:#7BC96F;

    color:#1b1510;

}



.back{

    display:block;

    text-align:center;

    margin-top:15px;

    color:#aaa;

    text-decoration:none;

}


.back:hover{

    color:white;

}


</style>


</head>



<body>


<div class="container">



<div class="card">



<h1>
🌿 Editar Workspace
</h1>




<form action="{{route('workspaces.update',$workspace->id)}}" method="POST">


@csrf

@method('PUT')



<label>
Nombre del Workspace
</label>


<input
type="text"
name="nombre"
value="{{$workspace->nombre}}">





<label>
Descripción
</label>


<textarea name="descripcion">{{$workspace->descripcion}}</textarea>




<button type="submit">

Guardar cambios

</button>



<a class="back" href="{{route('dashboard')}}">
← Volver al Dashboard
</a>



</form>



</div>



</div>



</body>

</html>
