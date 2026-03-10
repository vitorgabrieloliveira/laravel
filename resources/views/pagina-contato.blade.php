<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contato - Centro de Cursos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Centro de Cursos</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('principal') }}">Início</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Cursos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="sobre.html">Sobre</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" href="#">Contato</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Banner -->
<section class="bg-light py-5 text-center">
  <div class="container">
    <h1 class="display-5">Entre em Contato</h1>
    <p class="lead">
      Tem alguma dúvida sobre nossos cursos? Envie uma mensagem para nossa equipe.
    </p>
  </div>
</section>

<!-- Contato -->
<section class="container py-5">
  <div class="row g-4">

    <!-- Formulário -->
    <div class="col-md-7">
      <h3>Envie uma mensagem</h3>

      <form>

        <div class="mb-3">
          <label class="form-label">Nome</label>
          <input type="text" class="form-control" placeholder="Digite seu nome">
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" placeholder="Digite seu email">
        </div>

        <div class="mb-3">
          <label class="form-label">Assunto</label>
          <input type="text" class="form-control" placeholder="Assunto da mensagem">
        </div>

        <div class="mb-3">
          <label class="form-label">Mensagem</label>
          <textarea class="form-control" rows="5" placeholder="Digite sua mensagem"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Enviar Mensagem</button>

      </form>
    </div>

    <!-- Informações -->
    <div class="col-md-5">
      <h3>Informações de Contato</h3>

      <div class="card shadow mb-3">
        <div class="card-body">
          <p><strong>📍 Endereço:</strong><br>
          Rua Exemplo, 123 - Centro<br>
          Cidade - SP</p>

          <p><strong>📞 Telefone:</strong><br>
          (15) 1234-5678</p>

          <p><strong>📧 Email:</strong><br>
          contato@centrodecursos.com</p>

          <p><strong>🕒 Horário de Atendimento:</strong><br>
          Segunda a Sexta<br>
          08:00 às 18:00</p>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- Mapa -->
<section class="container pb-5">
  <h3 class="mb-3 text-center">Nossa Localização</h3>

  <div class="ratio ratio-16x9">
    <iframe 
      src="https://maps.google.com/maps?q=sao%20paulo&t=&z=13&ie=UTF8&iwloc=&output=embed"
      loading="lazy">
    </iframe>
  </div>
</section>

<!-- Rodapé -->
<footer class="bg-dark text-light text-center py-3">
  <p class="mb-0">© 2026 Centro de Cursos Técnicos - Todos os direitos reservados</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>