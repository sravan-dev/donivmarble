<?php 
require_once '../config/config.php';
requireLogin();

$current_page = 'services';
$page_title = 'Manage Services';

$action = $_GET['action'] ?? 'list';
$service_id = $_GET['id'] ?? 0;
$message = '';
$message_type = '';

// Handle form submissions
if ($_POST) {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $icon = sanitize($_POST['icon'] ?? '');
    $status = isset($_POST['status']) ? 1 : 0;
    
    if (empty($title) || empty($description)) {
        $message = 'Please fill in all required fields.';
        $message_type = 'error';
    } else {
        if ($action == 'add') {
            // Handle image upload
            $image_path = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $upload_result = uploadImage($_FILES['image'], SERVICE_UPLOAD_DIR);
                if ($upload_result['success']) {
                    $image_path = $upload_result['filename']; // Store only filename, not full path
                } else {
                    $message = $upload_result['message'];
                    $message_type = 'error';
                }
            }
            
            if (empty($message)) {
                $stmt = $db->prepare("INSERT INTO services (title, description, image, icon, status) VALUES (?, ?, ?, ?, ?)");
                if ($stmt->execute([$title, $description, $image_path, $icon, $status])) {
                    $message = 'Service added successfully!';
                    $message_type = 'success';
                    $action = 'list';
                } else {
                    $message = 'Error adding service.';
                    $message_type = 'error';
                }
            }
        } elseif ($action == 'edit' && $service_id) {
            // Get existing service data
            $stmt = $db->prepare("SELECT image FROM services WHERE id = ?");
            $stmt->execute([$service_id]);
            $existing_service = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $image_path = $existing_service['image'];
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $upload_result = uploadImage($_FILES['image'], SERVICE_UPLOAD_DIR);
                if ($upload_result['success']) {
                    // Delete old image - check if it's a filename or full path
                    if ($existing_service['image']) {
                        if (strpos($existing_service['image'], SERVICE_UPLOAD_DIR) === 0) {
                            // Full path format
                            $old_image_path = $existing_service['image'];
                        } else if (strpos($existing_service['image'], 'images/') === 0) {
                            // Old images/ format
                            $old_image_path = $existing_service['image'];
                        } else {
                            // Just filename
                            $old_image_path = SERVICE_UPLOAD_DIR . $existing_service['image'];
                        }
                        
                        if (file_exists($old_image_path)) {
                            deleteImage($old_image_path);
                        }
                    }
                    $image_path = $upload_result['filename']; // Store only filename, not full path
                } else {
                    $message = $upload_result['message'];
                    $message_type = 'error';
                }
            }
            
            if (empty($message)) {
                $stmt = $db->prepare("UPDATE services SET title = ?, description = ?, image = ?, icon = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
                if ($stmt->execute([$title, $description, $image_path, $icon, $status, $service_id])) {
                    $message = 'Service updated successfully!';
                    $message_type = 'success';
                    $action = 'list';
                } else {
                    $message = 'Error updating service.';
                    $message_type = 'error';
                }
            }
        }
    }
}

// Handle delete action
if ($action == 'delete' && $service_id) {
    // Get service data for image deletion
    $stmt = $db->prepare("SELECT image FROM services WHERE id = ?");
    $stmt->execute([$service_id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $stmt = $db->prepare("DELETE FROM services WHERE id = ?");
    if ($stmt->execute([$service_id])) {
        // Delete image file - handle different path formats
        if ($service['image']) {
            if (strpos($service['image'], SERVICE_UPLOAD_DIR) === 0) {
                // Full path format
                $delete_image_path = $service['image'];
            } else if (strpos($service['image'], 'images/') === 0) {
                // Old images/ format
                $delete_image_path = $service['image'];
            } else {
                // Just filename
                $delete_image_path = SERVICE_UPLOAD_DIR . $service['image'];
            }
            
            if (file_exists($delete_image_path)) {
                deleteImage($delete_image_path);
            }
        }
        $message = 'Service deleted successfully!';
        $message_type = 'success';
    } else {
        $message = 'Error deleting service.';
        $message_type = 'error';
    }
    $action = 'list';
}

// Get all services for listing
if ($action == 'list') {
    $stmt = $db->prepare("SELECT * FROM services ORDER BY created_at DESC");
    $stmt->execute();
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get service data for editing
if ($action == 'edit' && $service_id) {
    $stmt = $db->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$service_id]);
    $service = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$service) {
        $action = 'list';
        $message = 'Service not found.';
        $message_type = 'error';
    }
}

include 'includes/header.php';
?>

<?php if ($message): ?>
<div class="alert alert-<?php echo $message_type == 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
    <?php echo $message; ?>
    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<?php endif; ?>

