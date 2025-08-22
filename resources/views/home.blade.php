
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
            </div>
        </nav>


<div class= "conteudo">
    <div class="cards">
        <div href="{{route('admin.cursos')}}" class="card" id="p">
            <p> <svg class="svg1" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M680-360q-17 0-28.5-11.5T640-400v-160q0-17 11.5-28.5T680-600h120q17 0 28.5 11.5T840-560v40h-60v-20h-80v120h80v-20h60v40q0 17-11.5 28.5T800-360H680Zm-300 0v-240h160q17 0 28.5 11.5T580-560v40q0 17-11.5 28.5T540-480q17 0 28.5 11.5T580-440v40q0 17-11.5 28.5T540-360H380Zm60-150h80v-30h-80v30Zm0 90h80v-30h-80v30Zm-320 60v-200q0-17 11.5-28.5T160-600h120q17 0 28.5 11.5T320-560v200h-60v-60h-80v60h-60Zm60-120h80v-60h-80v60Z"/></svg></p>
            <p class="tip"><a href="{{route('admin.cursos')}}">Cursos</a></p>
            <p class="second-text"><a href="{{route('admin.cursos')}}">Clique aqui para acessar cursos!</a></p>
        </div>
        <div href="{{route('admin.alunos')}}" class="card" id="s">
            <p> <svg class="svg2" xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3"><path d="M40-160v-112q0-34 17.5-62.5T104-378q62-31 126-46.5T360-440q66 0 130 15.5T616-378q29 15 46.5 43.5T680-272v112H40Zm720 0v-120q0-44-24.5-84.5T666-434q51 6 96 20.5t84 35.5q36 20 55 44.5t19 53.5v120H760ZM360-480q-66 0-113-47t-47-113q0-66 47-113t113-47q66 0 113 47t47 113q0 66-47 113t-113 47Zm400-160q0 66-47 113t-113 47q-11 0-28-2.5t-28-5.5q27-32 41.5-71t14.5-81q0-42-14.5-81T544-792q14-5 28-6.5t28-1.5q66 0 113 47t47 113ZM120-240h480v-32q0-11-5.5-20T580-306q-54-27-109-40.5T360-360q-56 0-111 13.5T140-306q-9 5-14.5 14t-5.5 20v32Zm240-320q33 0 56.5-23.5T440-640q0-33-23.5-56.5T360-720q-33 0-56.5 23.5T280-640q0 33 23.5 56.5T360-560Zm0 320Zm0-400Z"/></svg></p>
            <p class="tip"><a href="{{route('admin.alunos')}}">Alunos</a></p>
            <p class="second-text"><a href="{{route('admin.alunos')}}">Clique aqui para acessar alunos!</a></p>
        </div>
    </div>
</div>

@include('layout._rodape')

<style>
.nav-wrapper {
  width: 100%;
  display: flex;
  align-items: center;
  padding: 0 24px;
}

.deep-pink {
  background-color: #550224 !important;
}

.nav-wrapper .brand-logo {
  font-size: 1.75rem;
  font-weight: 700;
  color: #fff;
}

p {
  margin: 0;
  padding: 0;
}

a {
  text-decoration: none;
}

svg {
  height: 60px;
  width: 60px;
  margin-bottom: 8px;
}

.conteudo {
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px 20px;
}

.cards {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
  justify-content: center;
}

.cards .card {
  background-color: #f5f5f5;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  width: 280px;
  height: 160px;
  border-radius: 16px;
  text-align: center;
  cursor: pointer;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  box-shadow: 0 6px 18px rgba(0,0,0,0.08);
}

.cards .card:hover {
  transform: translateY(-6px) scale(1.05);
  box-shadow: 0 12px 25px rgba(0,0,0,0.12);
}

.cards:hover > .card:not(:hover) {
  filter: blur(4px);
  transform: scale(0.95);
}

.cards .card p.tip {
  font-size: 1.1rem;
  font-weight: 700;
  margin-bottom: 6px;
}

.cards .card p.second-text {
  font-size: 0.85rem;
  color: #4b4b4b;
}

.cards .card a {
  color: #1f2937;
  font-weight: 500;
}

#p {
  background-color: #f7dbc0;
}

#s {
  background-color: #f5baf5; 
}

/* SVG específicos */
.svg1 { fill: #88786a; }
.svg2 { fill: #634c63; }

</style>
