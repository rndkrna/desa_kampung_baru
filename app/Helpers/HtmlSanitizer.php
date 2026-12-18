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
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's',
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

        return $output;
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
                $html .= '<p>' . implode('<br>', $escaped) . '</p>';
                $paragraphLines = [];
            }
        };

        $closeList = function () use (&$html, &$listType): void {
            if ($listType !== null) {
                $html .= "</{$listType}>";
                $listType = null;
            }
        };

        foreach ($lines as $rawLine) {
            $line = trim($rawLine);

            if ($line === '') {
                $flushParagraph();
                $closeList();
                continue;
            }

            if (preg_match('/^(?:[-•*])\s+(.+)$/u', $line, $m)) {
                $flushParagraph();
                if ($listType !== 'ul') {
                    $closeList();
                    $html .= '<ul>';
                    $listType = 'ul';
                }
                $html .= '<li>' . e($m[1]) . '</li>';
                continue;
            }

            if (preg_match('/^\d+[.)]\s+(.+)$/u', $line, $m)) {
                $flushParagraph();
                if ($listType !== 'ol') {
                    $closeList();
                    $html .= '<ol>';
                    $listType = 'ol';
                }
                $html .= '<li>' . e($m[1]) . '</li>';
                continue;
            }

            $closeList();
            $paragraphLines[] = $line;
        }

        $flushParagraph();
        $closeList();

        return $html;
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
