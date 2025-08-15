<?php 
require_once '../config/config.php';
requireLogin();

$current_page = 'gallery';
$page_title = 'Manage Gallery';

$action = $_GET['action'] ?? 'list';
$gallery_id = $_GET['id'] ?? 0;
$message = '';
$message_type = '';

// Handle form submissions
if ($_POST) {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $category = sanitize($_POST['category'] ?? '');
    $status = isset($_POST['status']) ? 1 : 0;
    
    if (empty($title)) {
        $message = 'Please enter a title.';
        $message_type = 'error';
    } else {
        if ($action == 'add') {
            // Handle image upload
            $image_path = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $upload_result = uploadImage($_FILES['image'], GALLERY_UPLOAD_DIR);
                if ($upload_result['success']) {
                    $image_path = GALLERY_UPLOAD_DIR . $upload_result['filename'];
                } else {
                    $message = $upload_result['message'];
                    $message_type = 'error';
                }
            } else {
                $message = 'Please select an image.';
                $message_type = 'error';
            }
            
            if (empty($message)) {
                $stmt = $db->prepare("INSERT INTO gallery (title, description, image, category, status) VALUES (?, ?, ?, ?, ?)");
                if ($stmt->execute([$title, $description, $image_path, $category, $status])) {
                    $message = 'Gallery item added successfully!';
                    $message_type = 'success';
                    $action = 'list';
                } else {
                    $message = 'Error adding gallery item.';
                    $message_type = 'error';
                }
            }
        } elseif ($action == 'edit' && $gallery_id) {
            // Get existing gallery data
            $stmt = $db->prepare("SELECT image FROM gallery WHERE id = ?");
            $stmt->execute([$gallery_id]);
            $existing_item = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $image_path = $existing_item['image'];
            
            // Handle image upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $upload_result = uploadImage($_FILES['image'], GALLERY_UPLOAD_DIR);
                if ($upload_result['success']) {
                    // Delete old image
                    if ($existing_item['image']) {
                        // Handle different path formats for deletion
                        if (strpos($existing_item['image'], GALLERY_UPLOAD_DIR) === 0 && file_exists($existing_item['image'])) {
                            // Full path format
                            deleteImage($existing_item['image']);
                        } else if (file_exists(GALLERY_UPLOAD_DIR . $existing_item['image'])) {
                            // Filename only format
                            deleteImage(GALLERY_UPLOAD_DIR . $existing_item['image']);
                        } else if (file_exists($existing_item['image'])) {
                            // Old format
                            deleteImage($existing_item['image']);
                        }
                    }
                    $image_path = GALLERY_UPLOAD_DIR . $upload_result['filename'];
                } else {
                    $message = $upload_result['message'];
                    $message_type = 'error';
                }
            }
            
            if (empty($message)) {
                $stmt = $db->prepare("UPDATE gallery SET title = ?, description = ?, image = ?, category = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
                if ($stmt->execute([$title, $description, $image_path, $category, $status, $gallery_id])) {
                    $message = 'Gallery item updated successfully!';
                    $message_type = 'success';
                    $action = 'list';
                } else {
                    $message = 'Error updating gallery item.';
                    $message_type = 'error';
                }
            }
        }
    }
}

