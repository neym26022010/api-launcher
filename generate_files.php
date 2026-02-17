<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// ============================================================================
// CONFIGURAÇÃO
// ============================================================================

$base_dir = __DIR__;
$base_url = "http://meu-apkn1.infinityfreeapp.com";

// ============================================================================
// FUNÇÃO QUE LISTA ARQUIVOS
// ============================================================================

function listarArquivos($dir, $base_dir, $base_url) {
    $arquivos = [];
    
    if (!is_dir($dir)) return $arquivos;
    
    $itens = scandir($dir);

    foreach ($itens as $item) {
        if ($item === '.' || $item === '..') continue;
        if ($item === 'generate_files.php') continue;
        if ($item === 'players.php') continue;
        if ($item === 'client_config.json') continue;
        if ($item === 'cache_server.json') continue;
        if ($item === 'news.json') continue;

        $caminho_completo = $dir . '/' . $item;
        $caminho_relativo = str_replace($base_dir . '/', '', $caminho_completo);

        if (is_dir($caminho_completo)) {
            $arquivos = array_merge(
                $arquivos,
                listarArquivos($caminho_completo, $base_dir, $base_url)
            );
        } else {
            $arquivos[] = [
                "name" => $item,
                "size" => filesize($caminho_completo),
                "path" => str_replace('\\', '/', $caminho_relativo),
                "url"  => $base_url . '/' . str_replace('\\', '/', $caminho_relativo)
            ];
        }
    }
    
    return $arquivos;
}

// ============================================================================
// GERAR LISTA DE ARQUIVOS
// ============================================================================

$arquivos = listarArquivos($base_dir, $base_dir, $base_url);

$response = [
    "success" => true,
    "total"   => count($arquivos),
    "files"   => $arquivos
];

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>
