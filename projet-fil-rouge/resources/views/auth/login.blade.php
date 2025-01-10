<div class="wrap">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form class="login-form" action="{{route('login.post')}}" method="post">
        @csrf
        <div class="form-header">
            <h3>Connexion</h3>
            <p>Accès au tableau de bord</p>
        </div>
        <!--Email Input-->
        <div class="form-group">
            <input type="text" name="email" class="form-input" placeholder="email@exemple.com" value="{{ old('email') }}">
        </div>
        <!--Password Input-->
        <div class="form-group">
            <input type="password" name="password" class="form-input" placeholder="mot de passe">
        </div>
        <!--Remember Me Checkbox-->
        <div class="remember">
            <input type="checkbox" name="remember" id="remember">
            <label for="remember">Se souvenir de moi</label>
        </div>
        <!--Login Button-->
        <div class="form-group">
            <button class="form-button" type="submit">Connexion</button>
        </div>
        <div class="form-footer">
            Vous n'avez pas de compte ? <a href="{{route('register')}}">Enregistrement</a>
        </div>
    </form>
</div><!--/.wrap-->
