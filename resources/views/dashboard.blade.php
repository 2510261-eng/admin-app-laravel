<!DOCTYPE html>
<html lang="es">

<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}


body{

    background:#1b1510;
    color:white;

}


.container{

    display:flex;
    min-height:100vh;

}



/* SIDEBAR */

.sidebar{

    width:260px;
    background:#24170f;
    padding:25px;

    display:flex;
    flex-direction:column;

    border-right:1px solid #4b3423;

}



.logo{

    font-size:28px;
    font-weight:bold;

    margin-bottom:40px;

    color:#5FA052;

}



.menu a{

    display:block;

    color:#d8d8d8;

    text-decoration:none;

    padding:14px;

    border-radius:10px;

    margin-bottom:10px;

    transition:.3s;

}



.menu a:hover{

    background:#3a2618;

    color:#7BC96F;

}



/* USUARIO */

.user{

    margin-top:auto;

    border-top:1px solid #4b3423;

    padding-top:20px;

}



.user p{

    margin-bottom:15px;

    color:#ddd;

}



.logout{

    width:100%;

    padding:12px;

    border:none;

    border-radius:10px;

    cursor:pointer;

    background:#8b3a2b;

    color:white;

    font-weight:bold;

}



.logout:hover{

    background:#b84d38;

}





/* CONTENIDO */

.content{

    flex:1;

    padding:40px;

}



.header{

    display:flex;

    justify-content:space-between;

    align-items:center;

}



.header h1{

    font-size:35px;

}





/* BOTONES */

.create{

    background:#5FA052;

    color:white;

    padding:12px 22px;

    border-radius:12px;

    text-decoration:none;

    font-weight:bold;

    display:inline-block;

    transition:.3s;

}



.create:hover{

    background:#7BC96F;

    color:#1b1510;

}





/* GRID DE WORKSPACES */

.cards{

    display:grid;

    grid-template-columns:
    repeat(auto-fill,minmax(380px,1fr));

    gap:30px;

    margin-top:40px;

}





/* TARJETA WORKSPACE */

.card{

    background:#2b1b12;

    border:1px solid #4b3423;

    padding:25px;

    border-radius:15px;

    transition:.3s;

}



.card:hover{

    transform:translateY(-6px);

    border-color:#5FA052;

}



.card h3{

    color:#7BC96F;

    margin-bottom:15px;

    font-size:22px;

}



.card p{

    color:#ddd;

    line-height:1.5;

}



/* WORKSPACE */

.workspace-card{

    padding:30px;

    border-radius:20px;

}



.workspace-header{

    padding-bottom:20px;

    margin-bottom:25px;

    border-bottom:1px solid #4b3423;

}



.workspace-header h3{

    color:#7BC96F;

    font-size:26px;

    margin-bottom:10px;

}



/* SECCION DE TAREAS */

.tasks-section h4{

    color:white;

    font-size:20px;

    margin-bottom:20px;

}





/* TARJETA DE TAREA */

.task-card{

    background:#1b1510;

    border:1px solid #4b3423;

    border-left:5px solid #5FA052;

    padding:18px;

    border-radius:12px;

    margin-bottom:15px;

    display:flex;

    justify-content:space-between;

    align-items:center;

    transition:.3s;

}



.task-card:hover{

    background:#332116;

    transform:translateX(5px);

}



.task-card h5{

    color:#7BC96F;

    font-size:18px;

    margin-bottom:8px;

}



.task-card p{

    color:#ddd;

    font-size:14px;

}



/* ESTADO DE TAREA */

.status{

    background:#4b3423;

    color:#ffffff;

    padding:10px 18px;

    border-radius:10px;

    font-size:13px;

    font-weight:600;

    margin-left:25px;

    min-width:100px;

    text-align:center;

    border:1px solid #6b4a32;

}





/* BOTON AGREGAR TAREA */

.workspace-card .create{

    margin-top:15px;

}





/* VACIO */

.empty{

    margin-top:20px;

    color:#aaa;

}




/* RESPONSIVE */

@media(max-width:900px){


.container{

    flex-direction:column;

}


.sidebar{

    width:100%;

}


.cards{

    grid-template-columns:1fr;

}


}

.top-dashboard-card{

    margin-bottom:40px;

}


.dashboard-columns{

    display:grid;

    grid-template-columns:1fr 1fr;

    gap:40px;

}



.weather-column{

    border-right:1px solid #4b3423;

    padding-right:40px;

}



.stats-column{

    padding-left:10px;

}



.top-dashboard-card strong{

    color:#7BC96F;

}



@media(max-width:900px){

    .dashboard-columns{

        grid-template-columns:1fr;

    }


    .weather-column{

        border-right:none;

        border-bottom:1px solid #4b3423;

        padding-right:0;

        padding-bottom:20px;

    }

}
.edit-btn{

    background:#5FA052;

    color:white;

    padding:8px 18px;

    border-radius:8px;

    text-decoration:none;

    font-size:14px;

    font-weight:600;

    transition:.3s;

    display:inline-block;

}


.edit-btn:hover{

    background:#7BC96F;

    color:#1b1510;

}
.delete-btn{

    background:#5FA052;

    color:white;

    padding:8px 18px;

    border-radius:8px;

    border:none;

    font-size:14px;

    font-weight:600;

    cursor:pointer;

    transition:.3s;

}


