<?php
declare(strict_types=1);

/* ---------- Escape y URLs ---------- */

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = '/'): string
{
    return Config::get('app.base_path') . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file = ROOT . '/public/assets/' . ltrim($path, '/');
    return url('assets/' . ltrim($path, '/')) . (is_file($file) ? '?v=' . filemtime($file) : '');
}

function img_url(string $path): string
{
    return url('img/' . ltrim($path, '/'));
}

function logo_url(): ?string
{
    $f = ROOT . '/img/logo/logo.jpg';
    return is_file($f) ? img_url('logo/logo.jpg') . '?v=' . filemtime($f) : null;
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function is_active(string $prefix, bool $exact = false): bool
{
    $current = Router::currentPath();
    return $exact ? $current === $prefix : ($current === $prefix || str_starts_with($current, rtrim($prefix, '/') . '/'));
}

function partial(string $name, array $data = []): void
{
    View::partial($name, $data);
}

/* ---------- Configuración del sitio ---------- */

function site(string $key, string $default = ''): string
{
    $value = Configuracion::get($key);
    return $value !== null && $value !== '' ? $value : $default;
}

/* ---------- Formularios ---------- */

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}

function old(string $key, mixed $default = ''): mixed
{
    $old = Flash::get('old', []);
    return array_key_exists($key, $old) ? $old[$key] : $default;
}

function field_error(string $key): ?string
{
    return Flash::get('errors', [])[$key] ?? null;
}

/**
 * Campo de formulario reutilizable.
 * Opciones: name, label, type (text|email|password|textarea|select|date|time|number|checkbox),
 * value, options (select), required, help, rows, maxlength, placeholder, autocomplete.
 */
function form_field(array $o): string
{
    $name = $o['name'];
    $type = $o['type'] ?? 'text';
    $id = 'f_' . $name;
    $value = $type === 'password' ? '' : old($name, $o['value'] ?? '');
    $error = field_error($name);
    $attrs = '';
    foreach (['required', 'maxlength', 'placeholder', 'autocomplete', 'min', 'max', 'step'] as $a) {
        if (!empty($o[$a])) {
            $attrs .= $a === 'required' ? ' required' : ' ' . $a . '="' . e($o[$a]) . '"';
        }
    }
    $html = '<div class="field' . ($error ? ' has-error' : '') . '">';

    if ($type === 'checkbox') {
        $checked = in_array((string) $value, ['1', 'on', 'true'], true) ? ' checked' : '';
        $html .= '<label class="check"><input type="checkbox" id="' . $id . '" name="' . e($name) . '" value="1"' . $checked . '> ' . e($o['label']) . '</label>';
    } else {
        $html .= '<label for="' . $id . '">' . e($o['label']) . (!empty($o['required']) ? ' <span class="req" aria-hidden="true">*</span>' : '') . '</label>';
        if ($type === 'textarea') {
            $html .= '<textarea id="' . $id . '" name="' . e($name) . '" rows="' . (int) ($o['rows'] ?? 5) . '"' . $attrs . '>' . e($value) . '</textarea>';
        } elseif ($type === 'select') {
            $html .= '<select id="' . $id . '" name="' . e($name) . '"' . $attrs . '>';
            foreach ($o['options'] as $optValue => $optLabel) {
                $sel = (string) $optValue === (string) $value ? ' selected' : '';
                $html .= '<option value="' . e($optValue) . '"' . $sel . '>' . e($optLabel) . '</option>';
            }
            $html .= '</select>';
        } else {
            $html .= '<input type="' . e($type) . '" id="' . $id . '" name="' . e($name) . '" value="' . e($value) . '"' . $attrs . '>';
        }
    }
    if (!empty($o['help'])) {
        $html .= '<small class="help">' . e($o['help']) . '</small>';
    }
    if ($error) {
        $html .= '<small class="error-text" role="alert">' . e($error) . '</small>';
    }
    return $html . '</div>';
}

/* ---------- Texto y fechas ---------- */

const MESES_ES = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

function fecha_es(?string $date, bool $short = false): string
{
    if (!$date) {
        return '';
    }
    $t = strtotime($date);
    if ($t === false) {
        return '';
    }
    $mes = MESES_ES[(int) date('n', $t)];
    return $short
        ? date('j', $t) . ' ' . mb_substr($mes, 0, 3) . ' ' . date('Y', $t)
        : date('j', $t) . ' de ' . $mes . ' de ' . date('Y', $t);
}

/** Texto plano con líneas en blanco -> párrafos HTML escapados. */
function paragraphs(string $text): string
{
    $out = '';
    foreach (preg_split('/\R{2,}/', trim($text)) as $p) {
        if (trim($p) !== '') {
            $out .= '<p>' . nl2br(e(trim($p))) . '</p>';
        }
    }
    return $out;
}

function excerpt(string $text, int $length = 160): string
{
    $text = trim(preg_replace('/\s+/', ' ', $text));
    return mb_strlen($text) > $length ? rtrim(mb_substr($text, 0, $length - 1)) . '…' : $text;
}

function slugify(string $text): string
{
    $text = mb_strtolower($text, 'UTF-8');
    $text = strtr($text, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n']);
    $text = trim((string) preg_replace('/[^a-z0-9]+/', '-', $text), '-');
    return $text !== '' ? mb_substr($text, 0, 80) : 'aviso';
}

/* ---------- Iconos (SVG en línea) ---------- */

function icon(string $name, string $class = 'icon'): string
{
    static $paths = [
        'book'     => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
        'image'    => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"/>',
        'pin'      => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0z"/><circle cx="12" cy="10" r="3"/>',
        'megaphone'=> '<path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/>',
        'clock'    => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'phone'    => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/>',
        'mail'     => '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
        'sun'      => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        'zoom'     => '<circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/>',
        'hash'     => '<path d="M4 9h16M4 15h16M10 3 8 21M16 3l-2 18"/>',
        'arrow'    => '<path d="M5 12h14M13 5l7 7-7 7"/>',
        'cap'      => '<path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/>',
        'target'   => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
        'eye'      => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'heart'    => '<path d="M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7z"/>',
        'menu'     => '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'close'    => '<path d="M18 6 6 18M6 6l12 12"/>',
        'facebook' => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
        'school'   => '<path d="M3 21V9l9-6 9 6v12z"/><path d="M9 21v-7h6v7M12 3v3"/>',
    ];
    $svg = $paths[$name] ?? '';
    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $svg . '</svg>';
}

/* ---------- Menús ---------- */

function public_nav(): array
{
    return [
        '/'              => 'Inicio',
        '/nosotros'      => 'Nosotros',
        '/instalaciones' => 'Instalaciones',
        '/ubicacion'     => 'Ubicación',
        '/avisos'        => 'Avisos',
    ];
}

function admin_nav(): array
{
    $nav = [
        '/admin'          => ['Dashboard', false],
        '/admin/personal' => ['Personal', false],
        '/admin/avisos'   => ['Avisos', false],
        '/admin/eventos'  => ['Eventos', false],
        '/admin/galeria'  => ['Galería', false],
    ];
    if (Auth::isAdmin()) {
        $nav['/admin/configuracion'] = ['Configuración', true];
        $nav['/admin/usuarios'] = ['Usuarios', true];
    }
    return $nav;
}
