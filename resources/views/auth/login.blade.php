<x-guest-layout>

<style>

body{
    background:#1b1510;
}


/* Tarjeta principal */
.login-card{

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

    margin-bottom:25px;

}



/* Etiquetas */

label{

    color:#ddd !important;

}



/* Inputs */

input{

    background:#2b1b12 !important;

    color:white !important;

    border-color:#5a3d28 !important;

}



input:focus{

    border-color:#7BC96F !important;

    box-shadow:0 0 0 2px rgba(123,201,111,.3);

}



/* Checkbox */

input[type="checkbox"]{

    accent-color:#5FA052;

}



/* Boton */

.login-button{

    background:#5FA052 !important;

    border:none !important;

    color:white !important;

    border-radius:10px;

    padding:12px 25px;

}



.login-button:hover{

    background:#7BC96F !important;

    color:#1b1510 !important;

}



/* Link */

a{

    color:#7BC96F !important;

}



</style>



<div class="login-card">


<h1 class="title">

🌿 Iniciar sesión

</h1>



<!-- Session Status -->

<x-auth-session-status class="mb-4" :status="session('status')" />



<form method="POST" action="{{ route('login') }}">

@csrf



<!-- Email Address -->

<div>

<x-input-label for="email" :value="__('Email')" />



<x-text-input
id="email"
class="block mt-1 w-full"
type="email"
name="email"
:value="old('email')"
required
autofocus
autocomplete="username" />



<x-input-error :messages="$errors->get('email')" class="mt-2" />

</div>





<!-- Password -->

<div class="mt-4">


<x-input-label for="password" :value="__('Password')" />



<x-text-input

id="password"

class="block mt-1 w-full"

type="password"

name="password"

required

autocomplete="current-password" />



<x-input-error :messages="$errors->get('password')" class="mt-2" />

</div>





<!-- Remember Me -->

<div class="block mt-4">


<label for="remember_me" class="inline-flex items-center">


<input

id="remember_me"

type="checkbox"

class="rounded"

name="remember">



<span class="ms-2 text-sm text-gray-400">

{{ __('Remember me') }}

</span>


</label>


</div>






<div class="flex items-center justify-end mt-4">


@if (Route::has('password.request'))


<a

class="underline text-sm"

href="{{ route('password.request') }}">

{{ __('Forgot your password?') }}

</a>


@endif




<x-primary-button class="ms-3 login-button">

{{ __('Log in') }}

</x-primary-button>



</div>




</form>



</div>



</x-guest-layout>