.delete-btn:hover{

    background:#7BC96F;

    color:#1b1510;

    transform:translateY(-2px);

}
.workspace-actions{

    display:flex;

    justify-content:center;

    align-items:center;

    gap:15px;

    margin-top:20px;

}



.workspace-actions form{

    margin:0;

}



.workspace-actions .edit-btn,
.workspace-actions .delete-btn{

    width:120px;

    text-align:center;

}



.edit-btn{

    background:#5FA052;

    color:white;

    padding:10px 20px;

    border-radius:10px;

    text-decoration:none;

    font-weight:600;

    display:inline-block;

    transition:.3s;

}



.edit-btn:hover{

    background:#7BC96F;

    color:#1b1510;

}



.delete-btn{

    background:#8b3a2b;

    color:white;

    padding:10px 20px;

    border-radius:10px;

    border:none;

    cursor:pointer;

    font-weight:600;

    transition:.3s;

}



.delete-btn:hover{

    background:#b84d38;

}
</style>

</head>


<body>


<div class="container">



<!-- MENU -->

<aside class="sidebar">


<div class="logo">

🌿 Admin App

</div>



<div class="menu">


<a href="{{route('dashboard')}}">

🏠 Dashboard

</a>



<a href="{{route('workspaces.create')}}">

➕ Nuevo Workspace

</a>



<a href="{{route('tasks.create')}}">

✅ Nueva Tarea

</a>


<a href="#">

⚙ Configuración


</a>


</div>



<div class="user">


<p>

👤 {{Auth::user()->name}}

</p>



<form method="POST" action="{{route('logout')}}">

@csrf


<button class="logout">

Cerrar sesión

</button>


</form>



</div>



</aside>





<!-- CONTENIDO -->

<main class="content">
<!-- WORKSPACES -->

<div class="header">


<h1>

Mis Workspaces

</h1>

</div>

<div class="card top-dashboard-card">


<div class="dashboard-columns">


    <!-- COLUMNA CLIMA -->

    <div class="weather-column">

        <h3>
            🌤 Clima actual
        </h3>


        <h2>
            {{$weather['name']}}
        </h2>


        <p>
            🌡 Temperatura:
            {{$weather['main']['temp']}} °C
        </p>


        <p>
            🌧 Estado:
            {{$weather['weather'][0]['description']}}
        </p>


        <p>
            💧 Humedad:
            {{$weather['main']['humidity']}} %
        </p>

    </div>





    <!-- COLUMNA ESTADISTICAS -->

    <div class="stats-column">


        <h3>
            📊 Estadísticas
        </h3>


        <p>
            🌿 Workspaces:
            <strong>
                {{count($workspaces)}}
            </strong>
        </p>


        <p>
            📋 Tareas totales:
            <strong>
                {{count($tasks)}}
            </strong>
        </p>


        <p>
            ✅ Completadas:
            <strong>
                {{ $tasks->where('estado','completada')->count() }}
            </strong>
        </p>


        <p>
            ⏳ Pendientes:
            <strong>
                {{ $tasks->where('estado','pendiente')->count() }}
            </strong>
        </p>


    </div>


</div>


</div>
<a class="create" href="{{route('workspaces.create')}}">

+ Crear Workspace

</a>
<div class="cards">

@forelse($workspaces as $workspace)

<div class="card workspace-card">

    <div class="workspace-header">
        <h3>
            🌿 {{$workspace->nombre}}
        </h3>

        <p>
            {{$workspace->descripcion}}
        </p>

    </div>


    <div class="tasks-section">

        <h4>
            📋 Tareas
        </h4>


        @forelse($workspace->tasks as $task)
        <div class="task-card">


<div>

<h5>
{{$task->titulo}}
</h5>


<p>
{{$task->descripcion}}
</p>


<p>
📅 Vence:
{{$task->fecha_limite}}
</p>


<a href="{{route('tasks.edit',$task->id)}}" class="edit-btn">
    Editar
</a>


<form action="{{route('tasks.destroy',$task->id)}}"
method="POST"
style="display:inline">


@csrf

<form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline">

    @csrf

    @method('DELETE')


    <button type="submit" class="delete-btn">
        Eliminar
    </button>


</div>



<span class="status">
{{$task->estado}}
</span>


<div>



</form>
</form>


</div>
</div>
        @empty

        <p class="empty">
            No hay tareas todavía
        </p>

        @endforelse


    </div>


    <a class="create"
       href="{{route('tasks.create')}}">
        + Agregar tarea
    </a>
    <h3>Opciones del WorkSpace</h3>
<div class="workspace-actions">


    <a href="{{route('workspaces.edit',$workspace->id)}}" class="edit-btn">
        Editar
    </a>



    <form action="{{route('workspaces.destroy',$workspace->id)}}" method="POST">

        @csrf
        @method('DELETE')


        <button
        type="submit"
        class="delete-btn"
        onclick="return confirm('¿Seguro que deseas eliminar este workspace?')">

            Eliminar

        </button>


    </form>


</div>
</div>


@empty


<p class="empty">
No tienes workspaces todavía.
</p>


@endforelse


</div>

</div>

</main>

</div>



</body>

</html>
