<?php
declare(strict_types=1);

/** Membersihkan HTML dari CMS: hanya tag dasar yang diizinkan. */
function bersihkan_html(string $html): string
{
    $html = trim($html);
    if ($html === '') {
        return '';
    }
    $izin = '<p><br><strong><em><b><i><u><ul><ol><li><h2><h3><h4><blockquote><a><figure><figcaption><table><thead><tbody><tr><th><td>';
    $html = strip_tags($html, $izin);
    // Hapus atribut kecuali href pada tautan.
    $html = preg_replace_callback('#<([a-z0-9]+)([^>]*)>#i', static function (array $m): string {
        $tag = strtolower($m[1]);
        if ($tag === 'a') {
            if (preg_match('#href\s*=\s*"([^"]*)"#i', $m[2], $h)) {
                $href = $h[1];
                if (preg_match('#^(https?://|/|mailto:|tel:|#)#i', $href)) {
                    return '<a href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '" rel="noopener">';
                }
            }
            return '<a>';
        }
        return '<' . $tag . '>';
    }, $html) ?? '';
    // Rapikan paragraf kosong.
    return preg_replace('#<p>\s*</p>#', '', $html) ?? '';
}
