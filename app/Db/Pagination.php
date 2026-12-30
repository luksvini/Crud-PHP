<?php 	

namespace App\Db;
use App\Interface\PaginationInterface;

class Pagination implements PaginationInterface{

    private $limit;

    private $results;

    private $pages;

    private $currentPage;
    
    public function __construct($results, $currentPage = 1, $limit =10){
        $this->results = $results;
        $this->limit = $limit;        
        $this->currentPage = (is_numeric($currentPage) && $currentPage > 0) ? (int) $currentPage : 1;
        $this->getPages();
    }

    private function getPages(){
            $this->pages = $this->results > 0 ? ceil($this->results/ $this->limit) : 1;

            // Verifica se a página atual não excede o número de páginas
            $this->currentPage = $this->currentPage <= $this->pages ? $this->currentPage : $this->pages;    
        }

    public function getLimit(){
        $offset = ($this->limit * ($this->currentPage - 1));
        return $offset.','.$this->limit;
    }

    public function getPagesArray(){

        if($this->pages == 1){
            return [];
        }
        $paginas = [];
        for($i = 1 ; $i <= $this->pages; $i++){
            $paginas[] = [
                'pagina' => $i,
                'atual' => $i == $this->currentPage

            ];
        }
        return $paginas;
    }
}

?>