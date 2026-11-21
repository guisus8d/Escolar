<?php
declare(strict_types=1);

final class AdminGaleriaController extends Controller
{
    public function index(): void
    {
        $this->view('admin/galeria/index', ['titulo' => 'Galería', 'fotos' => Galeria::todas()], 'admin');
    }

    public function store(): void
    {
        $files = isset($_FILES['archivos']) ? ImageUploader::normalize($_FILES['archivos']) : [];
        $files = array_filter($files, fn ($f) => ($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE);
        if (!$files) {
            $this->fail('/admin/galeria', ['archivos' => 'Selecciona al menos una imagen.']);
        }
        $titulo = $this->nullable($this->post('titulo'));
        if ($titulo !== null && mb_strlen($titulo) > 150) {
            $this->fail('/admin/galeria', ['titulo' => 'El título no debe superar 150 caracteres.']);
        }

        $subidas = 0;
        $fallos = [];
        foreach ($files as $file) {
            try {
                $name = ImageUploader::save($file);
                Galeria::crear($name, count($files) === 1 ? $titulo : null, (int) Auth::user()['id']);
                $subidas++;
            } catch (RuntimeException $e) {
                $fallos[] = ($file['name'] ?? 'archivo') . ': ' . $e->getMessage();
            }
        }
        if ($subidas > 0) {
            $this->ok($subidas === 1 ? 'Fotografía subida.' : "$subidas fotografías subidas.");
        }
        if ($fallos) {
            Flash::set('error', implode(' · ', $fallos));
        }
        $this->redirect('/admin/galeria');
    }

    public function update(int $id): void
    {
        $this->findOrFail($id);
        $titulo = mb_substr($this->post('titulo'), 0, 150);
        $desc = mb_substr($this->post('descripcion'), 0, 255);
        Galeria::actualizar($id, $this->nullable($titulo), $this->nullable($desc));
        $this->ok('Descripción de la fotografía guardada.');
        $this->redirect('/admin/galeria');
    }

    public function toggle(int $id): void
    {
        $f = $this->findOrFail($id);
        Galeria::alternar($id);
        $this->ok($f['activo'] ? 'Fotografía oculta del sitio.' : 'Fotografía visible en el sitio.');
        $this->redirect('/admin/galeria');
    }

    public function move(int $id): void
    {
        $this->findOrFail($id);
        $dir = $this->post('direccion') === 'arriba' ? 'arriba' : 'abajo';
        Galeria::mover($id, $dir);
        $this->redirect('/admin/galeria');
    }

    public function destroy(int $id): void
    {
        $f = $this->findOrFail($id);
        Galeria::eliminar($id);
        ImageUploader::delete($f['archivo']);
        $this->ok('Fotografía eliminada.');
        $this->redirect('/admin/galeria');
    }

    private function findOrFail(int $id): array
    {
        return Galeria::find($id) ?? $this->notFound();
    }
}
