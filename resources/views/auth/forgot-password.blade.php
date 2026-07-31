<x-guest-layout>

<style>

body{
    background:#1b1510;
}


/* Tarjeta */

.forgot-card{

    background:#24170f;

    border:1px solid #4b3423;

    border-radius:20px;

    padding:35px;

    box-shadow:0 15px 35px rgba(0,0,0,.5);

}



/* Titulo */

.title{

    color:#7BC96F;

    font-size:30px;

    font-weight:bold;

    text-align:center;

    margin-bottom:20px;

}



/* Texto */

.text-info{

    color:#ddd;

    text-align:center;

    margin-bottom:25px;

    line-height:1.5;

}




/* Etiquetas */

label{

    color:#ddd !important;

}



/* Input */

input{

    background:#2b1b12 !important;

    color:white !important;

    border-color:#5a3d28 !important;

}



input:focus{

    border-color:#7BC96F !important;

    box-shadow:0 0 0 2px rgba(123,201,111,.3);

}



/* Botón */

.reset-button{

    background:#5FA052 !important;

    border:none !important;

    color:white !important;

    border-radius:10px;

    padding:12px 25px;

}



.reset-button:hover{

    background:#7BC96F !important;

    color:#1b1510 !important;

}



</style>





<div class="forgot-card">



<h1 class="title">

🌿 Recuperar contraseña

</h1>





<div class="text-info">

{{ __('Forgot your password? No problem. Just let us know your email address and we will send you a password reset link.') }}

</div>





<x-auth-session-status

class="mb-4"

:status="session('status')" />







<form method="POST" action="{{ route('password.email') }}">

@csrf






<div>


<x-input-label

for="email"

:value="__('Email')" />




<x-text-input

id="email"

class="block mt-1 w-full"

type="email"

name="email"

:value="old('email')"

required

autofocus

autocomplete="username" />




<x-input-error

:messages="$errors->get('email')"

class="mt-2" />


</div>








<div class="flex items-center justify-end mt-4">


<x-primary-button class="reset-button">


{{ __('Email Password Reset Link') }}


</x-primary-button>



</div>





</form>




</div>



</x-guest-layout>
