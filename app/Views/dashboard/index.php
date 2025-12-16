<?php $title = 'Dashboard'; ?>
<div class="page-header mb-4">
    <h2 class="fw-bold mb-2">
        <i class="bi bi-speedometer2 me-2 text-primary"></i>
        Welcome back<?= isset($user['name']) ? ', ' . htmlspecialchars($user['name']) : '' ?>!
    </h2>
    <p class="text-muted mb-0">Quick snapshot of your Healthcare CRM dashboard</p>
</div>
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card shadow-lg border-0" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-2 small fw-semibold text-uppercase opacity-75">Total Patients</p>
                        <h1 class="mb-0 fw-bold" style="font-size: 3rem;"><?= number_format((int) ($stats['patients'] ?? 0)) ?></h1>
                    </div>
                    <div class="bg-white bg-opacity-20 p-4 rounded-circle">
                        <i class="bi bi-people-fill stat-card-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-lg border-0" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-2 small fw-semibold text-uppercase opacity-75">Appointments Today</p>
                        <h1 class="mb-0 fw-bold" style="font-size: 3rem;"><?= number_format((int) ($stats['appointments_today'] ?? 0)) ?></h1>
                    </div>
                    <div class="bg-white bg-opacity-20 p-4 rounded-circle">
                        <i class="bi bi-calendar-check-fill stat-card-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-lg border-0" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-2 small fw-semibold text-uppercase opacity-75">Team Members</p>
                        <h1 class="mb-0 fw-bold" style="font-size: 3rem;"><?= number_format((int) ($stats['users'] ?? 0)) ?></h1>
                    </div>
                    <div class="bg-white bg-opacity-20 p-4 rounded-circle">
                        <i class="bi bi-person-badge-fill stat-card-icon"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-calendar-event me-2"></i>Upcoming Appointments
                    </h5>
                    <a class="btn btn-sm btn-outline-primary" href="/appointments">View all <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead>
                            <tr>
                                <th>When</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($upcoming)): ?>
                                <tr><td colspan="4" class="text-center text-muted">No upcoming visits.</td></tr>
                            <?php else: ?>
                                <?php foreach ($upcoming as $a): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($a->scheduled_at) ?></td>
                                        <td><?= htmlspecialchars($a->patient_name ?? '') ?></td>
                                        <td><?= htmlspecialchars($a->doctor ?? '—') ?></td>
                                        <td><span class="badge bg-secondary"><?= htmlspecialchars($a->status ?? '') ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="card-title mb-3">
                    <i class="bi bi-lightning-charge me-2"></i>Quick Actions
                </h5>
                <div class="d-grid gap-2">
                    <a class="btn btn-primary btn-lg" href="/patients">
                        <i class="bi bi-person-plus me-2"></i>Add Patient
                    </a>
                    <a class="btn btn-outline-primary btn-lg" href="/appointments">
                        <i class="bi bi-calendar-plus me-2"></i>Schedule Appointment
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

