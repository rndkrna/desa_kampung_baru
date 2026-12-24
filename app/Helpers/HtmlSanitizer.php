<?php

namespace App\Helpers;

use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\Str;

class HtmlSanitizer
{
    /**
     * Tag HTML yang diizinkan untuk konten editorial (berita, profil, sambutan).
     */
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'code',
        'ul', 'ol', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'blockquote', 'a', 'table', 'thead', 'tbody', 'tr', 'th', 'td',
        'hr', 'span', 'div',
    ];

    /**
     * Atribut yang diizinkan per tag.
     */
    private const ALLOWED_ATTRIBUTES = [
        'a'  => ['href', 'title', 'target', 'rel'],
        'td' => ['colspan', 'rowspan'],
        'th' => ['colspan', 'rowspan'],
    ];

    /**
     * Ubah HTML menjadi teks polos yang rapi untuk form edit admin (tanpa tag <p>, <ul>, <li>, <strong>).
     */
    public static function toPlainText(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        if (strip_tags($html) === $html) {
            return trim(str_replace(["\r\n", "\r"], "\n", $html));
        }

        $text = str_replace(["\r\n", "\r"], "\n", $html);

        // Konversi daftar <ol> menjadi baris bernomor (1. ...) dan <ul> menjadi baris poin (- ...)
        $text = preg_replace_callback('/<ol\b[^>]*>(.*?)<\/ol>/is', function ($matches) {
            $index = 1;
            $items = preg_replace_callback('/<li\b[^>]*>(.*?)<\/li>/is', function ($li) use (&$index) {
                $content = trim(preg_replace('/\s+/u', ' ', strip_tags($li[1])));
                return ($index++) . '. ' . $content . "\n";
            }, $matches[1]);
            return "\n" . $items . "\n";
        }, $text);

        $text = preg_replace_callback('/<ul\b[^>]*>(.*?)<\/ul>/is', function ($matches) {
            $items = preg_replace_callback('/<li\b[^>]*>(.*?)<\/li>/is', function ($li) {
                $content = trim(preg_replace('/\s+/u', ' ', strip_tags($li[1])));
                return '- ' . $content . "\n";
            }, $matches[1]);
            return "\n" . $items . "\n";
        }, $text);

        // Tangani <li> yang mungkin berdiri sendiri di luar <ul>/<ol>
        $text = preg_replace('/<li\b[^>]*>/i', '- ', $text);
        $text = preg_replace('/<\/li>/i', "\n", $text);

        // Konversi <br> dan penutup blok menjadi baris baru
        $text = preg_replace('/<br\s*\/?>/i', "\n", $text);
        $text = preg_replace('/<\/(p|div|h[1-6]|blockquote|tr)>/i', "\n\n", $text);

        // Hapus sisa tag HTML dan decode entitas
        $text = strip_tags($text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Rapikan spasi tiap baris dan batasi baris kosong berlebih
        $lines = array_map(fn ($line) => trim($line), explode("\n", $text));
        $text = implode("\n", $lines);
        $text = preg_replace("/\n{3,}/", "\n\n", $text);

        return trim($text ?? '');
    }

    /**
     * Bersihkan HTML dari tag/atribut berbahaya, atau format teks polos menjadi paragraf & daftar HTML yang rapi.
     */
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        // Jika input tidak mengandung tag HTML, format paragraf & daftar poin secara aman
        if (strip_tags($html) === $html) {
            return self::formatPlainTextToHtml($html);
        }

        $previousState = libxml_use_internal_errors(true);

        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="__sanitize_root">' . $html . '</div></body></html>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        libxml_clear_errors();
        libxml_use_internal_errors($previousState);

        $root = $dom->getElementById('__sanitize_root');
        if (!$root) {
            return self::formatPlainTextToHtml(strip_tags($html));
        }

        self::sanitizeNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return self::applyInlineMarkdownToHtml($output);
    }

    /**
     * Ambil ringkasan teks polos yang aman (tidak memotong tag HTML di tengah jalan).
     */
    public static function excerpt(?string $html, int $limit = 200): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $plain = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = preg_replace('/\s+/u', ' ', trim($plain));

        return Str::limit($plain ?? '', $limit);
    }

    private static function formatPlainTextToHtml(string $text): string
    {
        $normalized = str_replace(["\r\n", "\r"], "\n", trim($text));
        $lines = explode("\n", $normalized);
        $html = '';
        $listType = null;
        $paragraphLines = [];

        $flushParagraph = function () use (&$html, &$paragraphLines): void {
            if (!empty($paragraphLines)) {
                $escaped = array_map(fn ($l) => e($l), $paragraphLines);
                $content = self::formatInlineMarkdown(implode('<br>', $escaped));
                $html .= '<p>' . $content . '</p>';
                $paragraphLines = [];
            }
        };

        $closeList = function () use (&$html, &$listType): void {
            if ($listType !== null) {
                $html .= "</{$listType}>";
                $listType = null;
            }
        };

        $blockquoteLines = [];
        $flushBlockquote = function () use (&$html, &$blockquoteLines): void {
            if (!empty($blockquoteLines)) {
                $escaped = array_map(fn ($l) => e($l), $blockquoteLines);
                $html .= '<blockquote><p>' . self::formatInlineMarkdown(implode('<br>', $escaped)) . '</p></blockquote>';
                $blockquoteLines = [];
            }
        };

        foreach ($lines as $rawLine) {
            $line = trim($rawLine);

            if ($line === '') {
                $flushParagraph();
                $flushBlockquote();
                $closeList();
                continue;
            }

            // Garis pemisah horizontal: ---, ***, ___
            if (preg_match('/^(?:-{3,}|\*{3,}|_{3,})$/', $line)) {
                $flushParagraph();
                $flushBlockquote();
                $closeList();
                $html .= '<hr>';
                continue;
            }

            // Heading: # s/d ######
            if (preg_match('/^(#{1,6})\s+(.+)$/u', $line, $m)) {
                $flushParagraph();
                $flushBlockquote();
                $closeList();
                $level = strlen($m[1]);
                $html .= "<h{$level}>" . self::formatInlineMarkdown(e($m[2])) . "</h{$level}>";
                continue;
            }

            // Kutipan / Blockquote: > teks
            if (preg_match('/^>\s?(.*)$/u', $line, $m)) {
                $flushParagraph();
                $closeList();
                $blockquoteLines[] = $m[1];
                continue;
            }

            if (preg_match('/^(?:[-•*])\s+(.+)$/u', $line, $m)) {
                $flushParagraph();
                $flushBlockquote();
                if ($listType !== 'ul') {
                    $closeList();
                    $html .= '<ul>';
                    $listType = 'ul';
                }
                $html .= '<li>' . self::formatInlineMarkdown(e($m[1])) . '</li>';
                continue;
            }

            if (preg_match('/^\d+[.)]\s+(.+)$/u', $line, $m)) {
                $flushParagraph();
                $flushBlockquote();
                if ($listType !== 'ol') {
                    $closeList();
                    $html .= '<ol>';
                    $listType = 'ol';
                }
                $html .= '<li>' . self::formatInlineMarkdown(e($m[1])) . '</li>';
                continue;
            }

            $flushBlockquote();
            $closeList();
            $paragraphLines[] = $line;
        }

        $flushParagraph();
        $flushBlockquote();
        $closeList();

        return $html;
    }

    /**
     * Ubah penanda format markdown sederhana menjadi tag HTML aman
     * pada teks yang sudah di-escape.
     */
    private static function formatInlineMarkdown(string $text): string
    {
        // Tautan: [teks](https://...) — hanya izinkan skema aman
        $text = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/u', function ($m) {
            $label = $m[1];
            $rawUrl = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $scheme = strtolower((string) parse_url($rawUrl, PHP_URL_SCHEME));
            if (in_array($scheme, ['http', 'https', 'mailto', 'tel'], true)) {
                $safeUrl = e($rawUrl);
                return '<a href="' . $safeUrl . '" target="_blank" rel="noopener noreferrer">' . $label . '</a>';
            }
            return $m[0];
        }, $text) ?? $text;

        // Kode inline: `kode`
        $text = preg_replace('/`([^`]+)`/u', '<code>$1</code>', $text) ?? $text;

        // Coret: ~~teks~~
        $text = preg_replace('/~~(.+?)~~/su', '<s>$1</s>', $text) ?? $text;

        // Tebal & miring: ***teks*** atau ___teks___
        $text = preg_replace('/\*\*\*(.+?)\*\*\*/su', '<strong><em>$1</em></strong>', $text) ?? $text;
        $text = preg_replace('/(?<!\w)___(.+?)___(?!\w)/su', '<strong><em>$1</em></strong>', $text) ?? $text;

        // Tebal: **teks** atau __teks__
        $text = preg_replace('/\*\*(.+?)\*\*/su', '<strong>$1</strong>', $text) ?? $text;
        $text = preg_replace('/(?<!\w)__(.+?)__(?!\w)/su', '<strong>$1</strong>', $text) ?? $text;

        // Miring: *teks* atau _teks_ (hindari merusak nama_variabel_snake_case)
        $text = preg_replace('/(?<!\*)\*(?!\s)(.+?)(?<!\s)\*(?!\*)/su', '<em>$1</em>', $text) ?? $text;
        $text = preg_replace('/(?<![\w_])_(?!\s)(.+?)(?<!\s)_(?![\w_])/su', '<em>$1</em>', $text) ?? $text;

        return $text;
    }

    /**
     * Terapkan format inline markdown hanya pada bagian teks di luar tag HTML.
     */
    private static function applyInlineMarkdownToHtml(string $html): string
    {
        if (!str_contains($html, '*') && !str_contains($html, '_') && !str_contains($html, '~') && !str_contains($html, '`') && !str_contains($html, '](')) {
            return $html;
        }

        $parts = preg_split('/(<[^>]+>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        if ($parts === false) {
            return $html;
        }

        foreach ($parts as $i => $part) {
            if ($i % 2 === 0 && $part !== '') {
                $parts[$i] = self::formatInlineMarkdown($part);
            }
        }

        return implode('', $parts);
    }

    private static function sanitizeNode(DOMNode $node): void
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if (!$child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            // Hapus elemen berbahaya beserta seluruh isinya
            if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'form', 'input', 'button', 'textarea', 'select'], true)) {
                $node->removeChild($child);
                continue;
            }

            self::sanitizeNode($child);

            if (!in_array($tag, self::ALLOWED_TAGS, true)) {
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            $allowedAttrs = self::ALLOWED_ATTRIBUTES[$tag] ?? [];
            $attrNames = [];
            foreach ($child->attributes as $attr) {
                $attrNames[] = $attr->nodeName;
            }

            foreach ($attrNames as $attrName) {
                $lowerAttr = strtolower($attrName);
                if (!in_array($lowerAttr, $allowedAttrs, true)) {
                    $child->removeAttribute($attrName);
                    continue;
                }

                if ($lowerAttr === 'href') {
                    $href = trim($child->getAttribute($attrName));
                    $scheme = parse_url($href, PHP_URL_SCHEME);
                    if ($scheme !== null && !in_array(strtolower($scheme), ['http', 'https', 'mailto', 'tel'], true)) {
                        $child->removeAttribute($attrName);
                    }
                }

                if ($lowerAttr === 'target' && $child->getAttribute($attrName) === '_blank') {
                    $child->setAttribute('rel', 'noopener noreferrer');
                }
            }
        }
    }
}
