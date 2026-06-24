<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>System Settings - WMS MAX</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --primary-color: #4361ee; --sidebar-bg: #2b2d42; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; }
        .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: 250px; background-color: var(--sidebar-bg); color: white; padding-top: 20px; z-index: 1000; }
        .sidebar-brand { font-size: 1.5rem; font-weight: bold; text-align: center; margin-bottom: 30px; letter-spacing: 2px; }
        .sidebar a { color: #adb5bd; text-decoration: none; display: block; padding: 15px 25px; transition: 0.2s; font-size: 1.1rem; }
        .sidebar a:hover, .sidebar a.active { color: white; background-color: rgba(255,255,255,0.1); border-left: 4px solid var(--primary-color); }
        .main-content { margin-left: 250px; padding: 30px; }
        .settings-card { border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: none; }
        .nav-pills .nav-link.active { background-color: var(--primary-color); }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-brand"><i class="fas fa-layer-group text-primary"></i> WMS MAX</div>
    <a href="index.php"><i class="fas fa-chart-line me-2"></i> Dashboard</a>
    <a href="create.php"><i class="fas fa-box-open me-2"></i> Inbound</a>
    <a href="outbound.php"><i class="fas fa-truck-moving me-2"></i> Outbound</a>
    <a href="employees.php"><i class="fas fa-users me-2"></i> Employees</a>
    <a href="settings.php" class="active"><i class="fas fa-cog me-2"></i> Settings</a>
</div>

<div class="main-content">
    <h2 class="mb-4"><i class="fas fa-cogs text-primary"></i> Global System Configuration</h2>

    <div class="row">
        <div class="col-md-3">
            <div class="card settings-card mb-3">
                <div class="card-body p-0">
                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <button class="nav-link active rounded-0 py-3 text-start px-4" data-bs-toggle="pill" data-bs-target="#basic"><i class="fas fa-building me-2"></i> Basic Info</button>
                        <button class="nav-link rounded-0 py-3 text-start px-4" data-bs-toggle="pill" data-bs-target="#security"><i class="fas fa-shield-alt me-2"></i> Security & Backup</button>
                        <button class="nav-link rounded-0 py-3 text-start px-4" data-bs-toggle="pill" data-bs-target="#api"><i class="fas fa-code me-2"></i> API Config</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card settings-card">
                <div class="card-body p-4">
                    <div class="tab-content" id="v-pills-tabContent">
                        <!-- Basic Tab -->
                        <div class="tab-pane fade show active" id="basic">
                            <h4 class="mb-4 border-bottom pb-2">Company Basic Info</h4>
                            <form onsubmit="saveSettings(event)">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">System Name</label>
                                        <input type="text" class="form-control" value="WMS MAX Enterprise">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Admin Email</label>
                                        <input type="email" class="form-control" value="admin@wms-max.com">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Default Currency</label>
                                    <select class="form-select">
                                        <option selected>USD US Dollar ($)</option>
                                        <option>EUR Euro (€)</option>
                                        <option>CNY Chinese Yuan (￥)</option>
                                    </select>
                                </div>
                                <div class="form-check form-switch mb-4 mt-4">
                                    <input class="form-check-input" type="checkbox" id="maintenanceMode">
                                    <label class="form-check-label fw-bold text-danger" for="maintenanceMode">Enable Maintenance Mode (Super Admins Only)</label>
                                </div>
                                <button type="submit" class="btn btn-primary px-5"><i class="fas fa-save"></i> Save Configuration</button>
                            </form>
                        </div>

                        <!-- Security Tab -->
                        <div class="tab-pane fade" id="security">
                            <h4 class="mb-4 border-bottom pb-2">Data Security & Policies</h4>
                            <div class="alert alert-info"><i class="fas fa-info-circle"></i> System automatically backs up the database daily at 03:00 AM.</div>
                            <button class="btn btn-success mb-3"><i class="fas fa-cloud-download-alt"></i> Download Latest Backup (wms_backup.sql)</button>
                        </div>

                        <!-- API Tab -->
                        <div class="tab-pane fade" id="api">
                            <h4 class="mb-4 border-bottom pb-2">Open API & Keys</h4>
                            <label class="form-label">RESTful API Token</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" value="sk_live_8f934h29f8y23r89h23r8hf892" readonly>
                                <button class="btn btn-outline-secondary" type="button"><i class="fas fa-sync-alt"></i> Reset Key</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function saveSettings(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Saving Configuration',
            html: 'Syncing system parameters to cloud server...',
            timer: 1500,
            timerProgressBar: true,
            didOpen: () => { Swal.showLoading() }
        }).then((result) => {
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Global system parameters have been updated.',
                confirmButtonColor: '#4361ee'
            });
        });
    }
</script>
</body>
</html>