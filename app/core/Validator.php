<?php
declare(strict_types=1);

/**
 * Validación sencilla. Reglas separadas por "|":
 * required, max:N, min:N, email, url, int, num, date, time, phone, in:a,b
 * Devuelve un arreglo campo => mensaje (vacío si todo es válido).
 */
final class Validator
{
    public static function run(array $data, array $rules, array $labels = []): array
    {
        $errors = [];
        foreach ($rules as $field => $spec) {
            $label = $labels[$field] ?? $field;
            $value = trim((string) ($data[$field] ?? ''));
            $parts = explode('|', $spec);
            if ($value === '') {
                if (in_array('required', $parts, true)) {
                    $errors[$field] = "$label es obligatorio.";
                }
                continue;
            }
            foreach ($parts as $part) {
                [$name, $arg] = array_pad(explode(':', $part, 2), 2, null);
                $msg = match ($name) {
                    'max'   => mb_strlen($value) > (int) $arg ? "$label no debe superar $arg caracteres." : null,
                    'min'   => mb_strlen($value) < (int) $arg ? "$label debe tener al menos $arg caracteres." : null,
                    'email' => filter_var($value, FILTER_VALIDATE_EMAIL) ? null : "$label no es un correo válido.",
                    'url'   => (filter_var($value, FILTER_VALIDATE_URL) && preg_match('#^https?://#i', $value)) ? null : "$label debe iniciar con http:// o https://.",
                    'int'   => filter_var($value, FILTER_VALIDATE_INT) !== false ? null : "$label debe ser un número entero.",
                    'num'   => is_numeric($value) ? null : "$label debe ser un número.",
                    'date'  => self::validDate($value) ? null : "$label no es una fecha válida.",
                    'time'  => preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $value) ? null : "$label no es una hora válida.",
                    'phone' => preg_match('/^[0-9+()\-\s]{7,20}$/', $value) ? null : "$label no es un teléfono válido.",
                    'in'    => in_array($value, explode(',', (string) $arg), true) ? null : "$label no es una opción válida.",
                    default => null,
                };
                if ($msg !== null) {
                    $errors[$field] = $msg;
                    break;
                }
            }
        }
        return $errors;
    }

    public static function validDate(string $value): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $value);
        return $d !== false && $d->format('Y-m-d') === $value;
    }
}
