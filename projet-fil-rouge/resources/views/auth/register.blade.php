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

    <form class="login-form" action="{{route('register.post')}}" method="post">
        @csrf
        <div class="form-header">
            <h3>Enregistrement</h3>
            <p>Enregistrement pour l'accès à l'application</p>
        </div>
        <!--Nom Input-->
        <div class="form-group">
            <input type="text" name="name" class="form-input" placeholder="Prénom Nom" value="{{ old('name') }}">
        </div>
        <!--Email Input-->
        <div class="form-group">
            <input type="text" name="email" class="form-input" placeholder="email@exemple.com" value="{{ old('email') }}">
        </div>
        <!--Password Input-->
        <div class="form-group">
            <input type="password" name="password" class="form-input" placeholder="mot de passe">
        </div>
        <!--Confirm Password Input-->
        <div class="form-group">
            <input type="password" name="password_confirmation" class="form-input" placeholder="Confirmez mot de passe">
        </div>
        <!--Register Button-->
        <div class="form-group">
            <button class="form-button" type="submit">Enregistrement</button>
        </div>
        <div class="form-footer">
            Vous avez déjà un compte ? <a href="{{route('login')}}">Connexion</a>
        </div>
    </form>
</div><!--/.wrap-->
