<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Admin App</title>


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

height:100vh;

display:flex;

align-items:center;

justify-content:center;

}



/* CONTENEDOR */

.container{

text-align:center;

background:#24170f;

padding:50px;

border-radius:25px;

border:1px solid #4b3423;

width:500px;

box-shadow:0 15px 40px rgba(0,0,0,.5);

}



.logo{

font-size:55px;

margin-bottom:20px;

}



h1{

color:#7BC96F;

font-size:40px;

margin-bottom:15px;

}



p{

color:#ddd;

font-size:18px;

line-height:1.5;

margin-bottom:35px;

}




.buttons{

display:flex;

gap:20px;

justify-content:center;

}



a{

text-decoration:none;

padding:14px 30px;

border-radius:12px;

font-weight:bold;

transition:.3s;

}



.login{

background:#5FA052;

color:white;

}



.login:hover{

background:#7BC96F;

color:#1b1510;

}




.register{

border:1px solid #5FA052;

color:#7BC96F;

}



.register:hover{

background:#5FA052;

color:white;

}



</style>


</head>


<body>


<div class="container">


<div class="logo">

🌿

</div>



<h1>

Admin App

</h1>


<p>

Organiza tus proyectos, espacios de trabajo y notas en un solo lugar.

</p>



<div class="buttons">


<a class="login" href="{{route('login')}}">

Iniciar sesión

</a>



<a class="register" href="{{route('register')}}">

Crear cuenta

</a>



</div>



</div>



</body>

</html>
