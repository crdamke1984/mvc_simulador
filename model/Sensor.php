<?php 

class Sensor { // Define a classe 'Sensor
    private $xmlFile; // Declara a propriedade privada '$xmlFile' que vai armazenar o caminho para o XML
    private $xml; // Faz o mesmo, mas para armazenar um objeto SimpleXMLElement que representa o conteúdo do XML

    public function __construct() { // Método construtor da classe, que é executado automaticamente quando um novo objeto da classe é criado
        $this->xmlFile = __DIR__ . '/../dados/sensores.xml'; // Define o caminho para o arquivo XML

        // Estrutura para verificar se o XML existe 
        if (file_exists($this->xmlFile)) { 
            $this->xml = simplexml_load_file($this->xmlFile); // Se ele existir, então vai carregar o seu conteúdo
        } else {
            $this->criarEstruturaXML(); // Caso contrário, chama a função responsável por criar essa estrutura
        }
    }

    private function criarEstruturaXML() { // Função para criar a estrutura XML. É um método privado, que só pode ser chamado dentro da classe
        $this->xml = new SimpleXMLElement('<sensores></sensores>'); // Cria um novo objeto SimpleXMLElement com um elemento raiz chamado <sensores>
        $this->salvarXML(); // Chama a função 'salvarXML()', para salvar o objeto XML criado
    }

    private function salvarXML() { // Função para salvar o XML 
        $this->xml->asXML($this->xmlFile); // Chama o método 'asXML()' do objeto do objeto SimpleXMLElement para salvar o XML no arquivo especificado por '$this->xmlFile'
    }

    public function addSensor($sensor_id, $tipo, $valor, $data_hora) { // Função para adicionar um sensor e recebe os parâmetros de ID, tipo, valor e data/hora
        if (!$this->xml) { // Se o XML não está definido, então 
            $this->xml = simplexml_load_file($this->xmlFile); // tenta carregar do arquivo
        }

        $sensor = $this->xml->addChild('sensor'); // Adiciona um elemento filho denominado 'sensor' na raiz 'sensores'
        $sensor->addChild('id', $sensor_id); // Adiciona um elemento filho chamado 'id' ao elemento 'sensor' com o valor especificado em '$sensor_id'
        $sensor->addChild('tipo', $tipo); // Adiciona um elemento filho chamado 'tipo' ao elemento 'sensor' com o valor especificado em '$tipo'
        $sensor->addChild('valor', $valor); // Adiciona um elemento filho chamado 'valor' ao elemento 'sensor' com o valor especificado em '$valor'
        $sensor->addChild('data_hora', $data_hora); // Adiciona um elemento filho chamado 'data_hora' ao elemento 'sensor' com o valor especificado em '$data_hora'
        $this->salvarXML(); // Chama o método 'salvarXML()' para salvar as alterações
    }
}

?> 