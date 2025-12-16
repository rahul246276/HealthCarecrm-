<?php 
$title = 'Patients';
$patients = $patients ?? [];
?>
<div class="page-header mb-4">
    <h2 class="fw-bold mb-2">
        <i class="bi bi-people-fill text-primary me-2"></i>Patients Management
    </h2>
    <p class="text-muted mb-0">Manage patient records and information efficiently</p>
</div>

<div class="row">
    <div class="col-lg-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-person-plus-fill me-2 text-primary"></i>Add Patient
                </h5>
                <form method="POST" action="/patients">
                    <input type="hidden" name="_token" value="<?= htmlspecialchars($csrf ?? '') ?>">
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label">First name</label>
                            <input name="first_name" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Last name</label>
                            <input name="last_name" class="form-control" required>
                        </div>
                    </div>
                    <div class="mt-2">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="optional">
                    </div>
                    <div class="mt-2">
                        <label class="form-label">Phone</label>
                        <input name="phone" class="form-control" placeholder="optional">
                    </div>
                    <div class="row g-2 mt-2">
                        <div class="col-6">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-select">
                                <option value="">Select</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">DOB</label>
                            <input type="date" name="dob" class="form-control">
                        </div>
                    </div>
                    <div class="mt-2">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Optional notes"></textarea>
                    </div>
                    <button class="btn btn-primary w-100 mt-3" type="submit">
                        <i class="bi bi-check-circle me-2"></i>Save Patient
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-list-ul me-2"></i>Recent Patients
                    </h5>
                    <span class="badge bg-primary"><?= count($patients ?? []) ?> total</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Gender</th>
                                <th>DOB</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($patients ?? [])): ?>
                                <tr>
                                    <td colspan="5" class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <h5 class="mt-3 mb-2">No patients yet</h5>
                                        <p class="text-muted mb-0">Add your first patient using the form on the left</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach (($patients ?? []) as $p): ?>
                                    <tr>
                                        <td>
                                            <i class="bi bi-person-circle me-2 text-primary"></i>
                                            <strong><?= htmlspecialchars($p->fullName()) ?></strong>
                                        </td>
                                        <td>
                                            <?php if ($p->email ?? ''): ?>
                                                <i class="bi bi-envelope me-1 text-muted"></i><?= htmlspecialchars($p->email) ?>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($p->phone ?? ''): ?>
                                                <i class="bi bi-telephone me-1 text-muted"></i><?= htmlspecialchars($p->phone) ?>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($p->gender ?? ''): ?>
                                                <span class="badge bg-info"><?= htmlspecialchars($p->gender) ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($p->dob ?? '—') ?></td>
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