<?php if ($action == 'list'): ?>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Services List</h5>
                <a href="services.php?action=add" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Service
                </a>
            </div>
            <div class="card-body">
                <?php if (!empty($services)): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Icon</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($services as $service): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($service['image'])): ?>
                                        <?php 
                                        // Handle both old format (images/service/1.jpg) and new upload format (filename.jpg)
                                        if (strpos($service['image'], 'images/') === 0) {
                                            // Old format with images/ prefix
                                            $admin_image_path = '../' . $service['image'];
                                            $check_image_path = $service['image'];
                                        } else if (strpos($service['image'], SERVICE_UPLOAD_DIR) === 0) {
                                            // Full path format - convert to relative
                                            $filename = basename($service['image']);
                                            $admin_image_path = '../' . SERVICE_UPLOAD_URL . $filename;
                                            $check_image_path = $service['image'];
                                        } else {
                                            // Just filename format
                                            $admin_image_path = '../' . SERVICE_UPLOAD_URL . $service['image'];
                                            $check_image_path = SERVICE_UPLOAD_DIR . $service['image'];
                                        }
                                        ?>
                                        <?php if (file_exists($check_image_path)): ?>
                                    <img src="<?php echo $admin_image_path; ?>" alt="Service Image" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;" title="<?php echo htmlspecialchars($service['image']); ?>">
                                        <?php else: ?>
                                    <div style="width: 50px; height: 50px; background: #f8f9fa; border-radius: 5px; display: flex; align-items: center; justify-content: center;" title="Image not found: <?php echo htmlspecialchars($service['image']); ?>">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                    <div style="width: 50px; height: 50px; background: #f8f9fa; border-radius: 5px; display: flex; align-items: center; justify-content: center;" title="No image">
                                        <i class="fas fa-image text-muted"></i>
                                    </div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($service['title']); ?></td>
                                <td><?php echo htmlspecialchars(substr($service['description'], 0, 100)); ?><?php echo strlen($service['description']) > 100 ? '...' : ''; ?></td>
                                <td><i class="<?php echo $service['icon']; ?>"></i> <?php echo $service['icon']; ?></td>
                                <td>
                                    <span class="badge badge-<?php echo $service['status'] ? 'success' : 'secondary'; ?>">
                                        <?php echo $service['status'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($service['created_at'])); ?></td>
                                <td>
                                    <a href="services.php?action=edit&id=<?php echo $service['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="services.php?action=delete&id=<?php echo $service['id']; ?>" class="btn btn-sm btn-danger btn-delete">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-4">
                    <i class="fas fa-tools fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No services found. <a href="services.php?action=add">Add your first service</a></p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php elseif ($action == 'add' || $action == 'edit'): ?>
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><?php echo $action == 'add' ? 'Add New Service' : 'Edit Service'; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title">Service Title *</label>
                        <input type="text" name="title" id="title" class="form-control" required value="<?php echo isset($service) ? htmlspecialchars($service['title']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description *</label>
                        <textarea name="description" id="description" class="form-control" rows="4" required><?php echo isset($service) ? htmlspecialchars($service['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="icon">Icon Class</label>
                        <input type="text" name="icon" id="icon" class="form-control" placeholder="e.g., flaticon-marble" value="<?php echo isset($service) ? htmlspecialchars($service['icon']) : ''; ?>">
                        <small class="form-text text-muted">Use Flaticon or FontAwesome classes. Example: flaticon-marble, fas fa-home</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Service Image</label>
                        <input type="file" name="image" id="image" class="form-control-file" accept="image/*" data-preview="image-preview">
                        <?php if (isset($service) && !empty($service['image'])): ?>
                            <?php 
                            // Handle both old format and new format for edit form preview
                            if (strpos($service['image'], 'images/') === 0) {
                                // Old format with images/ prefix
                                $edit_image_path = '../' . $service['image'];
                                $edit_check_path = $service['image'];
                            } else if (strpos($service['image'], SERVICE_UPLOAD_DIR) === 0) {
                                // Full path format - convert to relative
                                $filename = basename($service['image']);
                                $edit_image_path = '../' . SERVICE_UPLOAD_URL . $filename;
                                $edit_check_path = $service['image'];
                            } else {
                                // Just filename format
                                $edit_image_path = '../' . SERVICE_UPLOAD_URL . $service['image'];
                                $edit_check_path = SERVICE_UPLOAD_DIR . $service['image'];
                            }
                            ?>
                            <?php if (file_exists($edit_check_path)): ?>
                        <div class="mt-2">
                            <p>Current Image:</p>
                            <img src="<?php echo $edit_image_path; ?>" alt="Current Image" style="max-width: 200px; height: auto; border-radius: 5px;">
                        </div>
                            <?php else: ?>
                        <div class="mt-2">
                            <p class="text-warning">Current Image: <?php echo htmlspecialchars($service['image']); ?> (File not found)</p>
                        </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        <img id="image-preview" src="#" alt="Preview" style="max-width: 200px; height: auto; margin-top: 10px; display: none; border-radius: 5px;">
                    </div>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" name="status" id="status" class="form-check-input" <?php echo (!isset($service) || $service['status']) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="status">Active</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> <?php echo $action == 'add' ? 'Add Service' : 'Update Service'; ?>
                        </button>
                        <a href="services.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to List
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Icon Preview</h6>
            </div>
            <div class="card-body text-center">
                <div id="icon-preview" style="font-size: 48px; color: #e6af5d;">
                    <i class="fas fa-tools"></i>
                </div>
                <p class="mt-2 text-muted">Icon will appear here</p>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">Common Icons</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4 mb-2">
                        <i class="flaticon-marble" style="font-size: 24px;"></i>
                        <small class="d-block">flaticon-marble</small>
                    </div>
                    <div class="col-4 mb-2">
                        <i class="fas fa-tools" style="font-size: 24px;"></i>
                        <small class="d-block">fas fa-tools</small>
                    </div>
                    <div class="col-4 mb-2">
                        <i class="fas fa-home" style="font-size: 24px;"></i>
                        <small class="d-block">fas fa-home</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Icon preview functionality
$('#icon').on('input', function() {
    var iconClass = $(this).val();
    if (iconClass) {
        $('#icon-preview').html('<i class="' + iconClass + '"></i>');
    } else {
        $('#icon-preview').html('<i class="fas fa-tools"></i>');
    }
});

// Initialize icon preview on page load
$(document).ready(function() {
    var currentIcon = $('#icon').val();
    if (currentIcon) {
        $('#icon-preview').html('<i class="' + currentIcon + '"></i>');
    }
});
</script>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>
