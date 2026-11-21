<?php
declare(strict_types=1);

/** Subida segura de imágenes: valida tipo real, tamaño, y genera nombre aleatorio. */
final class ImageUploader
{
    private const TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    private const ERRORS = [
        UPLOAD_ERR_INI_SIZE   => 'El archivo supera el tamaño permitido por el servidor.',
        UPLOAD_ERR_FORM_SIZE  => 'El archivo supera el tamaño permitido.',
        UPLOAD_ERR_PARTIAL    => 'La subida se interrumpió. Intenta de nuevo.',
        UPLOAD_ERR_NO_TMP_DIR => 'Falta la carpeta temporal del servidor.',
        UPLOAD_ERR_CANT_WRITE => 'No se pudo escribir el archivo en el servidor.',
    ];

    /** Convierte $_FILES['campo'] (múltiple o simple) en una lista de archivos. */
    public static function normalize(array $files): array
    {
        if (!is_array($files['name'] ?? null)) {
            return [$files];
        }
        $out = [];
        foreach (array_keys($files['name']) as $i) {
            $out[] = [
                'name'     => $files['name'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i],
            ];
        }
        return $out;
    }

    /** @return string nombre de archivo guardado */
    public static function save(array $file): string
    {
        $err = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($err !== UPLOAD_ERR_OK) {
            throw new RuntimeException(self::ERRORS[$err] ?? 'No se pudo subir el archivo.');
        }
        $max = (int) Config::get('app.upload.max_bytes');
        if ($file['size'] > $max) {
            throw new RuntimeException('Cada imagen debe pesar máximo ' . round($max / 1048576) . ' MB.');
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            throw new RuntimeException('Archivo no válido.');
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        if (!isset(self::TYPES[$mime])) {
            throw new RuntimeException('Solo se permiten imágenes JPG, PNG o WebP.');
        }
        $info = @getimagesize($file['tmp_name']);
        if (!$info || $info[0] > 9000 || $info[1] > 9000) {
            throw new RuntimeException('La imagen no es válida o es demasiado grande.');
        }

        $dir = (string) Config::get('app.upload.dir');
        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException('No se pudo crear la carpeta de imágenes.');
        }
        $name = bin2hex(random_bytes(12)) . '.' . self::TYPES[$mime];
        $dest = $dir . '/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new RuntimeException('No se pudo guardar la imagen.');
        }
        @chmod($dest, 0644);
        self::shrink($dest, $mime, $info);
        return $name;
    }

    public static function delete(string $name): void
    {
        $path = Config::get('app.upload.dir') . '/' . basename($name);
        if (is_file($path)) {
            @unlink($path);
        }
    }

    /** Reduce imágenes muy anchas para ahorrar espacio (sin perder la orientación EXIF). */
    private static function shrink(string $path, string $mime, array $info): void
    {
        $max = (int) Config::get('app.upload.max_width');
        [$w, $h] = $info;
        if ($w <= $max || !function_exists('imagecreatetruecolor')) {
            return;
        }
        if ($mime === 'image/jpeg' && !function_exists('exif_read_data')) {
            return; // sin EXIF no podemos conservar la orientación: se deja el original
        }
        try {
            $src = match ($mime) {
                'image/jpeg' => imagecreatefromjpeg($path),
                'image/png'  => imagecreatefrompng($path),
                'image/webp' => imagecreatefromwebp($path),
            };
            if (!$src) {
                return;
            }
            if ($mime === 'image/jpeg') {
                $exif = @exif_read_data($path);
                $angle = match ((int) ($exif['Orientation'] ?? 1)) { 3 => 180, 6 => -90, 8 => 90, default => 0 };
                if ($angle !== 0) {
                    $src = imagerotate($src, $angle, 0);
                    if (in_array($angle, [90, -90], true)) {
                        [$w, $h] = [$h, $w];
                    }
                }
            }
            $nh = (int) round($h * $max / $w);
            $dst = imagecreatetruecolor($max, $nh);
            if ($mime !== 'image/jpeg') {
                imagealphablending($dst, false);
                imagesavealpha($dst, true);
            }
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $max, $nh, $w, $h);
            match ($mime) {
                'image/jpeg' => imagejpeg($dst, $path, 85),
                'image/png'  => imagepng($dst, $path, 6),
                'image/webp' => imagewebp($dst, $path, 85),
            };
        } catch (Throwable) {
            // Si falla el redimensionado se conserva el original.
        }
    }
}
