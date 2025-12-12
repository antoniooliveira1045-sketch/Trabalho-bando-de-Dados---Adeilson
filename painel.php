<?php
include "conexao.php";
include "menu.php";

// Verifica a conexão logo no início para evitar erros em cascata
if (!isset($conexao) || $conexao->connect_error) {
    die("Erro: Falha na conexão com o banco de dados. Verifique 'conexao.php'.");
}

date_default_timezone_set('America/Sao_Paulo');

/* ============================
    FUNÇÃO DE TRATAMENTO DE ERROS PARA CONSULTAS
============================ */

/**
 * Executa uma consulta e interrompe o script se houver falha, 
 * exibindo a mensagem de erro do MySQL.
 */
function executarConsulta($conexao, $sql, $erro_msg) {
    $resultado = $conexao->query($sql);
    if ($resultado === false) {
        die("Erro Fatal ao buscar: {$erro_msg}. Mensagem do MySQL: " . $conexao->error);
    }
    return $resultado;
}


/* ============================
    FUNÇÕES PARA CONVERTER IDS
============================ */

function nomeCurso($valor) {
    // Se já vier como texto, apenas retorna
    if (!is_numeric($valor)) {
        return $valor;
    }

    // Se vier como número, converte
    $lista = [
        1 => "Desenvolvimento de Sistemas",
        2 => "Informática",
        3 => "Administração",
        4 => "Enfermagem"
    ];

    return $lista[$valor] ?? "Não informado";
}


function nomeResponsavelTipo($id) {
    $lista = [
        1 => "Pai/Mãe",
        2 => "Avô/Avó",
        3 => "Tio/Tia",
        4 => "Irmão/Irmã",
        5 => "Primo/Prima",
        6 => "Outro"
    ];
    return $lista[$id] ?? "Não informado";
}

/* ============================
    CONSULTAS PRINCIPAIS
============================ */

// 1) Total de alunos
$total_alunos = executarConsulta($conexao, "SELECT COUNT(*) AS total_alunos FROM alunos", "Total de alunos")->fetch_assoc()['total_alunos'] ?? 0;

// 2) Quantidade de alunos por curso
$alunos_por_curso = executarConsulta($conexao, "SELECT curso_escolhido, COUNT(*) AS total FROM alunos GROUP BY curso_escolhido", "Alunos por curso");

// 3) Média de idade
$media_idade_query = executarConsulta($conexao, "SELECT AVG(TIMESTAMPDIFF(YEAR, data_nascimento, CURDATE())) AS media_idade FROM alunos", "Média de idade");
$media_idade = $media_idade_query->fetch_assoc()['media_idade'] ?? 0;

// 4) Alunos por tipo de responsável
$alunos_por_responsavel = executarConsulta($conexao, "SELECT tipo_responsavel, COUNT(*) AS total FROM alunos GROUP BY tipo_responsavel", "Alunos por tipo de responsável");

// 5) Bairro com mais alunos
$bairro_mais_alunos_query = executarConsulta($conexao, "SELECT endereco_bairro, COUNT(*) AS total FROM alunos GROUP BY endereco_bairro ORDER BY total DESC LIMIT 1", "Bairro com mais alunos");
$bairro_mais_alunos = $bairro_mais_alunos_query->fetch_assoc();

$bairro_top = $bairro_mais_alunos['endereco_bairro'] ?? 'N/A';
$bairro_total = $bairro_mais_alunos['total'] ?? 0;


// 6) Alunos mais velhos (top 5)
$mais_velhos = executarConsulta($conexao, "SELECT nome_completo, data_nascimento FROM alunos ORDER BY data_nascimento ASC LIMIT 5", "Alunos mais velhos");

// 7) Alunos mais novos (top 5)
$mais_novos = executarConsulta($conexao, "SELECT nome_completo, data_nascimento FROM alunos ORDER BY data_nascimento DESC LIMIT 5", "Alunos mais novos");

// 8) Alunos por bairro
$alunos_por_bairro = executarConsulta($conexao, "SELECT endereco_bairro, COUNT(*) AS total FROM alunos GROUP BY endereco_bairro ORDER BY total DESC", "Alunos por bairro");

// 9) CEP com mais alunos
$alunos_por_cep = executarConsulta($conexao, "SELECT endereco_cep, COUNT(*) AS total FROM alunos GROUP BY endereco_cep ORDER BY total DESC LIMIT 5", "CEPs mais frequentes");

