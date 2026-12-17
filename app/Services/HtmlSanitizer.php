<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    /**
     * Tag HTML yang diizinkan untuk konten rich-text (Quill editor).
     */
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'strike', 'sub', 'sup',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'ul', 'ol', 'li', 'blockquote', 'pre', 'code',
        'a', 'img', 'span', 'div',
        'table', 'thead', 'tbody', 'tr', 'th', 'td', 'hr',
    ];

    /**
     * Tag berbahaya yang harus dihapus beserta seluruh isinya.
     */
    private const DROP_CONTENT_TAGS = [
        'script', 'style', 'iframe', 'object', 'embed', 'applet',
        'form', 'input', 'button', 'textarea', 'select',
        'meta', 'link', 'base', 'svg', 'math', 'template',
    ];

    /**
     * Atribut yang diizinkan per tag (selain atribut global 'class').
     */
    private const ALLOWED_ATTRIBUTES = [
        'a' => ['href', 'title', 'target', 'rel'],
        'img' => ['src', 'alt', 'title', 'width', 'height'],
        'td' => ['colspan', 'rowspan'],
        'th' => ['colspan', 'rowspan'],
    ];

    /**
     * Sanitasi string HTML menggunakan allowlist berbasis DOMDocument
     * untuk mencegah Stored XSS sambil mempertahankan pemformatan Quill.
     */
    public static function sanitize(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return $html;
        }

        $previousState = libxml_use_internal_errors(true);

        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<?xml encoding="UTF-8"><div id="__sanitizer_root__">' . $html . '</div>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET);

        libxml_clear_errors();
        libxml_use_internal_errors($previousState);

        $root = $dom->getElementById('__sanitizer_root__');
        if (!$root) {
            return e($html);
        }

        self::sanitizeNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return $output;
    }

    private static function sanitizeNode(DOMNode $node): void
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child->nodeType === XML_COMMENT_NODE || $child->nodeType === XML_PI_NODE) {
                $node->removeChild($child);
                continue;
            }

            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);

                if (in_array($tag, self::DROP_CONTENT_TAGS, true)) {
                    $node->removeChild($child);
                    continue;
                }

                // Bersihkan anak-anak terlebih dahulu sebelum kemungkinan unwrap
                self::sanitizeNode($child);

                if (!in_array($tag, self::ALLOWED_TAGS, true)) {
                    // Unwrap: pertahankan teks/anak yang aman, buang tag-nya
                    while ($child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);
                    continue;
                }

                self::sanitizeAttributes($child, $tag);
            }
        }
    }

    private static function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $allowedForTag = self::ALLOWED_ATTRIBUTES[$tag] ?? [];
        $allowed = array_merge(['class'], $allowedForTag);

        $toRemove = [];
        foreach ($element->attributes as $attr) {
            $name = strtolower($attr->name);
            $value = $attr->value;

            if (!in_array($name, $allowed, true) || str_starts_with($name, 'on')) {
                $toRemove[] = $attr->name;
                continue;
            }

            if ($name === 'class') {
                // Hanya izinkan karakter nama class yang aman (termasuk ql-* dari Quill)
                $cleanClass = trim((string) preg_replace('/[^a-zA-Z0-9_\-\s]/', '', $value));
                if ($cleanClass === '') {
                    $toRemove[] = $attr->name;
                } else {
                    $element->setAttribute('class', $cleanClass);
                }
                continue;
            }

            if ($name === 'href') {
                if (!self::isSafeUrl($value, allowMailto: true, allowAnchor: true)) {
                    $toRemove[] = $attr->name;
                }
                continue;
            }

            if ($name === 'src') {
                if (!self::isSafeUrl($value, allowDataImage: true)) {
                    $toRemove[] = $attr->name;
                }
                continue;
            }

            if ($name === 'target') {
                if (!in_array($value, ['_blank', '_self'], true)) {
                    $toRemove[] = $attr->name;
                }
                continue;
            }
        }

        foreach ($toRemove as $attrName) {
            $element->removeAttribute($attrName);
        }

        if ($tag === 'a' && $element->getAttribute('target') === '_blank') {
            $element->setAttribute('rel', 'noopener noreferrer');
        }
    }

    private static function isSafeUrl(
        string $url,
        bool $allowMailto = false,
        bool $allowAnchor = false,
        bool $allowDataImage = false
    ): bool {
        $trimmed = trim(html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        // Hapus karakter kontrol / whitespace tersembunyi sebelum cek skema
        $normalized = preg_replace('/[\x00-\x20]+/', '', strtolower($trimmed));

        if ($normalized === '') {
            return false;
        }

        if ($allowAnchor && str_starts_with($normalized, '#')) {
            return true;
        }

        if (str_starts_with($normalized, '/') && !str_starts_with($normalized, '//')) {
            return true;
        }

        if (str_starts_with($normalized, 'http://') || str_starts_with($normalized, 'https://')) {
            return true;
        }

        if ($allowMailto && str_starts_with($normalized, 'mailto:')) {
            return true;
        }

        if ($allowDataImage && preg_match('/^data:image\/(png|jpeg|jpg|gif|webp);base64,[a-z0-9+\/=]+$/i', $normalized)) {
            return true;
        }

        return false;
    }
}
