<?php
declare(strict_types=1);

/** Páginas del sitio público. */
final class PaginasController extends Controller
{
    public function inicio(): void
    {
        $this->view('public/inicio', [
            'titulo'  => '',
            'avisos'  => Aviso::publicados(null, 3),
            'eventos' => Evento::proximos(3),
            'fotos'   => Galeria::publicas(3),
        ]);
    }

    public function nosotros(): void
    {
        $this->view('public/nosotros', ['titulo' => 'Nosotros']);
    }

    public function personal(): void
    {
        $this->view('public/personal', [
            'titulo' => 'Personal',
            'grupos' => Personal::publicoPorCategoria(),
        ]);
    }

    public function instalaciones(): void
    {
        $this->view('public/instalaciones', [
            'titulo' => 'Instalaciones',
            'fotos'  => Galeria::publicas(),
        ]);
    }

    public function ubicacion(): void
    {
        $lat = (float) site('mapa_lat', '16.4667');
        $lng = (float) site('mapa_lng', '-94.85');
        $zoom = max(1, min(19, (int) site('mapa_zoom', '15')));
        // Ventana aproximada del mapa incrustado según el zoom
        $halfLng = 421.9 / (2 ** $zoom);
        $halfLat = $halfLng * 0.67 * cos(deg2rad($lat));
        $bbox = implode(',', array_map(fn (float $n) => number_format($n, 6, '.', ''), [
            $lng - $halfLng, $lat - $halfLat, $lng + $halfLng, $lat + $halfLat,
        ]));
        $this->view('public/ubicacion', [
            'titulo'  => 'Ubicación',
            'embed'   => "https://www.openstreetmap.org/export/embed.html?bbox=$bbox&layer=mapnik&marker=$lat," . $lng,
            'enlace'  => "https://www.openstreetmap.org/?mlat=$lat&mlon=$lng#map=$zoom/$lat/$lng",
        ]);
    }

    public function avisos(): void
    {
        $categorias = Categoria::todas();
        $actual = null;
        $slug = trim((string) ($_GET['cat'] ?? ''));
        if ($slug !== '') {
            $actual = Categoria::porSlug($slug);
        }
        $this->view('public/avisos', [
            'titulo'     => 'Avisos',
            'categorias' => $categorias,
            'actual'     => $actual,
            'avisos'     => Aviso::publicados($actual ? (int) $actual['id'] : null),
            'eventos'    => Evento::proximos(8),
        ]);
    }

    public function aviso(string $slug): void
    {
        $aviso = Aviso::publicadoPorSlug($slug);
        if (!$aviso) {
            $this->notFound();
        }
        $this->view('public/aviso', ['titulo' => $aviso['titulo'], 'aviso' => $aviso]);
    }
}