// Handle delete action
if ($action == 'delete' && $gallery_id) {
    // Get gallery data for image deletion
    $stmt = $db->prepare("SELECT image FROM gallery WHERE id = ?");
    $stmt->execute([$gallery_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $stmt = $db->prepare("DELETE FROM gallery WHERE id = ?");
    if ($stmt->execute([$gallery_id])) {
        // Delete image file - handle different path formats
        if ($item['image']) {
            if (strpos($item['image'], GALLERY_UPLOAD_DIR) === 0 && file_exists($item['image'])) {
                // Full path format
                deleteImage($item['image']);
            } else if (file_exists(GALLERY_UPLOAD_DIR . $item['image'])) {
                // Filename only format
                deleteImage(GALLERY_UPLOAD_DIR . $item['image']);
            } else if (file_exists($item['image'])) {
                // Old format
                deleteImage($item['image']);
            }
        }
        $message = 'Gallery item deleted successfully!';
        $message_type = 'success';
    } else {
        $message = 'Error deleting gallery item.';
        $message_type = 'error';
    }
    $action = 'list';
}

// Get all gallery items for listing
if ($action == 'list') {
    $stmt = $db->prepare("SELECT * FROM gallery ORDER BY created_at DESC");
    $stmt->execute();
    $gallery_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get gallery item data for editing
if ($action == 'edit' && $gallery_id) {
    $stmt = $db->prepare("SELECT * FROM gallery WHERE id = ?");
    $stmt->execute([$gallery_id]);
    $gallery_item = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$gallery_item) {
        $action = 'list';
        $message = 'Gallery item not found.';
        $message_type = 'error';
    }
}

// Get existing categories for dropdown
$stmt = $db->prepare("SELECT DISTINCT category FROM gallery WHERE category IS NOT NULL AND category != '' ORDER BY category");
$stmt->execute();
$existing_categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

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
                <h5 class="mb-0">Gallery Items</h5>
                <a href="gallery.php?action=add" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Item
                </a>
            </div>
            <div class="card-body">
                <?php if (!empty($gallery_items)): ?>
                <div class="row">
                    <?php foreach($gallery_items as $item): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card">
                            <div class="card-img-wrapper" style="height: 200px; overflow: hidden;">
                                <?php 
                                // Handle different image path formats
                                $gallery_image = '';
                                $gallery_image_exists = false;
                                
                                if (!empty($item['image'])) {
                                    if (strpos($item['image'], 'images/') === 0) {
                                        // Old format - use as is
                                        $gallery_image = '../' . $item['image'];
                                        $gallery_image_exists = file_exists($item['image']);
                                    } else if (strpos($item['image'], GALLERY_UPLOAD_DIR) === 0) {
                                        // Full path format - extract filename
                                        $filename = basename($item['image']);
                                        $gallery_image = '../' . GALLERY_UPLOAD_URL . $filename;
                                        $gallery_image_exists = file_exists($item['image']);
                                    } else {
                                        // New format - just filename
                                        $gallery_image = '../' . GALLERY_UPLOAD_URL . $item['image'];
                                        $gallery_image_exists = file_exists(GALLERY_UPLOAD_DIR . $item['image']);
                                    }
                                }
                                ?>
                                <?php if ($gallery_image && $gallery_image_exists): ?>
                                <img src="<?php echo $gallery_image; ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" class="card-img-top" style="width: 100%; height: 100%; object-fit: cover;" title="Path: <?php echo $item['image']; ?>">
                                <?php else: ?>
                                <div class="d-flex align-items-center justify-content-center h-100 bg-light" title="Image not found: <?php echo $item['image']; ?>">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <h6 class="card-title"><?php echo htmlspecialchars($item['title']); ?></h6>
                                <?php if ($item['category']): ?>
                                <span class="badge badge-secondary mb-2"><?php echo htmlspecialchars($item['category']); ?></span>
                                <?php endif; ?>
                                <span class="badge badge-<?php echo $item['status'] ? 'success' : 'secondary'; ?> mb-2">
                                    <?php echo $item['status'] ? 'Active' : 'Inactive'; ?>
                                </span>
                                <?php if ($item['description']): ?>
                                <p class="card-text small"><?php echo htmlspecialchars(substr($item['description'], 0, 80)); ?><?php echo strlen($item['description']) > 80 ? '...' : ''; ?></p>
                                <?php endif; ?>
                                <div class="btn-group btn-group-sm">
                                    <a href="gallery.php?action=edit&id=<?php echo $item['id']; ?>" class="btn btn-outline-primary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="gallery.php?action=delete&id=<?php echo $item['id']; ?>" class="btn btn-outline-danger btn-delete">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </div>
                            <div class="card-footer text-muted small">
                                Added: <?php echo date('M d, Y', strtotime($item['created_at'])); ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-images fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No gallery items found. <a href="gallery.php?action=add">Add your first gallery item</a></p>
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
                <h5 class="mb-0"><?php echo $action == 'add' ? 'Add New Gallery Item' : 'Edit Gallery Item'; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title">Title *</label>
                        <input type="text" name="title" id="title" class="form-control" required value="<?php echo isset($gallery_item) ? htmlspecialchars($gallery_item['title']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="3"><?php echo isset($gallery_item) ? htmlspecialchars($gallery_item['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Category</label>
                        <div class="input-group">
                            <input type="text" name="category" id="category" class="form-control" list="category-list" value="<?php echo isset($gallery_item) ? htmlspecialchars($gallery_item['category']) : ''; ?>">
                            <datalist id="category-list">
                                <?php foreach($existing_categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>">
                                <?php endforeach; ?>
                            </datalist>
                        </div>
                        <small class="form-text text-muted">Choose from existing categories or create a new one</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Image *</label>
                        <input type="file" name="image" id="image" class="form-control-file" accept="image/*" data-preview="image-preview" <?php echo $action == 'add' ? 'required' : ''; ?>>
                        <?php if (isset($gallery_item) && !empty($gallery_item['image'])): ?>
                        <?php
                        // Handle different image path formats for edit preview
                        $preview_image = '';
                        $preview_exists = false;
                        
                        if (strpos($gallery_item['image'], 'images/') === 0) {
                            // Old format
                            $preview_image = '../' . $gallery_item['image'];
                            $preview_exists = file_exists($gallery_item['image']);
                        } else if (strpos($gallery_item['image'], GALLERY_UPLOAD_DIR) === 0) {
                            // Full path format
                            $filename = basename($gallery_item['image']);
                            $preview_image = '../' . GALLERY_UPLOAD_URL . $filename;
                            $preview_exists = file_exists($gallery_item['image']);
                        } else {
                            // Filename only
                            $preview_image = '../' . GALLERY_UPLOAD_URL . $gallery_item['image'];
                            $preview_exists = file_exists(GALLERY_UPLOAD_DIR . $gallery_item['image']);
                        }
                        ?>
                        <?php if ($preview_exists): ?>
                        <div class="mt-2">
                            <p>Current Image:</p>
                            <img src="<?php echo $preview_image; ?>" alt="Current Image" style="max-width: 300px; height: auto; border-radius: 5px;" title="DB Path: <?php echo $gallery_item['image']; ?>">
                        </div>
                        <?php else: ?>
                        <div class="mt-2">
                            <p class="text-warning">Current Image: File not found</p>
                            <p class="small text-muted">DB Path: <?php echo htmlspecialchars($gallery_item['image']); ?></p>
                        </div>
                        <?php endif; ?>
                        <?php endif; ?>
                        <img id="image-preview" src="#" alt="Preview" style="max-width: 300px; height: auto; margin-top: 10px; display: none; border-radius: 5px;">
                    </div>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" name="status" id="status" class="form-check-input" <?php echo (!isset($gallery_item) || $gallery_item['status']) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="status">Active</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> <?php echo $action == 'add' ? 'Add Item' : 'Update Item'; ?>
                        </button>
                        <a href="gallery.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Gallery
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Categories</h6>
            </div>
            <div class="card-body">
                <?php if (!empty($existing_categories)): ?>
                <div class="d-flex flex-wrap">
                    <?php foreach($existing_categories as $cat): ?>
                    <span class="badge badge-secondary mr-1 mb-1 category-badge" data-category="<?php echo htmlspecialchars($cat); ?>" style="cursor: pointer;"><?php echo htmlspecialchars($cat); ?></span>
                    <?php endforeach; ?>
                </div>
                <small class="text-muted">Click on a category to select it</small>
                <?php else: ?>
                <p class="text-muted">No existing categories</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0">Tips</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled small">
                    <li><i class="fas fa-lightbulb text-warning"></i> Use high-quality images (recommended: 800x600px or higher)</li>
                    <li><i class="fas fa-lightbulb text-warning"></i> Supported formats: JPG, PNG, GIF, WebP</li>
                    <li><i class="fas fa-lightbulb text-warning"></i> Maximum file size: 5MB</li>
                    <li><i class="fas fa-lightbulb text-warning"></i> Use descriptive titles for better SEO</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
// Category selection functionality
$('.category-badge').click(function() {
    var category = $(this).data('category');
    $('#category').val(category);
});
</script>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>
