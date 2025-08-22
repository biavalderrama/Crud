
<html>
    <head>
      <title>@yield('titulo')</title>
      <!--Import Google Icon Font-->
      <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
      <!--Import materialize.css-->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">

      <!--Let browser know website is optimized for mobile-->
      <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    </head>

    <body>

    <nav>
  <div class="nav-wrapper deep-pink">
    <a href="#!" class="brand-logo">Projeto Cursos</a>
    <a href="#" data-target="mobile" class="sidenav-trigger">
      <i class="material-icons">menu</i>
    </a>

    <ul class="menu-desktop hide-on-med-and-down">
      @if(Auth::guest()) 
        <li><a href="{{route('login')}}">Login</a></li>
      @else 
        <li><a href="{{route('home')}}">Home</a></li>
        <li><a href="{{route('admin.alunos')}}">Alunos</a></li>
        <li><a href="{{route('admin.cursos')}}">Cursos</a></li>
        <li><a href="#">{{Auth::user()->name}}</a></li>
        <li><a href="{{ route('login.sair') }}">Sair</a></li>
      @endif
    </ul>
  </div>
</nav>


        <ul class="sidenav" id="mobile">
        @if(Auth::guest()) 
<li><a href="{{route('login')}}">Login</a></li>

@else 
<li><a href="{{route('home')}}">Home</a></li>
<li><a href="{{route('admin.alunos')}}">Alunos</a></li>
<li><a href="{{route('admin.cursos')}}">Cursos</a></li>
<li><a href="#">{{Auth::user()->name}}</a></li>
<li><a href="{{ route('login.sair') }}">Sair</a></li>
@endif
        </ul>

        <style>
.nav-wrapper {
  display: flex !important;
  align-items: center !important;
  justify-content: space-between !important;
  padding: 0 24px;
}

.deep-pink {
  background-color: #550224 !important;
}

.brand-logo {
  font-size: 1.75rem;
  font-weight: 700;
  color: #fff !important;
}

.menu-desktop {
  display: flex;
  gap: 25px;
  margin: 0;
  padding: 0;
  list-style: none;
  margin-left: auto;
}
.menu-desktop li a {
  color: #fff;
  font-weight: 500;
  text-decoration: none;
  transition: color 0.2s;
}

.menu-desktop li a:hover {
  color: #f48fb1;
}

.sidenav-trigger i {
  color: #fff;
  font-size: 2rem;
}
</style>
