<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h2 class="h5 mb-0"><?= $titulo ?></h2>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('futbolistas/guardar') ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <?php if (session('errors')): ?>
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach (session('errors') as $error): ?>
                                        <li><?= esc($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="fut_nombre" class="form-label">Nombre completo</label>
                            <input type="text" class="form-control <?= (session('errors.fut_nombre') ? 'is-invalid' : '') ?>" 
                                   id="fut_nombre" name="fut_nombre" 
                                   value="<?= old('fut_nombre') ?>" required>
                            <?php if (session('errors.fut_nombre')): ?>
                                <div class="invalid-feedback">
                                    <?= session('errors.fut_nombre') ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="mb-3">
                            <label for="fut_dorsal" class="form-label">Número de dorsal</label>
                            <input type="number" class="form-control <?= (session('errors.fut_dorsal') ? 'is-invalid' : '') ?>" 
                                   id="fut_dorsal" name="fut_dorsal" 
                                   value="<?= old('fut_dorsal') ?>" min="1" required>
                            <?php if (session('errors.fut_dorsal')): ?>
                                <div class="invalid-feedback">
                                    <?= session('errors.fut_dorsal') ?>
                                </div>
                            <?php endif; ?>
                            <div class="form-text">Número que aparece en la camiseta del jugador.</div>
                        </div>

                        <div class="mb-4">
                            <label for="fut_demarcacion" class="form-label">Demarcación</label>
                            <select class="form-select <?= (session('errors.fut_demarcacion') ? 'is-invalid' : '') ?>" 
                                    id="fut_demarcacion" name="fut_demarcacion" required>
                                <option value="" disabled selected>Seleccione una demarcación</option>
                                <option value="Portero" <?= old('fut_demarcacion') == 'Portero' ? 'selected' : '' ?>>Portero</option>
                                <option value="Defensa" <?= old('fut_demarcacion') == 'Defensa' ? 'selected' : '' ?>>Defensa</option>
                                <option value="Lateral" <?= old('fut_demarcacion') == 'Lateral' ? 'selected' : '' ?>>Lateral</option>
                                <option value="Centrocampista" <?= old('fut_demarcacion') == 'Centrocampista' ? 'selected' : '' ?>>Centrocampista</option>
                                <option value="Mediocentro" <?= old('fut_demarcacion') == 'Mediocentro' ? 'selected' : '' ?>>Mediocentro</option>
                                <option value="Interior" <?= old('fut_demarcacion') == 'Interior' ? 'selected' : '' ?>>Interior</option>
                                <option value="Extremo" <?= old('fut_demarcacion') == 'Extremo' ? 'selected' : '' ?>>Extremo</option>
                                <option value="Delantero" <?= old('fut_demarcacion') == 'Delantero' ? 'selected' : '' ?>>Delantero</option>
                            </select>
                            <?php if (session('errors.fut_demarcacion')): ?>
                                <div class="invalid-feedback">
                                    <?= session('errors.fut_demarcacion') ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="<?= base_url('futbolistas') ?>" class="btn btn-secondary me-md-2">
                                <i class="fas fa-arrow-left"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Guardar Futbolista
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
