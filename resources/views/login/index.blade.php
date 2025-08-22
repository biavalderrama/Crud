@extends('layout.site')
@section('titulo','Login')

@section('conteudo')
<style>
.login-card {
    max-width: 380px;
    margin: 80px auto;
    padding: 45px 35px;
    background: linear-gradient(135deg, #f06292, #f8bbd0);
    border-radius: 18px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    position: relative;
    animation: fadeIn 0.6s ease;
}

h3.center {
    text-align: center;
    font-size: 2rem;
    font-weight: 700;
    color: #880e4f;
    margin-bottom: 35px;
    animation: slideDown 0.5s ease;
}

.input-field {
    display: flex;
    align-items: center;
    border: 1.5px solid #e1bee7;
    border-radius: 14px;
    padding: 10px 14px;
    margin-bottom: 28px;
    background-color: #fff;
    transition: all 0.25s ease;
}

.input-field input {
    flex: 1;
    border: none;
    outline: none;
    font-size: 1rem;
    padding-left: 10px;
    background: transparent;
}

.input-field input::placeholder {
    color: transparent;
}

.input-field .icon {
    font-size: 26px;
    color: #d81b60;
}

.input-field label {
    margin-left: 10px;
    font-weight: 500;
    color:rgb(58, 58, 58);
    margin-bottom: 50px !important;
    transition: color 0.25s ease, transform 0.25s ease;
}

.input-field input:focus + label {
    color: #d81b60;
    transform: translateX(2px);
}

.btn-login {
    width: 100%;
    padding: 14px;
    font-size: 1rem;
    font-weight: 700;
    border-radius: 14px;
    background: linear-gradient(135deg, #d81b60, #ec407a);
    color: #fff;
    text-transform: uppercase;
    border: none;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: 0 8px 18px rgba(0,0,0,0.15);
}

.btn-login:hover {
    transform: scale(1.03);
    box-shadow: 0 10px 22px rgba(0,0,0,0.2);
}


@keyframes fadeIn {
    from {opacity: 0; transform: translateY(-20px);}
    to {opacity: 1; transform: translateY(0);}
}

@keyframes slideDown {
    from {opacity: 0; transform: translateY(-30px);}
    to {opacity: 1; transform: translateY(0);}
}
</style>

<div class="login-card">
    <h3 class="center">Entrar</h3>
    <form action="{{ route('login.entrar') }}" method="post">
        {{ csrf_field() }}

        <div class="input-field">
            <span class="material-icons icon">email</span>
            <input type="text" name="email" placeholder=" " required>
            <label>E-mail</label>
        </div>

        <div class="input-field">
            <span class="material-icons icon">lock</span>
            <input type="password" name="senha" placeholder=" " required>
            <label>Senha</label>
        </div>

        <button class="btn-login">Entrar</button>
    </form>
</div>
@endsection
