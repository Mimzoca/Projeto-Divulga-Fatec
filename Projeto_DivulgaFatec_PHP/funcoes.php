<?php
declare(strict_types=1);

// Converte a data do banco para o formato brasileiro.
function formatarData(string $data, bool $comHora = false): string {
    $timestamp = strtotime($data);
    if ($timestamp === false) {
        return $data;
    }
    $formato = $comHora ? 'd/m/Y H:i' : 'd/m/Y';
    return date($formato, $timestamp);
}

// Soma 1 na variável recebida por referência.
function adicionarContador(int &$contador): void {
    $contador++;
}

// Remove espaços repetidos do texto digitado.
function limparEspacos(string $texto): string {
    $texto = trim($texto);
    if ($texto === '') {
        return $texto;
    }
    do {
        $anterior = $texto;
        $texto = str_replace('  ', ' ', $texto);
    } while ($texto !== $anterior);
    return $texto;
}

// Escapa texto antes de mostrar no HTML.
function escapar(?string $valor): string {
    return htmlspecialchars($valor ?? '', ENT_QUOTES, 'UTF-8');
}
