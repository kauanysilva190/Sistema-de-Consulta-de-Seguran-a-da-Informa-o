<?php

echo " ---- MENU ----\n";
echo "1 - Objetivos\n";
echo "2 - Escopo\n";
echo "3 - Responsabilidades\n";
echo "4 - Boas Práticas\n";
echo "5- Consequências\n";
 
$opcao = readline(" Digite um numero de 1 a 5");
 
if ($opcao >= 1 && $opcao <= 5) {
     
  switch ($opcao) {

  case 1:
    echo "Objetivos: Proteger as informaçO~es.";
    break;

 case 2:
     echo "Escopo: onde a pólitica se aplica.";
        break;

case 3:
     echo "Responsabilidades: todos devem cuidar dos dados .";
     break;

 case 4:
    echo "Boas práticas: senhas fortes e cuidado com dados.";
    break;

case 5:
    echo "Consequências: pode gerar punições.";
    break;

  }
} else {
      echo "Número inválido!";
}

?>



