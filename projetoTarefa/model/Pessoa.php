<?php

namespace Projeto\model;

class Pessoa{

    private $email;
    private $senha;

    public function __construct($email, $senha){
        $this->email = $email;
        $this->senha = $senha;
    }

    public function validarSenha(){

        $senhaBD = 2003;

        if($this->senha == $senhaBD){
            return true;
        }else{
            return false;
        }

    }

}
?>