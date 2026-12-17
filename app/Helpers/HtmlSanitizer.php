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
        'a'   => ['href', 'title', 'target', 'rel'],
        'td'  => ['colspan', 'rowspan'],
        'th'  => ['colspan', 'rowspan'],
    ];

    /**
     * Bersihkan HTML dari tag/atribut berbahaya (script, iframe, event handler, javascript: URL).
     */
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        // Jika input tidak mengandung tag HTML, ubah baris baru menjadi <br> setelah escape
        if (strip_tags($html) === $html) {
            return nl2br(e($html));
        }

        $previousState = libxml_use_internal_errors(true);

        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="__sanitize_root">' . $html . '</div></body></html>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        libxml_clear_errors();
        libxml_use_internal_errors($previousState);

        $root = $dom->getElementById('__sanitize_root');
        if (!$root) {
            return e(strip_tags($html));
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
                // Pertahankan teks anak untuk tag non-berbahaya yang tidak dikenal, lalu hapus wrapper tag-nya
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
