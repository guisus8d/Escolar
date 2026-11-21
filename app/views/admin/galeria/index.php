<?php /** @var array $fotos */ ?>
<form method="post" action="<?= e(url('/admin/galeria')) ?>" enctype="multipart/form-data" class="card form" novalidate>
    <?= csrf_field() ?>
    <h2>Subir fotografías</h2>
    <div class="form-grid">
        <div class="field<?= field_error('archivos') ? ' has-error' : '' ?>">
            <label for="f_archivos">Imágenes <span class="req" aria-hidden="true">*</span></label>
            <input type="file" id="f_archivos" name="archivos[]" accept="image/jpeg,image/png,image/webp" multiple required>
            <small class="help">JPG, PNG o WebP. Máximo 8 MB por imagen. Puedes elegir varias.</small>
        </div>
        <?= form_field(['name' => 'titulo', 'label' => 'Título (opcional)', 'maxlength' => 150, 'help' => 'Se aplica solo si subes una imagen.']) ?>
    </div>
    <div class="form-actions"><button class="btn btn-primary" type="submit">Subir</button></div>
</form>

<h2 class="section-gap">Fotografías (<?= count($fotos) ?>)</h2>
<?php if ($fotos): ?>
    <div class="photo-grid">
        <?php foreach ($fotos as $i => $f): $id = (int) $f['id']; ?>
            <article class="card photo-item<?= $f['activo'] ? '' : ' is-hidden' ?>">
                <img src="<?= e(img_url('galeria/' . $f['archivo'])) ?>" alt="<?= e($f['titulo'] ?: 'Fotografía') ?>" loading="lazy">
                <form method="post" action="<?= e(url("/admin/galeria/$id")) ?>" class="form compact">
                    <?= csrf_field() ?>
                    <input type="text" name="titulo" value="<?= e($f['titulo']) ?>" placeholder="Título" maxlength="150" aria-label="Título">
                    <input type="text" name="descripcion" value="<?= e($f['descripcion']) ?>" placeholder="Descripción" maxlength="255" aria-label="Descripción">
                    <button class="btn btn-outline btn-sm" type="submit">Guardar texto</button>
                </form>
                <div class="row-actions">
                    <form method="post" action="<?= e(url("/admin/galeria/$id/mover")) ?>"><?= csrf_field() ?>
                        <input type="hidden" name="direccion" value="arriba">
                        <button class="btn btn-outline btn-sm" type="submit" <?= $i === 0 ? 'disabled' : '' ?> aria-label="Mover antes">←</button>
                    </form>
                    <form method="post" action="<?= e(url("/admin/galeria/$id/mover")) ?>"><?= csrf_field() ?>
                        <input type="hidden" name="direccion" value="abajo">
                        <button class="btn btn-outline btn-sm" type="submit" <?= $i === count($fotos) - 1 ? 'disabled' : '' ?> aria-label="Mover después">→</button>
                    </form>
                    <form method="post" action="<?= e(url("/admin/galeria/$id/estado")) ?>"><?= csrf_field() ?>
                        <button class="btn btn-outline btn-sm" type="submit"><?= $f['activo'] ? 'Ocultar' : 'Mostrar' ?></button>
                    </form>
                    <form method="post" action="<?= e(url("/admin/galeria/$id/eliminar")) ?>" data-confirm="¿Eliminar esta fotografía? Se borrará el archivo."><?= csrf_field() ?>
                        <button class="btn btn-danger btn-sm" type="submit">Eliminar</button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <p class="muted">Aún no hay fotografías. Sube las primeras con el formulario de arriba.</p>
<?php endif; ?>
