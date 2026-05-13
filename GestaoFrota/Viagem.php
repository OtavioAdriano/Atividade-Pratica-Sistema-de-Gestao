<?php
declare(strict_types= 1);

require_once 'Veiculo.php';
require_once 'Motorista.php';

class Viagem{
    private string $destino;
    private float $distanciatotal;
    private Veiculo $veiculo;
    private Motorista $motorista;

    public function __construct(string $destino, float $distanciatotal, Veiculo $veiculo, Motorista $motorista) {
        $this->destino = $destino;
        $this->distanciatotal = $distanciatotal;
        $this->veiculo = $veiculo;
        $this->motorista = $motorista;
    }
    public function getDestino(): string{
        return $this->destino;
    }
    public function getDistanciatotal(): float{
        return $this->distanciatotal;
    }
    public function setDestino(string $destino): void{
        $this->destino = $destino;
    }
    public function setDistanciatotal(float $distanciatotal): void {
        $this->distanciatotal = $distanciatotal;
    }
    public function iniciarviagem(){
        $ano = $this->motorista->getValidadecnh()->format('Y');
        if( $ano < 2024){
            echo "<br>Não pode iniciar por causa da cnh";
            return;
        }
        echo "<br>viajado";
    }
    public function gerarRelatorio(): void{
        echo"<br>Destino: " . $this->destino;
        echo"<br>Motorista: " . $this->motorista->getNome();
        echo"<br>Veiculo: " . $this->veiculo->getPlaca(); 
    }
}