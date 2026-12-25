<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div><h4 class="mb-0">User Management</h4></div>
    <a href="<?= base_url('user/new') ?>" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah User</a>
</div>

<div class="card border-0 shadow-sm mb-3">
    <div class="card-body py-3">
        <div class="row g-2 align-items-end" data-filter-scope>
            <div class="col-md-3">
                <label class="form-label mb-1 small text-muted">Role</label>
                <select class="form-select form-select-sm" data-filter-table="#tableUser" data-filter-column="3" data-filter-exact="true">
                    <option value="">Semua Role</option>
                    <option value="Admin">Admin</option>
                    <option value="Operator">Operator</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label mb-1 small text-muted">Status</label>
                <select class="form-select form-select-sm" data-filter-table="#tableUser" data-filter-column="4" data-filter-exact="true">
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-secondary btn-sm w-100" data-filter-reset="#tableUser">
                    <i class="bi bi-x-circle me-1"></i>Reset
                </button>
            </div>
        </div>
    </div>
</div>

<div class="table-container">
    <div class="table-responsive">
        <table id="tableUser" class="table table-hover data-table">
            <thead class="table-primary">
                <tr><th>No</th><th>Username</th><th>Email</th><th>Role</th><th>Status</th><th class="text-center">Aksi</th></tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($users as $u): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($u['username']) ?></td>
                    <td><?= esc($u['email']) ?></td>
                    <td><?= $u['role'] === 'Admin' ? '<span class="badge bg-dark">Admin</span>' : '<span class="badge bg-secondary">Operator</span>' ?></td>
                    <td><?= (int)$u['status'] === 1 ? '<span class="badge bg-success badge-status">Aktif</span>' : '<span class="badge bg-secondary badge-status">Nonaktif</span>' ?></td>
                    <td class="text-center">
                        <a href="<?= base_url('user/' . $u['id_user'] . '/edit') ?>" class="btn btn-sm btn-outline-secondary" title="Edit"><i class="bi bi-pencil"></i></a>
                        <?php if ((string)$u['id_user'] !== (string)session('user_id')): ?>
                        <form action="<?= base_url('user/' . $u['id_user']) ?>" method="post" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
