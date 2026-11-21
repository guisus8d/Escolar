<?php
declare(strict_types=1);

final class AdminDashboardController extends Controller
{
    public function index(): void
    {
        $this->view('admin/dashboard', [
            'titulo'   => 'Dashboard',
            'personal' => Personal::resumen(),
            'avisos'   => Aviso::contar(),
            'eventos'  => Evento::contarProximos(),
            'fotos'    => Galeria::contar(),
            'recientes' => Aviso::recientes(5),
        ], 'admin');
    }
}
