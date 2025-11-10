<?php
// Importa o arquivo 'Sensor.php' que está na pasta 'model', garantido que essa importasse seja realizada apenas uma vez
require_once __DIR__ . '/../model/Sensor.php'; 


header("Access-Control-Allow-Origin: *"); // Cabeçalho HTTP que permite que qualquer domínio acesse esse recurso
header("Access-Control-Allow-Methods: POST, GET, PUT, DELETE, OPTIONS"); // Os métodos HTTP permitidos para este recurso
header("Access-Control-Allow-Headers: Content-Type"); // Define quais cabeçalhos HTTp podem ser usados nas requisições para este recurso

$sensor = new Sensor(); // Cria uma nova instância da classe Sensor
$method = $_SERVER['REQUEST_METHOD']; // Armazena na variável '$method' o método HTTP usado na requisição atual 

// Se o navegador precisa fazer uma requisição do tipo PUT, DELETE ou POST com JSON para um domínio diferente, 
// ele primeiro envia um 'preflight' usando o método OPTIONS
if ($method === 'OPTIONS') { // Se o método da requisição HTTP for 'OPTIONS', então 
    http_response_code(200); // Define como 200 o código de status da resposta 
    exit; // Encerra a execução, impossibilitando que 'OPTIONS' seja executado para o código que se segue
}

// Modificação para aceitar parâmetros GET para adicionar sensores
if ($method === 'GET' && isset($_GET['action']) && $_GET['action'] === 'adicionar') { // Verifica se o método de requisição HTTP é GET e se existe um parâmetro 'action' na URL e se o valor desse parâmetro é adicionar
    if (isset($_GET['id'], $_GET['tipo'], $_GET['valor'], $_GET['data_hora'])) { // Verifica se todos os parâmetros necessários para adicionar o sensor estão presentes
        $id = $_GET['id']; // $id recebe o valor do parâmetro 'id'
        $tipo = $_GET['tipo']; // $tipo recebe o valor do parâmetro 'tipo'
        $valor = $_GET['valor']; // $valor recebe o valor do parâmetro 'valor'
        $data_hora = urldecode($_GET['data_hora']); // $data_hora recebe o valor do parâmetro 'data_hora', mas com urldecode() aplicado para converter caracteres codificados para URL (como '+' para espaço) de volta ao formato original
        
        $sensor->addSensor($id, $tipo, $valor, $data_hora); // Chama o método 'addSensor()' da classe Sensor
        
        header("Content-Type: text/plain"); //Define o tipo de conteúdo da resposta HTTP como texto simples
        echo "$id $tipo $valor $data_hora"; // Exibe os dados do sensor adicionado
        http_response_code(200); // Define o código de status HTTP da resposta como 200 (OK), indicando que a requisição foi bem-sucedida.
    } else { // Caso contrário
        http_response_code(400); // Define o código de status HTTP como 400 (Bad Request)
        echo "Dados incompletos ou inválidos."; // Envia uma mensagem de erro como resposta
    }
    exit; // Encerra a execução do script PHP após processar a requisição GET para adicionar um sensor.
}
?>
