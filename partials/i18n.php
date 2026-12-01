<?php
/*
 * Site translation. Require it first thing on every page, before any output,
 * because it may set the language cookie and response headers:
 *   require_once $_SERVER['DOCUMENT_ROOT'] . '/partials/i18n.php';
 *
 * Source strings are English, wrapped in one of:
 *   t('...')       plain text, HTML-escaped (also safe inside attributes)
 *   t_html('...')  text containing markup; a translation whose tags differ
 *                  from the English falls back to the English
 *   t_js('...')    a JSON string literal for inline <script> blocks
 *
 * Translations are read from locale/<lang>/LC_MESSAGES/messages.mo, compiled
 * from the .po files edited in Weblate. See README.md > "Translation".
 */

const I18N_DEFAULT = 'en';

// Languages offered in the switcher, hreflang links and browser detection,
// and the only ones remembered in the cookie. Any other language with a
// compiled catalogue can be previewed one page at a time with ?lang=<code>.
const I18N_PUBLIC = ['en'];

const I18N_NAMES = [
    'en' => 'English',
    'es' => 'Español',
];

const I18N_COOKIE = 'lang';
const I18N_SITE_URL = 'https://borrowd.org';

function i18n_catalogue_path(string $lang): string
{
    return $_SERVER['DOCUMENT_ROOT'] . '/locale/' . $lang . '/LC_MESSAGES/messages.mo';
}

function i18n_is_available(mixed $lang): bool
{
    if (!is_string($lang) || !preg_match('/^[a-z]{2,3}(_[A-Z]{2})?$/', $lang)) {
        return false;
    }
    return $lang === I18N_DEFAULT || is_file(i18n_catalogue_path($lang));
}

/** Best match for the browser's Accept-Language header among public languages. */
function i18n_from_accept_language(string $header): ?string
{
    $ranked = [];
    foreach (explode(',', $header) as $i => $part) {
        $pieces = explode(';', trim($part));
        $tag = strtolower(trim($pieces[0]));
        $q = 1.0;
        foreach (array_slice($pieces, 1) as $param) {
            if (preg_match('/^\s*q=([0-9.]+)\s*$/', $param, $m)) {
                $q = (float) $m[1];
            }
        }
        if ($tag !== '' && $q > 0) {
            $ranked[] = [$q, -$i, $tag];
        }
    }
    rsort($ranked);

    $public = [];
    foreach (I18N_PUBLIC as $code) {
        $public[strtolower(str_replace('_', '-', $code))] = $code;
    }
    foreach ($ranked as [, , $tag]) {
        if (isset($public[$tag])) {
            return $public[$tag];
        }
        $primary = explode('-', $tag)[0];
        if (isset($public[$primary])) {
            return $public[$primary];
        }
    }
    return null;
}

function i18n_is_public(mixed $lang): bool
{
    return in_array($lang, I18N_PUBLIC, true);
}

/** Picks the language from ?lang=, then the cookie, then the browser. */
function i18n_detect(): string
{
    $requested = $_GET['lang'] ?? null;
    if (i18n_is_public($requested)) {
        setcookie(I18N_COOKIE, $requested, [
            'expires'  => time() + 365 * 24 * 60 * 60,
            'path'     => '/',
            'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'samesite' => 'Lax',
        ]);
        return $requested;
    }
    if (i18n_is_available($requested)) {
        return $requested;  // preview: this page only, nothing remembered
    }

    // A cookie for a language that isn't public (left by an earlier preview,
    // or a language since withdrawn) is ignored.
    $saved = $_COOKIE[I18N_COOKIE] ?? null;
    if (i18n_is_public($saved)) {
        return $saved;
    }

    return i18n_from_accept_language($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '') ?? I18N_DEFAULT;
}

