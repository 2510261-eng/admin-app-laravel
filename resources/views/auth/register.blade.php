<x-guest-layout>

<style>

body{
    background:#1b1510;
}


/* Tarjeta */

.register-card{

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



/* Botón */

.register-button{

    background:#5FA052 !important;

    border:none !important;

    color:white !important;

    border-radius:10px;

    padding:12px 25px;

}



.register-button:hover{

    background:#7BC96F !important;

    color:#1b1510 !important;

}



/* Links */

a{

    color:#7BC96F !important;

}


</style>



<div class="register-card">



<h1 class="title">

🌿 Crear cuenta

</h1>




<form method="POST" action="{{ route('register') }}">

@csrf




<!-- Name -->

<div>

<x-input-label for="name" :value="__('Name')" />


<x-text-input

id="name"

class="block mt-1 w-full"

type="text"

name="name"

:value="old('name')"

required

autofocus

autocomplete="name" />



<x-input-error :messages="$errors->get('name')" class="mt-2" />

</div>







<!-- Email -->


<div class="mt-4">


<x-input-label for="email" :value="__('Email')" />



<x-text-input

id="email"

class="block mt-1 w-full"

type="email"

name="email"

:value="old('email')"

required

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

autocomplete="new-password" />



<x-input-error :messages="$errors->get('password')" class="mt-2" />


</div>







<!-- Confirm Password -->


<div class="mt-4">


<x-input-label for="password_confirmation" :value="__('Confirm Password')" />



<x-text-input

id="password_confirmation"

class="block mt-1 w-full"

type="password"

name="password_confirmation"

required

autocomplete="new-password" />



<x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />



</div>







<div class="flex items-center justify-end mt-4">


<a

class="underline text-sm"

href="{{ route('login') }}">

{{ __('Already registered?') }}

</a>




<x-primary-button class="ms-4 register-button">

{{ __('Register') }}

</x-primary-button>



</div>




</form>



</div>



</x-guest-layout>
