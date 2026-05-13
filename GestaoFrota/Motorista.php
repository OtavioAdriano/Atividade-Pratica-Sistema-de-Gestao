<?php

declare(strict_types= 1);

 class Motorista{
    private String $nome;
    private String $cpf;
    private string $cnh;
    private DateTime $validadecnh;
    public function __construct(String $nome, String $cpf, string $cnh, datetime $validadecnh){
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->cnh = $cnh;
        $this->validadecnh = $validadecnh;
    }
    public function getNome(): String{
        return $this->nome;
    }
    public function getCpf(): String{
        return $this->cpf;
    }
    public function getCnh(): String{
        return $this->cnh;
    }
    public function getValidadecnh(): DateTime{
        return $this->validadecnh;
    }
    public function setValidadecnh(DateTime $validadecnh): void{
        $this->validadecnh = $validadecnh;
    }
    public function setNome(String $nome): void{
        if($this->nome == ""){
            echo"invalido";
            return;
        }$this->nome = $nome;
    }
    public function setCpf(String $cpf): void{
        if($this->cpf == ""){
            echo"invalido";
            return;
        }$this->cpf = $cpf;
    }
    public function setCnh(String $cnh): void{
        if($this->cnh == ""){
            echo "invalido";
            return;
        }   $this->cnh = $cnh;
    }
    }