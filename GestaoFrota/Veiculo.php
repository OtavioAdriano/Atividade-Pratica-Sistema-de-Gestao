<?php

declare(strict_types= 1);

class Veiculo{
    private string $placa;
    private string $modelo;
    private float $capacidadetanque;
    private float $combustivelatual;

    public function __construct(string $placa, string $modelo, Float $capacidadetanque, Float $combustivelatual){
        $this->placa = $placa;
        $this->modelo = $modelo;
        $this->capacidadetanque = $capacidadetanque;
        $this->combustivelatual = $combustivelatual;
    }
    public function getPlaca(): string{
        return $this->placa;
    }
    public function getmodelo(): string{
        return $this->modelo;
    }
    public function getCapacidadetanque(): Float{
        return $this->capacidadetanque;
    }
    public function getCombustivelatual(): Float{
        return $this->combustivelatual;
    }
    public function setPlaca(string $placa): void{
        
        if($this->placa == ""){
            echo"invalido";
            return;
        }$this->placa = $placa;
    }
    public function setmodelo(string $modelo): void{
        
        if($this->modelo == ""){
            echo "invalido";
            return;
    }$this->modelo = $modelo;
    }
    public function setCapacidadetanque(Float $capacidadetanque): void{
        
        if($this->capacidadetanque <= 0){
            echo "invalido";
            return;
        }$this->capacidadetanque = $capacidadetanque;
    }
    public function setCombustivelatual(Float $combustivelatual): void{
        
        if($this->combustivelatual > 0){
            echo "invalido";
            return;
        }$this->combustivelatual = $combustivelatual;    
    }
    public function abastecer(float $litros) : void{
        if ($litros <= 0){
            echo "<br>Quantidade inválida";
            return;
        }

        $novocombustivel = $this->combustivelatual + $litros;

        if( $novocombustivel >= $this->capacidadetanque){
        $this->combustivelatual = $this->capacidadetanque;    
        echo "<br>Tanque cheio";
    } else{
        $this->combustivelatual = $novocombustivel;
        echo "<br>Abastecido";
    }
    }
    public function viajar(float $distancia): void{
        $consumo = $distancia / 10;
        if($consumo > $this->combustivelatual){
            echo "Combustível insuficiente";
            return;
        }else{
            $this->combustivelatual -= $consumo;
            echo "<br>viajou";
        }
    }
}