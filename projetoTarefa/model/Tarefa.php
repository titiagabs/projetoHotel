<?php

namespace Projeto\model;

class Tarefa{

    private $titulo;
    private $prioridade;
    private $prazo;
    private $status;

    public function __construct($titulo, $prioridade, $prazo){

        $this->titulo = $titulo;
        $this->prioridade = $prioridade;
        $this->prazo = $prazo;
        $this->status = "Pendente";

    }

    public function concluir(){
        $this->status = "Concluída";
    }

    public function remover(){
        $this->status = "Removida";
    }

    public function getStatus(){
        return $this->status;
    }

    public function getTarefa(){

        return "Título: ".$this->titulo.
               " | Prioridade: ".$this->prioridade.
               " | Prazo: ".$this->prazo.
               " | Status: ".$this->status;

    }

}
?>