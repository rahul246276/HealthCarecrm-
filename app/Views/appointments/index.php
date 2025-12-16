<?php 
$title = 'Appointments';
$appointments = $appointments ?? [];
$patients = $patients ?? [];
?>
<div class="page-header mb-4">
    <h2 class="fw-bold mb-2">
        <i class="bi bi-calendar-check-fill text-primary me-2"></i>Appointments Management
    </h2>
    <p class="text-muted mb-0">Schedule and review upcoming patient visits</p>
</div>

<div class="row">
    <div class="col-lg-5 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-calendar-plus-fill me-2 text-primary"></i>Schedule Appointment
                </h5>
                <form method="POST" action="/appointments">
                    <input type="hidden" name="_token" value="<?= htmlspecialchars($csrf ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-person me-1"></i>Patient
                        </label>
                        <select name="patient_id" class="form-select" required>
                            <option value="">Select patient</option>
                            <?php foreach (($patients ?? []) as $p): ?>
                                <option value="<?= (int) $p->id ?>"><?= htmlspecialchars($p->fullName()) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-clock me-1"></i>Date & Time
                        </label>
                        <input type="datetime-local" name="scheduled_at" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-person-badge me-1"></i>Doctor
                        </label>
                        <input name="doctor" class="form-control" placeholder="e.g. Dr. Smith">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-file-text me-1"></i>Reason
                        </label>
                        <textarea name="reason" class="form-control" rows="2" placeholder="Appointment reason..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-info-circle me-1"></i>Status
                        </label>
                        <select name="status" class="form-select">
                            <option>Scheduled</option>
                            <option>Completed</option>
                            <option>Cancelled</option>
                        </select>
                    </div>
                    <button class="btn btn-primary w-100 btn-lg" type="submit">
                        <i class="bi bi-check-circle me-2"></i>Create Appointment
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-calendar-event me-2"></i>Upcoming
                    </h5>
                    <span class="badge bg-primary"><?= count($appointments ?? []) ?> scheduled</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>When</th>
                                <th>Patient</th>
                                <th>Doctor</th>
                                <th>Status</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($appointments ?? [])): ?>
                                <tr>
                                    <td colspan="5" class="empty-state">
                                        <i class="bi bi-calendar-x"></i>
                                        <h5 class="mt-3 mb-2">No appointments scheduled</h5>
                                        <p class="text-muted mb-0">Create your first appointment using the form on the left</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach (($appointments ?? []) as $a): ?>
                                    <tr>
                                        <td>
                                            <i class="bi bi-clock me-1 text-primary"></i>
                                            <strong><?= htmlspecialchars($a->scheduled_at) ?></strong>
                                        </td>
                                        <td>
                                            <i class="bi bi-person me-1 text-muted"></i>
                                            <?= htmlspecialchars($a->patient_name ?? '—') ?>
                                        </td>
                                        <td>
                                            <?php if ($a->doctor ?? ''): ?>
                                                <i class="bi bi-person-badge me-1 text-muted"></i><?= htmlspecialchars($a->doctor) ?>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $status = $a->status ?? '';
                                            $badgeClass = match($status) {
                                                'Scheduled' => 'bg-primary',
                                                'Completed' => 'bg-success',
                                                'Cancelled' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                            ?>
                                            <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($status) ?></span>
                                        </td>
                                        <td>
                                            <?php if ($a->reason ?? ''): ?>
                                                <?= htmlspecialchars($a->reason) ?>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

