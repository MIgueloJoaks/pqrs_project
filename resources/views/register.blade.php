<form action="{{ route('register') }}" method="POST">
    @csrf
    <h2>Registrarse</h2>

    <br><input type="text" name="name" placeholder="Nombre" value="{{ old('name') }}"><br>
    @error('name') <span>{{ $message }}</span> @enderror

    <br><input type="email" name="email" placeholder="Correo" value="{{ old('email') }}"><br>
    @error('email') <span>{{ $message }}</span> @enderror

    <br><input type="password" name="password" placeholder="Contraseña"><br>
    @error('password') <span>{{ $message }}</span> @enderror

    <br><input type="password" name="password_confirmation" placeholder="Confirmar contraseña"><br>

    <br><button type="submit">Registrarse</button>
    <br><a href="{{ route('login') }}">¿Ya tienes una cuenta? Inicia sesión aquí</a>
</form>