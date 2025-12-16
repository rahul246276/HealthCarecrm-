<?php $title = 'Login - Healthcare CRM'; ?>
<div class="row justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="col-md-5">
        <div class="card shadow-lg border-0">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <i class="bi bi-heart-pulse-fill text-primary" style="font-size: 3rem;"></i>
                    <h3 class="mt-3 mb-1">Healthcare CRM</h3>
                    <p class="text-muted">Sign in to your account</p>
                </div>
                <form method="POST" action="/login">
                    <input type="hidden" name="_token" value="<?= htmlspecialchars($csrf ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-envelope me-1"></i>Email
                        </label>
                        <input type="email" name="email" class="form-control form-control-lg" required autocomplete="email" placeholder="Enter your email">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-lock me-1"></i>Password
                        </label>
                        <input type="password" name="password" class="form-control form-control-lg" required autocomplete="current-password" placeholder="Enter your password">
                    </div>
                    <button class="btn btn-primary btn-lg w-100" type="submit">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                    </button>
                </form>
                <div class="mt-4 p-3 bg-light rounded">
                    <p class="text-muted small mb-0 text-center">
                        <strong>Demo Credentials:</strong><br>
                        Email: admin@example.com<br>
                        Password: password
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

