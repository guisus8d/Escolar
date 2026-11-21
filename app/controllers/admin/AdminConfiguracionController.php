<?php
declare(strict_types=1);

final class AdminConfiguracionController extends Controller
{
    public function index(): void
    {
        $this->view('admin/configuracion/index', [
            'titulo' => 'Configuración',
            'grupos' => Config::get('site_fields'),
            'valores' => Configuracion::all(),
        ], 'admin');
    }

    public function update(): void
    {
        $rules = $labels = $grupos = $data = [];
        foreach (Config::get('site_fields') as $grupo => $fields) {
            foreach ($fields as $key => [$label, , $rule]) {
                $rules[$key] = $rule;
                $labels[$key] = $label;
                $grupos[$key] = strtolower(strtok($grupo, ' '));
                $data[$key] = $this->post($key);
            }
        }
        $errors = Validator::run($data, $rules, $labels);
        if (!isset($errors['mapa_lat']) && abs((float) $data['mapa_lat']) > 90) {
            $errors['mapa_lat'] = 'La latitud debe estar entre -90 y 90.';
        }
        if (!isset($errors['mapa_lng']) && abs((float) $data['mapa_lng']) > 180) {
            $errors['mapa_lng'] = 'La longitud debe estar entre -180 y 180.';
        }
        if (!isset($errors['mapa_zoom']) && ((int) $data['mapa_zoom'] < 1 || (int) $data['mapa_zoom'] > 19)) {
            $errors['mapa_zoom'] = 'El zoom debe estar entre 1 y 19.';
        }
        if ($errors) {
            $this->fail('/admin/configuracion', $errors, $data);
        }
        Configuracion::guardar($data, $grupos);
        $this->ok('Configuración guardada.');
        $this->redirect('/admin/configuracion');
    }
}