// 10) Responsáveis com mais de 1 aluno (CORREÇÃO FINAL APLICADA AQUI)
$responsaveis_mais = executarConsulta($conexao, "SELECT responsavel_nome, COUNT(*) AS total FROM alunos GROUP BY responsavel_nome HAVING total > 1 ORDER BY total DESC LIMIT 5", "Responsáveis com mais de 1 aluno");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard de Alunos - Elegante</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* 💙 NOVAS CORES: AZUL MARINHO E CINZA PROFISSIONAL 💙 */
:root {
    --cor-principal: #1f3f66; /* Azul Marinho Profundo */
    --cor-secundaria: #8c9ba5; /* Cinza Médio Suave */
    --cor-destaque-primaria: #142a42; /* Azul Marinho Mais Escuro (para cabeçalhos) */
    --cor-destaque-secundaria: #3498db; /* Azul Claro (para números/destaques) */
    --cor-fundo-suave: #f4f6f9; /* Cinza Muito Claro/Off-White */
    --cor-sombra: 0 6px 20px rgba(0,0,0,0.15); /* Sombra mais destacada */
    --cor-texto-principal: #333333;
}

body { 
    background-color: var(--cor-fundo-suave); 
    color: var(--cor-texto-principal);
}
.card { 
    border-radius: 10px; 
    box-shadow: var(--cor-sombra); 
    border: none; /* Remove bordas claras para um visual mais limpo */
    transition: transform 0.3s;
}
.card:hover {
    transform: translateY(-3px); /* Efeito sutil de hover */
}
.card-title { 
    font-weight: 700; 
    color: var(--cor-destaque-primaria);
    opacity: 0.95; 
    border-bottom: 2px solid var(--cor-destaque-secundaria);
    padding-bottom: 5px;
    margin-bottom: 15px;
}

/* Estilizando a NAVBAR injetada pelo menu.php */
.navbar { 
    background-color: #ffffff !important; 
    border-bottom: 4px solid var(--cor-principal); 
}
.nav-link { 
    color: var(--cor-principal) !important; 
    font-weight: 600; 
}
.nav-link:hover { 
    color: var(--cor-destaque-secundaria) !important; 
}
.btn-logout { 
    background-color: #e74c3c; /* Vermelho/Coral */
    color: white !important; 
}
.btn-logout:hover { 
    background-color: #c0392b; 
}

/* Tabelas */
.table th { 
    background-color: var(--cor-destaque-primaria); 
    color: white; 
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
}
.table-striped>tbody>tr:nth-of-type(odd){ 
    background-color: #fcfcfc; /* Branco puro para contraste */
}
.table-hover tbody tr:hover {
    background-color: #e8f4fd !important; /* Azul muito claro no hover */
}

/* Cores dos Dados nos Cards */
.text-primary-mod { 
    color: var(--cor-destaque-secundaria) !important; /* Azul Claro Principal */
    font-size: 3.5rem !important; /* Maior destaque */
}
.text-success-mod { 
    color: #27ae60 !important; /* Verde Limpo */
    font-size: 3.5rem !important; 
}
.text-warning-mod { 
    color: var(--cor-principal) !important; /* Azul Marinho */
}
</style>
</head>

<body>

