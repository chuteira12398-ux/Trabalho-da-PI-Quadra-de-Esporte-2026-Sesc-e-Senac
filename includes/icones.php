<?php

function foto_item($arquivo, $alt) {
    $arquivo = basename((string)$arquivo);

    if (!preg_match('/^[a-z0-9_\-]+\.(jpg|jpeg|png|webp)$/i', $arquivo)) {
        return "";
    }

    return '<img class="foto-item" src="' . h($arquivo) . '" alt="' . h($alt) . '" loading="lazy">';
}

function icone_svg($nome, $tamanho = 32) {
    $tamanho = max(16, (int)$tamanho);

    $desenhos = [
        "futsal" => '<circle cx="12" cy="12" r="8.2" stroke="currentColor" stroke-width="1.7"/>
            <path d="M12 7.2 14.5 9l-.7 2.6H10.2L9.5 9 12 7.2Z" fill="currentColor"/>
            <path d="M12 3.8v3.4M14.5 9l3.5-1.2M13.8 11.6 16.6 15.2M10.2 11.6 7.4 15.2M9.5 9 6 7.8M12 20.2l-1.5-4.2M12 20.2l1.5-4.2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>',

        "volei" => '<circle cx="12" cy="12" r="8.2" stroke="currentColor" stroke-width="1.7"/>
            <path d="M4.4 9.2c3 .9 5.4.8 7.6-.2 2.2-1 4.6-1.1 7.6-.2M12 3.8c.2 2.8-.4 5.2-1.8 7.2-1.4 2-2.2 4.2-2.4 8.2M12 3.8c-.2 2.8.4 5.2 1.8 7.2 1.4 2 2.2 4.2 2.4 8.2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>',

        "basquete" => '<circle cx="12" cy="12" r="8.2" stroke="currentColor" stroke-width="1.7"/>
            <path d="M12 3.8v16.4M3.8 12h16.4M6.4 6.1c2 2 3.2 4.1 3.4 6.3.2 2.2-.8 4.4-2.8 6.4M17.6 6.1c-2 2-3.2 4.1-3.4 6.3-.2 2.2.8 4.4 2.8 6.4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>',

        "society" => '<path d="M4 18.5V7.5h16v11" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
            <path d="M4 11h16M4 14.5h16M8 7.5v11M12 7.5v11M16 7.5v11" stroke="currentColor" stroke-width="1.3"/>',

        "camisa" => '<path fill="currentColor" d="M8.2 4.2 4.2 7.2l2.2 3.4L8.2 9.4v9.8h7.6V9.4l1.8 1.2 2.2-3.4-4-3c-.7 1.5-2.1 2.3-3.8 2.3s-3.1-.8-3.8-2.3Z"/>',

        "shorts" => '<path fill="currentColor" d="M4.8 4.2h14.4v2.6l-1.1 12.2H13l-1-6.2-1 6.2H6L4.8 6.8V4.2Z"/>',

        "chuteira" => '<path fill="currentColor" d="M2.6 15c1.8-1.4 4-2.6 6.8-2.6l1.8-3.4c.4-.8 1.2-1.2 2.1-1.2h5.2c.8 0 1.5.7 1.4 1.6l-.7 3.8c-.2 1.2-1.2 2-2.4 2H6.2c-.7 0-1.3.4-1.6 1l-.7 1.4H2.6V15Z"/>
            <path fill="currentColor" d="M6.2 17.6h1.7v1.6H6.2zM10.1 17.6h1.7v1.6h-1.7zM14 17.6h1.7v1.6H14z"/>',

        "tenis" => '<path fill="currentColor" d="M2.8 16c1.4-3 4.2-4.6 7.6-4.4.7-1.8 2.2-3 4.2-3.4 1.6-.3 3.1.1 4.4 1.1l2.2 1.8v2.7c0 1-.8 1.8-1.8 1.8H4c-.9 0-1.5-.7-1.2-1.6Z"/>
            <path d="M8 14.8h9" stroke="#eef1fb" stroke-width="1.3" stroke-linecap="round"/>',

        "halter" => '<path stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M7 8.5v7M17 8.5v7M9.2 7.2v9.6M14.8 7.2v9.6M4.6 10v4M19.4 10v4M9.2 12h5.6"/>',

        "bike" => '<circle cx="6.6" cy="16.2" r="3" stroke="currentColor" stroke-width="1.7"/>
            <circle cx="17.4" cy="16.2" r="3" stroke="currentColor" stroke-width="1.7"/>
            <path d="M6.6 16.2 10.8 8.2h3.2L17.4 16.2M10.8 8.2l2.2 4.4h3.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>',

        "alongamento" => '<circle cx="15.2" cy="5.2" r="1.6" fill="currentColor"/>
            <path d="M7.5 19.2c1.8-2.6 3-4.6 3.8-6.4L14 8.6l2.6 2.2 3-1.2M11.3 12.8 8.2 14.4 5.8 18.4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>',

        "funcional" => '<circle cx="12" cy="5" r="1.7" fill="currentColor"/>
            <path d="M12 7.2v5M12 12.2 8.6 14.6M12 12.2l3.4 2.4M12 12.2 8.8 18.4M12 12.2l3.2 6.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>',

        "calendario" => '<rect x="4" y="5.2" width="16" height="14.5" rx="2" stroke="currentColor" stroke-width="1.7"/>
            <path d="M8 3.6v3.2M16 3.6v3.2M4 9.4h16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>',

        "usuarios" => '<circle cx="9" cy="9" r="2.4" stroke="currentColor" stroke-width="1.7"/>
            <circle cx="16" cy="10" r="1.8" stroke="currentColor" stroke-width="1.6"/>
            <path d="M4.8 18.2c.6-2.4 2.2-3.6 4.2-3.6s3.6 1.2 4.2 3.6M13.2 14.8c1.2-.4 2.3-.2 3.2.4 1 .7 1.6 1.8 1.8 3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>'
    ];

    $desenho = $desenhos[$nome] ?? $desenhos["halter"];

    return '<svg width="' . $tamanho . '" height="' . $tamanho . '" viewBox="0 0 24 24" fill="none" aria-hidden="true">'
        . $desenho
        . '</svg>';
}
