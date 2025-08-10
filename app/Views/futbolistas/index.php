<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0"><?= $titulo ?></h1>
        <a href="<?= base_url('futbolistas/nuevo') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Futbolista
        </a>
    </div>

    <?php if (session('mensaje')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session('mensaje') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= session('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Dorsal</th>
                    <th>Demarcación</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($futbolistas)): ?>
                    <?php foreach ($futbolistas as $futbolista): ?>
                        <tr>
                            <td><?= $futbolista['fut_id'] ?></td>
                            <td><?= esc($futbolista['fut_nombre']) ?></td>
                            <td>#<?= $futbolista['fut_dorsal'] ?></td>
                            <td><?= esc($futbolista['fut_demarcacion']) ?></td>
                            <td>
                                <button type="button" 
                                        class="btn btn-sm btn-danger btn-eliminar" 
                                        data-id="<?= $futbolista['fut_id'] ?>"
                                        data-nombre="<?= esc($futbolista['fut_nombre']) ?>"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalEliminar"
                                        title="Eliminar">
                                    <i class="fas fa-trash-alt"></i> Eliminar
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">No hay futbolistas registrados</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal de confirmación de eliminación -->
<div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalEliminarLabel">Confirmar eliminación</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                ¿Está seguro de que desea eliminar al futbolista <strong id="nombreFutbolista"></strong>?
                <p class="text-muted mb-0">Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <form id="formEliminar" action="" method="post" class="d-inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Configurar el modal de eliminación
        const modalEliminar = document.getElementById('modalEliminar');
        if (modalEliminar) {
            modalEliminar.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const id = button.getAttribute('data-id');
                const nombre = button.getAttribute('data-nombre');
                
                const modalTitle = modalEliminar.querySelector('.modal-title');
                const modalBody = modalEliminar.querySelector('#nombreFutbolista');
                const form = modalEliminar.querySelector('#formEliminar');
                
                modalBody.textContent = nombre;
                // Construir la URL de eliminación correctamente
                form.action = `<?= base_url('futbolistas/eliminar/') ?>${id}`;
            });
        }
    });
</script>
<?= $this->endSection() ?>
