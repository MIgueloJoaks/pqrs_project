<h2>Iniciar sesión</h2>
<form action="{{ route('login') }}" method="POST">
    @csrf
    <input type="email" name="email" placeholder="Correo" value="{{ old('email') }}">
    @error('email') <span>{{ $message }}</span> @enderror

    <br><input type="password" name="password" placeholder="Contraseña"><br>

    <br><button type="submit">Iniciar sesión</button><br>
    <a href="{{ route('register') }}">¿No tienes una cuenta? Regístrate aquí</a>

</form>