/** Reads a compiled gettext .mo file into [msgid => msgstr]. */
function i18n_load_catalogue(string $path): array
{
    $data = @file_get_contents($path);
    if ($data === false || strlen($data) < 28) {
        return [];
    }

    $magic = unpack('V', $data)[1];
    if ($magic === 0x950412de) {
        $fmt = 'V';
    } elseif ($magic === 0xde120495) {
        $fmt = 'N';
    } else {
        error_log("i18n: not a gettext catalogue: $path");
        return [];
    }

    [, $count, $originals, $translations] = array_values(unpack("{$fmt}4", $data, 4));
    $strings = [];
    for ($i = 0; $i < $count; $i++) {
        [$olen, $ooff] = array_values(unpack("{$fmt}2", $data, $originals + $i * 8));
        [$tlen, $toff] = array_values(unpack("{$fmt}2", $data, $translations + $i * 8));
        $msgid = substr($data, $ooff, $olen);
        if ($msgid === '' || str_contains($msgid, "\x04")) {
            continue;  // catalogue header, or a msgctxt entry (unused here)
        }
        // Plural entries hold forms separated by NUL; the site uses none, so
        // the first form is enough.
        $msgid = explode("\0", $msgid)[0];
        $strings[$msgid] = explode("\0", substr($data, $toff, $tlen))[0];
    }
    return $strings;
}

$I18N_LANG = i18n_detect();
$I18N_STRINGS = $I18N_LANG === I18N_DEFAULT ? [] : i18n_load_catalogue(i18n_catalogue_path($I18N_LANG));

if (!headers_sent()) {
    header('Content-Language: ' . i18n_lang_tag());
    header('Vary: Accept-Language, Cookie', false);
}

/** The current language as a BCP 47 tag, for <html lang> and hreflang. */
function i18n_lang_tag(?string $lang = null): string
{
    global $I18N_LANG;
    return str_replace('_', '-', $lang ?? $I18N_LANG);
}

function i18n_translate(string $source): string
{
    global $I18N_STRINGS;
    $translation = $I18N_STRINGS[$source] ?? '';
    return $translation !== '' ? $translation : $source;
}

function i18n_tags(string $html): array
{
    preg_match_all('/<[^<>]*>/', $html, $m);
    sort($m[0]);
    return $m[0];
}

function t(string $source): string
{
    return htmlspecialchars(i18n_translate($source), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function t_html(string $source): string
{
    $translation = i18n_translate($source);
    if ($translation === $source) {
        return $source;
    }
    // Translators may move tags but not add, drop or change them.
    $text_only = preg_replace('/<[^<>]*>/', '', $translation);
    if (i18n_tags($translation) !== i18n_tags($source) || strpbrk($text_only, '<>') !== false) {
        error_log('i18n: markup mismatch, using English for: ' . $source);
        return $source;
    }
    return $translation;
}

function t_js(string $source): string
{
    return json_encode(
        i18n_translate($source),
        JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE
    );
}

/** <link rel="alternate" hreflang> tags for a translated page. */
function i18n_hreflang_links(): void
{
    if (count(I18N_PUBLIC) < 2) {
        return;
    }
    $url = I18N_SITE_URL . strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    foreach (I18N_PUBLIC as $lang) {
        $href = $url . '?lang=' . $lang;
        printf('  <link rel="alternate" hreflang="%s" href="%s">' . "\n", i18n_lang_tag($lang), htmlspecialchars($href));
    }
    printf('  <link rel="alternate" hreflang="x-default" href="%s">' . "\n", htmlspecialchars($url));
}

/** Language links for the footer; nothing while only one language is public. */
function i18n_switcher(): void
{
    global $I18N_LANG;
    if (count(I18N_PUBLIC) < 2) {
        return;
    }
    echo '<ul class="lang-switcher" aria-label="' . t('Language') . '">';
    foreach (I18N_PUBLIC as $lang) {
        $name = htmlspecialchars(I18N_NAMES[$lang] ?? $lang);
        $tag = i18n_lang_tag($lang);
        if ($lang === $I18N_LANG) {
            echo "<li><span aria-current=\"true\" lang=\"$tag\">$name</span></li>";
        } else {
            echo "<li><a href=\"?lang=$lang\" hreflang=\"$tag\" lang=\"$tag\">$name</a></li>";
        }
    }
    echo '</ul>';
}

/** For pages kept in English only: tells visitors using another language. */
function i18n_english_only_notice(): void
{
    global $I18N_LANG;
    if ($I18N_LANG === I18N_DEFAULT) {
        return;
    }
    echo '<p class="english-only-notice">' . t('This page is only available in English.') . "</p>\n";
}
