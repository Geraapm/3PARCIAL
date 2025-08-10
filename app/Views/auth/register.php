<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h1 class="h4 mb-0">
                        <i class="fas fa-user-plus me-2"></i> Crear Cuenta
                    </h1>
                </div>
                <div class="card-body p-4">
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <form action="<?= base_url('auth/register') ?>" method="post" class="needs-validation" novalidate>
                                <?= csrf_field() ?>
                                
                                <div class="mb-3">
                                    <label for="nombre" class="form-label">
                                        <i class="fas fa-user me-2 text-primary"></i>Nombre Completo
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-user"></i>
                                        </span>
                                        <input type="text" class="form-control <?= (isset($validation) && $validation->hasError('nombre')) ? 'is-invalid' : '' ?>" 
                                               id="nombre" name="nombre" value="<?= old('nombre') ?>" 
                                               placeholder="Tu nombre completo" required>
                                        <div class="invalid-feedback">
                                            <?= $validation->getError('nombre') ?? 'Por favor ingrese su nombre' ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope me-2 text-primary"></i>Correo Electrónico
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-at"></i>
                                        </span>
                                        <input type="email" class="form-control <?= (isset($validation) && $validation->hasError('email')) ? 'is-invalid' : '' ?>" 
                                               id="email" name="email" value="<?= old('email') ?>" 
                                               placeholder="tucorreo@ejemplo.com" required>
                                        <div class="invalid-feedback">
                                            <?= $validation->getError('email') ?? 'Por favor ingrese un correo electrónico válido' ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="password" class="form-label">
                                        <i class="fas fa-lock me-2 text-primary"></i>Contraseña
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-key"></i>
                                        </span>
                                        <input type="password" class="form-control <?= (isset($validation) && $validation->hasError('password')) ? 'is-invalid' : '' ?>" 
                                               id="password" name="password" placeholder="Mínimo 8 caracteres" required>
                                        <button class="btn btn-outline-secondary toggle-password" type="button">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <div class="invalid-feedback">
                                            <?= $validation->getError('password') ?? 'La contraseña es obligatoria' ?>
                                        </div>
                                    </div>
                                    <div class="form-text">
                                        <small>Mínimo 3 caracteres.</small>
                                    </div>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="fas fa-user-plus me-2"></i>Registrarse
                                    </button>
                                </div>
                                
                                <div class="text-center mt-4">
                                    <p class="mb-0 text-muted">
                                        ¿Ya tienes una cuenta? 
                                        <a href="<?= base_url('auth/login') ?>" class="text-primary text-decoration-none fw-bold">
                                            Inicia sesión aquí
                                        </a>
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-center py-3 bg-light">
                    <small class="text-muted">
                        &copy; <?= date('Y') ?> Club de Fútbol. Todos los derechos reservados.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const passwordInput = this.parentElement.querySelector('input');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
    
    // Form validation
    (function () {
        'use strict'
        
        // Fetch all the forms we want to apply custom Bootstrap validation styles to
        var forms = document.querySelectorAll('.needs-validation')
        
        // Loop over them and prevent submission
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    
                    form.classList.add('was-validated')
                }, false)
            })
    })()
    
    // Password strength indicator
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const strengthBadge = document.getElementById('password-strength');
            
            if (password.length === 0) {
                if (strengthBadge) strengthBadge.style.display = 'none';
                return;
            }
            
            // Calculate password strength
            let strength = 0;
            let tips = [];
            
            // Check password length
            if (password.length < 8) {
                tips.push('Mínimo 8 caracteres');
            } else {
                strength += 1;
            }
            
            // Check for mixed case
            if (password.match(/([a-z].*[A-Z])|([A-Z].*[a-z])/)) {
                strength += 1;
            } else {
                tips.push('Usa mayúsculas y minúsculas');
            }
            
            // Check for numbers
            if (password.match(/([0-9])/)) {
                strength += 1;
            } else {
                tips.push('Incluye al menos un número');
            }
            
            // Check for special characters
            if (password.match(/([!,%,&,@,#,$,^,*,?,_,~])/)) {
                strength += 1;
            } else {
                tips.push('Incluye al menos un carácter especial');
            }
            
            // Update UI
            if (strengthBadge) {
                strengthBadge.style.display = 'block';
                
                if (strength <= 2) {
                    strengthBadge.className = 'badge bg-danger';
                    strengthBadge.textContent = 'Débil';
                } else if (strength === 3) {
                    strengthBadge.className = 'badge bg-warning';
                    strengthBadge.textContent = 'Media';
                } else {
                    strengthBadge.className = 'badge bg-success';
                    strengthBadge.textContent = 'Fuerte';
                }
                
                // Show tips if any
                const tipsElement = document.getElementById('password-tips');
                if (tipsElement && tips.length > 0) {
                    tipsElement.innerHTML = '<small>' + tips.join('<br>') + '</small>';
                }
            }
        });
    }
</script>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .benefits {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 20px;
        margin-top: 20px;
    }
    
    .benefits h5 {
        color: #2c3e50;
        font-weight: 600;
    }
    
    .benefits ul li {
        padding: 5px 0;
        color: #495057;
    }
    
    .form-check-label a {
        text-decoration: none;
    }
    
    .form-check-label a:hover {
        text-decoration: underline;
    }
    
    .password-strength {
        margin-top: 5px;
    }
    
    .password-strength .badge {
        display: none;
        font-size: 0.8rem;
        padding: 0.25rem 0.5rem;
    }
    
    .password-tips {
        font-size: 0.8rem;
        color: #6c757d;
        margin-top: 5px;
    }
</style>
<?= $this->endSection() ?>
