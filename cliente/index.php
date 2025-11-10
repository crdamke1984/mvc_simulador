<?php

// Configuração dos erros no PHP
ini_set('display_errors', 1); // Erros são exibidos diretamente na página
ini_set('display_startup_errors', 1); // Erros durante a inicialização do PHP são exibidos 
error_reporting(E_ALL); // Todos erros devem ser reportados

function enviarLeitura($id, $tipo, $valor) { // Função responsável por pegar os dados de um sensor e enviar para 'SensorCOntroller.php'
    $data_hora = urlencode(date('Y-m-d H:i:s')); // Captura data e horas atuais com 'date()', codifica essa string para ser segura em uma URL e armazena na variável '$data_hora'
    $id = urlencode($id); // Codifica a string '$id' para ser segura em uma URL e armazena na variável '$id'
    $tipo = urlencode($tipo); // Codifica a string '$tipo' para ser segura em uma URL e armazena na variável '$tipo'
    $valor = urlencode($valor); // Codifica a string '$valor' para ser segura em uma URL e armazena na variável '$valor'

    $url = "http://localhost/mvc_simulador/controller/SensorController.php?action=adicionar&id=$id&tipo=$tipo&valor=$valor&data_hora=$data_hora"; // Armazena na variável '$url' a URL completa que será usada para enviar os dados para o controlador

    // Envia requisição GET
    $resposta = file_get_contents($url); // a função 'file_get_contents($url)' faz uma requisição HTTP GET para a '$url', ou seja, envia os dados do sensor para o 'SensorController.php' e armazena a resposta em uma variável '$resposta'
    echo "[$data_hora] Enviado: Sensor $id | $tipo = $valor => Resposta: $resposta <BR>"; // Mostra no navegador o que foi enviado e a resposta recebida
    flush(); // Limpa buffers de saída do servidor web
    ob_flush(); // Limpa buffers de saída do PHP
}

// Simula leituras contínuas
while (true) { // Inicia a estrutura de repetição infinita, parâmetro 'true'
    enviarLeitura(1, "temperatura", rand(200, 350) / 10); // Aciona a função 'enviarLeitura()', sendo o 'id=1', 'tipo=temperatura' e valores sendo aleatórios entre 20 e 35
    sleep(1); // Pausa a execução por 1 segundo
}
