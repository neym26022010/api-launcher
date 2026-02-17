<?php
/*
================================================================================
  PLAYERS.PHP - API PARA APK SAMP MOBILE (SEU SERVIDOR)
================================================================================
  
  Este arquivo retorna dados no formato compatível com seu APK.
  
  MODO DEMO: Retorna dados fixos para testes
  MODO REAL: Lê dados do servidor (quando implementar sistema completo)
  
================================================================================
*/

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Cache-Control: no-cache, must-revalidate');

// ============================================================================
// CONFIGURAÇÃO - ESCOLHA O MODO
// ============================================================================

define('MODE', 'DEMO'); // 'DEMO' ou 'REAL'
define('DATA_FILE', __DIR__ . '/server_data.json'); // Para modo REAL

// ============================================================================
// DADOS DO SERVIDOR
// ============================================================================

$SERVER_INFO = [
    'ip' => '135.148.164.122',
    'port' => 16579,
    'hostname' => 'Meu Servidor RP [BETA]',
    'maxplayers' => 300 // Seu APK mostra /300
];

// ============================================================================
// FUNÇÃO PRINCIPAL
// ============================================================================

if (MODE === 'DEMO') {
    // MODO DEMO - Dados simulados
    $response = getDemoData();
} else {
    // MODO REAL - Lê dados do servidor
    $response = getRealData();
}

// ============================================================================
// RESPOSTA NO FORMATO DO APK
// ============================================================================

// O APK espera este formato EXATO:
$apkResponse = [
    'success' => $response['success'],
    'timestamp' => date('Y-m-d H:i:s'),
    
    // Dados do servidor
    'server' => [
        'ip' => $SERVER_INFO['ip'],
        'port' => $SERVER_INFO['port'],
        'online' => $response['server']['online'],
        'hostname' => $response['server']['hostname'],
        'players' => $response['server']['players'],
        'maxplayers' => $SERVER_INFO['maxplayers'],
        'ping' => $response['server']['ping']
    ],
    
    // Lista de jogadores (opcional, mas útil)
    'players' => $response['players']
];

echo json_encode($apkResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

// ============================================================================
// FUNÇÕES
// ============================================================================

/**
 * Retorna dados simulados (MODO DEMO)
 */
function getDemoData() {
    // Número aleatório de jogadores (entre 8 e 25)
    $playersOnline = rand(8, 25);
    
    // Ping aleatório
    $ping = rand(50, 120);
    
    // Lista de jogadores simulados
    $playersList = [
        ['id' => 0, 'name' => 'Admin_Fundador', 'score' => 9999, 'ping' => 25],
        ['id' => 1, 'name' => 'Moderador_Staff', 'score' => 5500, 'ping' => 30],
        ['id' => 2, 'name' => 'VIP_Platinum', 'score' => 4200, 'ping' => 35],
        ['id' => 3, 'name' => 'Player_Veterano', 'score' => 3800, 'ping' => 40],
        ['id' => 4, 'name' => 'Jogador_Pro', 'score' => 2900, 'ping' => 45],
        ['id' => 5, 'name' => 'Delegado_PM', 'score' => 2500, 'ping' => 50],
        ['id' => 6, 'name' => 'Medico_SAMU', 'score' => 2100, 'ping' => 55],
        ['id' => 7, 'name' => 'Mecanico_LS', 'score' => 1800, 'ping' => 60],
        ['id' => 8, 'name' => 'Taxista_Amarelo', 'score' => 1500, 'ping' => 65],
        ['id' => 9, 'name' => 'Player_Medio', 'score' => 1200, 'ping' => 70],
        ['id' => 10, 'name' => 'Novato_Legal', 'score' => 800, 'ping' => 80],
        ['id' => 11, 'name' => 'Newbie_123', 'score' => 450, 'ping' => 90],
        ['id' => 12, 'name' => 'Iniciante_New', 'score' => 200, 'ping' => 100]
    ];
    
    // Pega apenas os primeiros N jogadores
    $currentPlayers = array_slice($playersList, 0, $playersOnline);
    
    return [
        'success' => true,
        'server' => [
            'online' => true,
            'hostname' => 'Meu Servidor RP [DEMO - EM DESENVOLVIMENTO]',
            'players' => $playersOnline,
            'ping' => $ping
        ],
        'players' => $currentPlayers
    ];
}

/**
 * Retorna dados reais do servidor (MODO REAL)
 */
function getRealData() {
    // Verifica se existe arquivo de dados
    if (!file_exists(DATA_FILE)) {
        return getOfflineData();
    }
    
    // Lê arquivo
    $rawData = @file_get_contents(DATA_FILE);
    if ($rawData === false) {
        return getOfflineData();
    }
    
    // Decodifica JSON
    $data = json_decode($rawData, true);
    if ($data === null) {
        return getOfflineData();
    }
    
    // Verifica idade dos dados (considera offline se > 2 minutos)
    $dataAge = time() - $data['timestamp'];
    if ($dataAge > 120) {
        return getOfflineData();
    }
    
    // Retorna dados reais
    return [
        'success' => true,
        'server' => [
            'online' => true,
            'hostname' => $data['server']['hostname'] ?? 'Servidor SA-MP',
            'players' => $data['server']['players'] ?? 0,
            'ping' => round($dataAge * 10) // Ping aproximado
        ],
        'players' => $data['players'] ?? []
    ];
}

/**
 * Retorna dados de servidor offline
 */
function getOfflineData() {
    global $SERVER_INFO;
    
    return [
        'success' => false,
        'server' => [
            'online' => false,
            'hostname' => $SERVER_INFO['hostname'],
            'players' => 0,
            'ping' => 999
        ],
        'players' => []
    ];
}

?>
