<?php

declare(strict_types=1);

require_once 'Veiculo.php';
require_once 'Motorista.php';
require_once 'Viagem.php';

$motorista1 = new Motorista( "Polar","12345678900","111111",new DateTime("2023-05-10")
);

$motorista2 = new Motorista("Godtfredsen", "98765432100","222222",new DateTime("2028-11-20")
);

$veiculo1 = new Veiculo("FID4M43", "Civic", 50, 10
);

$veiculo2 = new Veiculo( "OWO123","Corolla", 60, 20
);

echo "<br><strong>Teste com CNH vencida</strong>";

$viagem1 = new Viagem("Rio de Janeiro",300,$veiculo1,$motorista1
);

$viagem1->iniciarviagem();

echo "<hr>";

echo "<br><strong>Viagem válida</strong>";

$viagem2 = new Viagem("São Paulo",150,$veiculo2,$motorista2
);

$veiculo2->abastecer(30);

$viagem2->iniciarviagem();

$veiculo2->viajar(150);

$viagem2->gerarRelatorio();

?>