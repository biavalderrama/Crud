@extends('layout.site')

@section('titulo','Cursos')

@section('conteudo')

<style>
  .container {
    max-width: 960px !important;
    margin: 40px auto !important;
    padding: 20px !important;
    background: #fff !important;
    border-radius: 12px !important;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08) !important;
  }

  h3.center {
    text-align: center;
    font-size: 1.6rem;
    font-weight: 700;
    color: #d81b60;
    margin-bottom: 24px;
  }

  .list-cursos table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0,0,0,.05);
  }

  .list-cursos thead {
    background: #f8f9fa;
  }

  .list-cursos thead th, .list-cursos thead td {
    font-weight: 700;
    text-transform: uppercase;
    font-size: 0.9rem;
    padding: 14px 12px;
    color: #555;
    border-bottom: 2px solid #eee;
  }

  .list-cursos tbody tr { transition: background 0.15s ease; }
  .list-cursos tbody tr:hover { background: #fdf1f6; }

  .list-cursos tbody td {
    padding: 14px 12px;
    border-bottom: 1px solid #eee;
    font-size: 0.95rem;
    color: #333;
    vertical-align: middle;
  }

  .list-cursos tbody img {
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    object-fit: cover;
  }

  .btn {
    display: inline-block;
    padding: 10px 16px;
    border-radius: 8px;
    font-size: 0.9rem;
    font-weight: 600;
    text-decoration: none;
    color: #fff !important;
    transition: filter 0.2s, transform 0.08s;
  }
  .btn:hover { filter: brightness(1.1); }
  .btn:active { transform: translateY(1px); }
  .btn.pink, .btn.deep-pink { background-color: #d81b60 !important; }
  .btn.red { background-color: #e53935 !important; margin-left: 6px; }

  .row.actions { margin-top: 20px; text-align: right; }
</style>

<div class='container list-cursos'>
 <h3 class='center'>Lista de Cursos</h3>
    <div class='row'>
        <table>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Título</th>
                    <th>Descrição</th>
                    <th>Publicado</th>
                    <th>Valor</th>
                    <th>Imagem</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
            @foreach($rows as $row)
                <tr>
                    <td>{{ $row->id }}</td>
                    <td>{{ $row->titulo }}</td>
                    <td>{{ $row->descricao }}</td>
                    <td>{{ $row->publicado }}</td>
                    <td>{{ $row->valor }}</td>
                    <td><img src="{{ asset($row->imagem) }}" alt="{{ $row->titulo }}" height="80" width="80"></td>
                    <td>
                        <a class='btn deep-pink' href="{{ route('admin.cursos.editar',$row->id) }}">Alterar</a>
                        <a class='btn red' href="{{ route('admin.cursos.excluir',$row->id) }}">Excluir</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>   
    </div>
    <div class='row actions'>
        <a class='btn pink' href="{{ route('admin.cursos.adicionar')}}">Adicionar</a>
    </div>
</div>

@endsection
