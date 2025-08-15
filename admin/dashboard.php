<?php 
require_once '../config/config.php';
requireLogin();

$current_page = 'dashboard';
$page_title = 'Dashboard';

// Get statistics
$stmt = $db->prepare("SELECT COUNT(*) FROM slider WHERE status = 1");
$stmt->execute();
$total_slides = $stmt->fetchColumn();

$stmt = $db->prepare("SELECT COUNT(*) FROM services WHERE status = 1");
$stmt->execute();
$total_services = $stmt->fetchColumn();

$stmt = $db->prepare("SELECT COUNT(*) FROM gallery WHERE status = 1");
$stmt->execute();
$total_gallery = $stmt->fetchColumn();

$stmt = $db->prepare("SELECT COUNT(*) FROM services");
$stmt->execute();
$total_services_all = $stmt->fetchColumn();

$stmt = $db->prepare("SELECT COUNT(*) FROM gallery");
$stmt->execute();
$total_gallery_all = $stmt->fetchColumn();

// Get recent services
$stmt = $db->prepare("SELECT * FROM services ORDER BY created_at DESC LIMIT 5");
$stmt->execute();
$recent_services = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get recent gallery items
$stmt = $db->prepare("SELECT * FROM gallery ORDER BY created_at DESC LIMIT 5");
$stmt->execute();
$recent_gallery = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'includes/header.php';
?>

<div class="row">
    <div class="col-lg-3 col-md-6">
        <div class="stats-card">
            <h3><?php echo $total_slides; ?></h3>
            <p>Active Slides</p>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stats-card">
            <h3><?php echo $total_services; ?></h3>
            <p>Active Services</p>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stats-card">
            <h3><?php echo $total_gallery; ?></h3>
            <p>Gallery Items</p>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stats-card">
            <h3><?php echo $total_services_all; ?></h3>
            <p>Total Services</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Services</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($recent_services)): ?>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_services as $service): ?>
                            <tr>
                                <td><?php echo htmlspecialchars(substr($service['title'], 0, 30)); ?><?php echo strlen($service['title']) > 30 ? '...' : ''; ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $service['status'] ? 'success' : 'secondary'; ?>">
                                        <?php echo $service['status'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="services.php?action=edit&id=<?php echo $service['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-3">
                    <a href="services.php" class="btn btn-outline-primary">View All Services</a>
                </div>
                <?php else: ?>
                <p class="text-center text-muted">No services found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Gallery Items</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($recent_gallery)): ?>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recent_gallery as $item): ?>
                            <tr>
                                <td><?php echo htmlspecialchars(substr($item['title'], 0, 20)); ?><?php echo strlen($item['title']) > 20 ? '...' : ''; ?></td>
                                <td><?php echo htmlspecialchars($item['category']); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $item['status'] ? 'success' : 'secondary'; ?>">
                                        <?php echo $item['status'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="gallery.php?action=edit&id=<?php echo $item['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-3">
                    <a href="gallery.php" class="btn btn-outline-primary">View All Gallery</a>
                </div>
                <?php else: ?>
                <p class="text-center text-muted">No gallery items found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <a href="slider.php?action=add" class="btn btn-secondary btn-block">
                            <i class="fas fa-plus"></i> Add New Slide
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="services.php?action=add" class="btn btn-primary btn-block">
                            <i class="fas fa-plus"></i> Add New Service
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="gallery.php?action=add" class="btn btn-success btn-block">
                            <i class="fas fa-plus"></i> Add Gallery Item
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="slider.php" class="btn btn-info btn-block">
                            <i class="fas fa-sliders-h"></i> Manage Slider
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">System Information</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>PHP Version:</strong></td>
                                <td><?php echo phpversion(); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Server Software:</strong></td>
                                <td><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Database:</strong></td>
                                <td>SQLite</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Upload Directory:</strong></td>
                                <td><?php echo is_writable(UPLOAD_DIR) ? '<span class="text-success">Writable</span>' : '<span class="text-danger">Not Writable</span>'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Session Status:</strong></td>
                                <td><span class="text-success">Active</span></td>
                            </tr>
                            <tr>
                                <td><strong>Last Login:</strong></td>
                                <td><?php echo date('Y-m-d H:i:s'); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
