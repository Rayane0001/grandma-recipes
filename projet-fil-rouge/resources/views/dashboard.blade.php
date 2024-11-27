<h1>Bienvenue sur le tableau de bord, {{ Auth::user()->name }} !</h1>
<div>
    <a href="#" id="logout">Logout</a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</div>
<script>
    document.getElementById('logout').addEventListener("click", (event) => {
        document.getElementById('logout-form').submit();
    });
</script>
