<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sobre - Centro de Cursos</title>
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
          <a class="nav-link" href="{{ route ('principal') }}">Início</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('cursos') }}">Cursos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('sobre') }}">Sobre</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('contato') }}">Contato</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Banner -->
<section class="bg-light py-5 text-center">
  <div class="container">
    <h1 class="display-5">Sobre Nossa Instituição</h1>
    <p class="lead">
      Conheça nossa história, missão e compromisso com a formação profissional.
    </p>
  </div>
</section>

<!-- História -->
<section class="container py-5">
  <div class="row align-items-center">

    <div class="col-md-6">
      <img src="https://picsum.photos/600/400?random=10" class="img-fluid rounded shadow" alt="Instituição">
    </div>

    <div class="col-md-6">
      <h2>Nossa História</h2>
      <p>
        O Centro de Cursos Técnicos foi fundado com o objetivo de oferecer
        educação profissional de qualidade, preparando estudantes para os
        desafios do mercado de trabalho moderno.
      </p>
      <p>
        Ao longo dos anos, a instituição expandiu sua estrutura, incorporou
        novas tecnologias educacionais e passou a oferecer diversos cursos
        técnicos nas áreas de tecnologia, gestão, indústria e meio ambiente.
      </p>
      <p>
        Hoje somos reconhecidos por formar profissionais qualificados,
        inovadores e preparados para contribuir com o desenvolvimento da
        sociedade.
      </p>
    </div>

  </div>
</section>

<!-- Missão Visão Valores -->
<section class="bg-light py-5">
  <div class="container">

    <div class="text-center mb-4">
      <h2>Nossos Princípios</h2>
      <p class="text-muted">Os pilares que orientam nossa instituição</p>
    </div>

    <div class="row g-4">

      <div class="col-md-4">
        <div class="card h-100 shadow text-center">
          <div class="card-body">
            <h4 class="card-title">Missão</h4>
            <p class="card-text">
              Promover educação técnica de excelência, formando profissionais
              capacitados para atuar com ética, inovação e responsabilidade.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow text-center">
          <div class="card-body">
            <h4 class="card-title">Visão</h4>
            <p class="card-text">
              Ser referência em ensino técnico e tecnológico,
              contribuindo para o desenvolvimento econômico e social.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 shadow text-center">
          <div class="card-body">
            <h4 class="card-title">Valores</h4>
            <p class="card-text">
              Ética, inovação, responsabilidade social, sustentabilidade
              e compromisso com a qualidade educacional.
            </p>
          </div>
        </div>
      </div>

    </div>

  </div>
</section>

<!-- Equipe -->
<section class="container py-5">

  <div class="text-center mb-4">
    <h2>Nossa Equipe</h2>
    <p class="text-muted">Profissionais dedicados à educação</p>
  </div>

  <div class="row g-4">

    <div class="col-md-4">
      <div class="card shadow text-center">
        <img src="https://picsum.photos/300/300?random=20" class="card-img-top" alt="Diretor">
        <div class="card-body">
          <h5 class="card-title">Carlos Silva</h5>
          <p class="card-text">Diretor Acadêmico</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow text-center">
        <img src="https://picsum.photos/300/300?random=21" class="card-img-top" alt="Coordenadora">
        <div class="card-body">
          <h5 class="card-title">Ana Oliveira</h5>
          <p class="card-text">Coordenadora Pedagógica</p>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card shadow text-center">
        <img src="https://picsum.photos/300/300?random=22" class="card-img-top" alt="Professor">
        <div class="card-body">
          <h5 class="card-title">Ricardo Souza</h5>
          <p class="card-text">Professor de Tecnologia</p>
        </div>
      </div>
    </div>

  </div>

</section>

<!-- Rodapé -->
<footer class="bg-dark text-light text-center py-3">
  <p class="mb-0">© 2026 Centro de Cursos Técnicos - Todos os direitos reservados</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>