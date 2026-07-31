<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Crear Workspace</title>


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

    min-height:100vh;

    display:flex;

    justify-content:center;

    align-items:center;

}



/* CONTENEDOR */

.container{

    background:#24170f;

    width:450px;

    padding:40px;

    border-radius:20px;

    border:1px solid #4b3423;

    box-shadow:0 10px 30px rgba(0,0,0,.4);

}





h1{

    text-align:center;

    margin-bottom:30px;

    color:#7BC96F;

}




label{

    display:block;

    margin-bottom:8px;

    color:#ddd;

}




input,
textarea{


    width:100%;

    padding:14px;

    margin-bottom:20px;

    background:#2b1b12;

    color:white;

    border:1px solid #4b3423;

    border-radius:10px;

    outline:none;


}



input:focus,
textarea:focus{

    border-color:#5FA052;

}



textarea{

    height:120px;

    resize:none;

}





button{

    width:100%;

    padding:14px;

    background:#5FA052;

    color:white;

    border:none;

    border-radius:12px;

    font-size:16px;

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

    margin-top:20px;

    color:#aaa;

    text-decoration:none;

}



.back:hover{

    color:#7BC96F;

}



</style>


</head>



<body>



<div class="container">



<h1>

🌿 Crear Workspace

</h1>



<form action="{{ route('workspaces.store') }}" method="POST">

@csrf



<label>
Nombre del Workspace
</label>


<input
type="text"
name="nombre"
placeholder="Ejemplo: Proyecto Laravel"
required
>




<label>
Descripción
</label>



<textarea

name="descripcion"

placeholder="Describe tu workspace..."

></textarea>




<button type="submit">

Crear Workspace

</button>



</form>



<a class="back" href="{{route('dashboard')}}">

← Volver al Dashboard

</a>



</div>



</body>


</html>