<div class="container">

  <div class="row g-4 mb-4">
      <div class="col-md-3">
          <div class="card p-3 bg-white text-center">
              <h5 class="card-title">Total de Alunos</h5>
              <p class="fs-3 fw-bold text-primary-mod"><?= $total_alunos ?></p>
          </div>
      </div>

      <div class="col-md-3">
          <div class="card p-3 bg-white text-center">
              <h5 class="card-title">Média de Idade</h5>
              <p class="fs-3 fw-bold text-success-mod"><?= round($media_idade,1) ?> anos</p>
          </div>
      </div>

      <div class="col-md-3">
          <div class="card p-3 bg-white text-center">
              <h5 class="card-title">Bairro Top</h5>
              <p class="fs-5 fw-bold text-warning-mod"><?= $bairro_top ?> (<?= $bairro_total ?>)</p>
          </div>
      </div>

      <div class="col-md-3">
          <div class="card p-3 bg-white">
              <h5 class="card-title text-center">Tipos de Responsável</h5>
              <?php 
              // Garante que o ponteiro está no início para o loop de exibição
              $alunos_por_responsavel->data_seek(0);
              while($row = $alunos_por_responsavel->fetch_assoc()): 
              ?>
                  <p class="fw-bold small mb-1">
                      <?= nomeResponsavelTipo($row['tipo_responsavel']) ?>:
                      <span class="text-primary-mod fw-bolder" style="font-size: 1.2rem;"><?= $row['total'] ?></span>
                  </p>
              <?php endwhile; ?>
          </div>
      </div>
  </div>

  <div class="row g-4 mb-4">
      <div class="col-md-6">
          <div class="card p-3 shadow-sm">
              <h5 class="text-center mb-3">Gráfico Alunos por Curso</h5>
              <canvas id="graficoCurso"></canvas>
          </div>
      </div>

      <div class="col-md-6">
          <div class="card p-3 shadow-sm">
              <h5 class="text-center mb-3">Gráfico Alunos por Bairro</h5>
              <canvas id="graficoBairro"></canvas>
          </div>
      </div>
  </div>

  <div class="row g-4 mb-4">
      <div class="col-md-6">
          <div class="card p-3 shadow-sm">
              <h5 class="text-center mb-3">Alunos Mais Velhos </h5>
              <table class="table table-striped table-hover">
                  <thead><tr><th>Nome</th><th>Data</th></tr></thead>
                  <tbody>
                      <?php while($row = $mais_velhos->fetch_assoc()): ?>
                          <tr>
                              <td><?= $row['nome_completo'] ?></td>
                              <td><?= $row['data_nascimento'] ?></td>
                          </tr>
                      <?php endwhile; ?>
                  </tbody>
              </table>
          </div>
      </div>

      <div class="col-md-6">
          <div class="card p-3 shadow-sm">
              <h5 class="text-center mb-3">Alunos Mais Novos </h5>
              <table class="table table-striped table-hover">
                  <thead><tr><th>Nome</th><th>Data</th></tr></thead>
                  <tbody>
                      <?php while($row = $mais_novos->fetch_assoc()): ?>
                          <tr>
                              <td><?= $row['nome_completo'] ?></td>
                              <td><?= $row['data_nascimento'] ?></td>
                          </tr>
                      <?php endwhile; ?>
                  </tbody>
              </table>
          </div>
      </div>
  </div>

  <div class="row g-4 mb-5">
      <div class="col-md-6">
          <div class="card p-3 shadow-sm">
              <h5 class="text-center mb-3">Top CEPs </h5>
              <table class="table table-striped table-hover">
                  <thead><tr><th>CEP</th><th>Total</th></tr></thead>
                  <tbody>
                      <?php while($row = $alunos_por_cep->fetch_assoc()): ?>
                          <tr>
                              <td><?= $row['endereco_cep'] ?></td>
                              <td><?= $row['total'] ?></td>
                          </tr>
                      <?php endwhile; ?>
                  </tbody>
              </table>
          </div>
      </div>

      <div class="col-md-6">
          <div class="card p-3 shadow-sm">
              <h5 class="text-center mb-3">Responsáveis com + de 1 aluno</h5>
              <table class="table table-striped table-hover">
                  <thead><tr><th>Nome</th><th>Total</th></tr></thead>
                  <tbody>
                      <?php while($row = $responsaveis_mais->fetch_assoc()): ?>
                          <tr>
                              <td><?= $row['responsavel_nome'] ?></td>  <td><?= $row['total'] ?></td>
                          </tr>
                      <?php endwhile; ?>
                  </tbody>
              </table>
          </div>
      </div>
  </div>

</div>

<script>
// Nova paleta de cores para os gráficos: Azul Marinho, Azul Claro, Verde e Cinza
const colors = ['#1f3f66', '#3498db', '#27ae60', '#8c9ba5', '#142a42', '#7cb3e0', '#f1c40f'];

// Função para buscar dados e criar gráficos
function setupChart(elementId, type, labelsData, datasetsData, options = {}) {
    const ctx = document.getElementById(elementId).getContext('2d');
    new Chart(ctx, {
        type: type,
        data: {
            labels: labelsData,
            datasets: datasetsData
        },
        options: options
    });
}

// ----------------------------------------------------
// DADOS PHP PARA JAVASCRIPT
// ----------------------------------------------------

<?php 
// Resetar ponteiros para uso no JS

$alunos_por_curso->data_seek(0);
$labels_curso = [];
$data_curso = [];
while($row = $alunos_por_curso->fetch_assoc()){
    $labels_curso[] = nomeCurso($row['curso_escolhido']);
    $data_curso[] = $row['total'];
}

$alunos_por_bairro->data_seek(0);
$labels_bairro = [];
$data_bairro = [];
while($row = $alunos_por_bairro->fetch_assoc()){
    $labels_bairro[] = $row['endereco_bairro'];
    $data_bairro[] = $row['total'];
}
?>

const labelsCurso = <?= json_encode($labels_curso) ?>;
const dataCurso = <?= json_encode($data_curso) ?>;
const labelsBairro = <?= json_encode($labels_bairro) ?>;
const dataBairro = <?= json_encode($data_bairro) ?>;


// GRAFICO CURSO (Doughnut) - Usando a nova paleta de cores
setupChart('graficoCurso', 'doughnut', labelsCurso, [{
    data: dataCurso,
    backgroundColor: colors
}], { plugins: { legend: { position: 'bottom' } } });


// GRAFICO BAIRRO (Barra) - Usando o Azul Marinho principal
setupChart('graficoBairro', 'bar', labelsBairro, [{
    label: 'Alunos',
    data: dataBairro,
    backgroundColor: '#1f3f66' 
}], { scales: { y: { beginAtZero: true } } });

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>