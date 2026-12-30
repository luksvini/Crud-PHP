<?php 

include __DIR__.'/vendor/autoload.php';

// Usando a classe Vaga
use App\Entity\Vaga;

use App\Db\Pagination;

// Busca (texto digitado pelo usuário; os valores vão para o banco por parâmetros, nunca concatenados)
$busca = trim((string) filter_input(INPUT_GET, 'busca', FILTER_UNSAFE_RAW));

// Filtro de Status (aceita somente 's' ou 'n')
$filtroStatus = filter_input(INPUT_GET, 'filtroStatus', FILTER_UNSAFE_RAW);
$filtroStatus = in_array($filtroStatus, ['s','n'], true) ? $filtroStatus : null;

// Condições SQL com parâmetros (?)
$condicoes = [];
$params = [];

if(strlen($busca)){
    $condicoes[] = 'titulo LIKE ?';
    $params[] = '%' . str_replace(' ', '%', $busca) . '%';
}

if($filtroStatus !== null){
    $condicoes[] = 'ativo = ?';
    $params[] = $filtroStatus;
}

// Clausula WHERE
$where = implode(' AND ', $condicoes);

$qtdVagas = Vaga::getQtdVagas($where, $params);

$obPagination = new Pagination($qtdVagas, $_GET['pagina'] ?? 1, 5);

// Instancia da classe Vaga e utliza o método getVagas e obtem as vagas
$vagas = Vaga::getVagas($where, null, $obPagination->getLimit(), $params);

// /* Debug
// */
// echo "<pre>";
// print_r($obPagination->getLimit());
// echo "</pre>";
// die();

// Incluindo as paginas necessárias
include __DIR__.'/includes/header.php';
include __DIR__.'/includes/listagem.php';
include __DIR__.'/includes/footer.php';


?>