<div class="form-card">
  <h2 class="form-title">Dados do Item</h2>

  <div class="input-field">
    <input
      type="text"
      name="titulo"
      placeholder=" "
      value="{{ isset($linha->titulo) ? $linha->titulo : '' }}"
    >
    <label>Título</label>
  </div>

  <div class="input-field">
    <input
      type="text"
      name="descricao"
      placeholder=" "
      value="{{ isset($linha->descricao) ? $linha->descricao : '' }}"
    >
    <label>Descrição</label>
  </div>

  <div class="input-field">
    <input
      type="text"
      name="valor"
      placeholder=" "
      value="{{ isset($linha->valor) ? $linha->valor : '' }}"
    >
    <label>Valor</label>
  </div>

  <div class="file-field input-field">
    <div class="btn blue">
      <span>Imagem</span>
      <input type="file" name="arquivo" accept="image/*">
    </div>
    <div class="file-path-wrapper">
      <input class="file-path validate" type="text" placeholder="Nenhum arquivo selecionado">
    </div>
  </div>

  @if(isset($linha->imagem))
    <div class="input-field">
      <img width="150" src="{{ asset($linha->imagem) }}" alt="Imagem do item" />
    </div>
  @endif

  <div class="input-field">
  <p>
    <label>
      <input
        type="checkbox"
        name="publicado"
        value="sim"
        {{ isset($linha->publicado) && $linha->publicado == 'sim' ? 'checked' : '' }}
      >
      <span>Publicar?</span>
    </label>
  </p>
</div>

  <div class="margin"></div>

  <div class="spacer"></div>
</div>

<style>
  *, *::before, *::after { box-sizing: border-box; }
  html, body { margin: 0; padding: 0; }

  .form-card {
    max-width: 720px;
    margin: 32px auto;
    background: #ffffff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
  }

  .form-title {
    font-size: 1.375rem;
    font-weight: 700;
    margin: 0 0 18px;
    color: #0f172a;
  }

  .input-field {
    position: relative;
    margin-bottom: 22px;
  }

  .input-field input[type="text"],
  .input-field input[type="file"],
  .file-field .file-path-wrapper input.file-path {
    width: 90%;
    padding: 14px 14px 14px 14px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    outline: none;
    font-size: 0.975rem;
    transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
    background-color: #fff;
  }

  .input-field input[type="text"]:focus,
  .file-field .file-path-wrapper input.file-path:focus {
    border-color:rgb(246, 59, 184);
    box-shadow: 0 0 0 4px rgba(59,130,246,.12);
  }

  .input-field input[type="text"] + label {
    position: absolute;
    left: 12px;
    top: 12px;
    padding: 0 6px;
    font-size: 0.95rem;
    color: #64748b;
    background: transparent;
    transition: transform .18s ease, color .18s ease, top .18s ease, background-color .18s ease, font-size .18s ease;
    pointer-events: none;
    }

  .input-field input[type="text"]::placeholder { color: transparent; }

  .input-field input[type="text"]:focus + label,
  .input-field input[type="text"]:not(:placeholder-shown) + label {
    top: -8px;
    font-size: 0.78rem;
    background: #ffffff;
    color:rgb(235, 37, 96);
    transform: translateY(0);
  }

  .file-field {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 22px;
  }

  .file-field .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 16px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
    background:rgb(235, 37, 202); 
    color: #fff;
    font-weight: 600;
    white-space: nowrap;
    transition: filter .2s ease, transform .08s ease;
  }

  .file-field .btn.blue { background:rgb(235, 37, 192) !important; }
  .file-field .btn:hover { filter: brightness(1.08); }
  .file-field .btn:active { transform: translateY(1px); }

  .file-field .file-path-wrapper {
    flex: 1;
  }

  .file-field .file-path-wrapper input.file-path {
    height: 48px;
  }

  .input-field img {
    display: block;
    width: 150px;
    height: auto;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    border: 1px solid #e2e8f0;
  }

  .spacer {
    height: 16px;
  }

  .margin {
    margin-bottom: 50px;
  }

</style>