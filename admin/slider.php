<?php 
require_once '../config/config.php';
requireLogin();

$current_page = 'slider';
$page_title = 'Manage Slider';

$action = $_GET['action'] ?? 'list';
$slider_id = $_GET['id'] ?? 0;
$message = '';
$message_type = '';

// Handle form submissions
if ($_POST) {
    $title = sanitize($_POST['title'] ?? '');
    $subtitle = sanitize($_POST['subtitle'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $button_text = sanitize($_POST['button_text'] ?? '');
    $button_link = sanitize($_POST['button_link'] ?? '');
    $text_position = sanitize($_POST['text_position'] ?? 'center');
    $overlay_opacity = floatval($_POST['overlay_opacity'] ?? 0.7);
    $sort_order = intval($_POST['sort_order'] ?? 0);
    $status = isset($_POST['status']) ? 1 : 0;
    
    if (empty($title)) {
        $message = 'Please enter a title.';
        $message_type = 'error';
    } else {
        if ($action == 'add') {
            // Handle background image upload
            $background_image = '';
            if (isset($_FILES['background_image']) && $_FILES['background_image']['error'] == 0) {
                $upload_result = uploadImage($_FILES['background_image'], SLIDER_UPLOAD_DIR);
                if ($upload_result['success']) {
                    $background_image = $upload_result['filename']; // Store only filename, not full path
                } else {
                    $message = $upload_result['message'];
                    $message_type = 'error';
                }
            }
            
            // Handle background video upload
            $background_video = '';
            if (isset($_FILES['background_video']) && $_FILES['background_video']['error'] == 0) {
                $allowed_video_types = ['video/mp4', 'video/webm', 'video/ogg'];
                if (in_array($_FILES['background_video']['type'], $allowed_video_types)) {
                    $video_extension = pathinfo($_FILES['background_video']['name'], PATHINFO_EXTENSION);
                    $video_filename = uniqid() . '.' . $video_extension;
                    $video_filepath = SLIDER_UPLOAD_DIR . $video_filename;
                    
                    if (move_uploaded_file($_FILES['background_video']['tmp_name'], $video_filepath)) {
                        $background_video = $video_filename; // Store only filename, not full path
                    } else {
                        $message = 'Failed to upload video file.';
                        $message_type = 'error';
                    }
                } else {
                    $message = 'Invalid video format. Please use MP4, WebM, or OGG.';
                    $message_type = 'error';
                }
            }
            
            if (empty($message)) {
                $stmt = $db->prepare("INSERT INTO slider (title, subtitle, description, button_text, button_link, background_image, background_video, text_position, overlay_opacity, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                if ($stmt->execute([$title, $subtitle, $description, $button_text, $button_link, $background_image, $background_video, $text_position, $overlay_opacity, $sort_order, $status])) {
                    $message = 'Slide added successfully!';
                    $message_type = 'success';
                    $action = 'list';
                } else {
                    $message = 'Error adding slide.';
                    $message_type = 'error';
                }
            }
        } elseif ($action == 'edit' && $slider_id) {
            // Get existing slide data
            $stmt = $db->prepare("SELECT background_image, background_video FROM slider WHERE id = ?");
            $stmt->execute([$slider_id]);
            $existing_slide = $stmt->fetch(PDO::FETCH_ASSOC);
            
            $background_image = $existing_slide['background_image'];
            $background_video = $existing_slide['background_video'];
            
            // Handle background image upload
            if (isset($_FILES['background_image']) && $_FILES['background_image']['error'] == 0) {
                $upload_result = uploadImage($_FILES['background_image'], SLIDER_UPLOAD_DIR);
                if ($upload_result['success']) {
                    // Delete old image - check if it's a filename or full path
                    if ($existing_slide['background_image']) {
                        $old_image_path = (strpos($existing_slide['background_image'], '/') !== false || strpos($existing_slide['background_image'], '\\') !== false) 
                            ? $existing_slide['background_image'] 
                            : SLIDER_UPLOAD_DIR . $existing_slide['background_image'];
                        if (file_exists($old_image_path)) {
                            deleteImage($old_image_path);
                        }
                    }
                    $background_image = $upload_result['filename']; // Store only filename, not full path
                } else {
                    $message = $upload_result['message'];
                    $message_type = 'error';
                }
            }
            
            // Handle background video upload
            if (isset($_FILES['background_video']) && $_FILES['background_video']['error'] == 0) {
                $allowed_video_types = ['video/mp4', 'video/webm', 'video/ogg'];
                if (in_array($_FILES['background_video']['type'], $allowed_video_types)) {
                    $video_extension = pathinfo($_FILES['background_video']['name'], PATHINFO_EXTENSION);
                    $video_filename = uniqid() . '.' . $video_extension;
                    $video_filepath = SLIDER_UPLOAD_DIR . $video_filename;
                    
                    if (move_uploaded_file($_FILES['background_video']['tmp_name'], $video_filepath)) {
                        // Delete old video - check if it's a filename or full path
                        if ($existing_slide['background_video']) {
                            $old_video_path = (strpos($existing_slide['background_video'], '/') !== false || strpos($existing_slide['background_video'], '\\') !== false) 
                                ? $existing_slide['background_video'] 
                                : SLIDER_UPLOAD_DIR . $existing_slide['background_video'];
                            if (file_exists($old_video_path)) {
                                unlink($old_video_path);
                            }
                        }
                        $background_video = $video_filename; // Store only filename, not full path
                    } else {
                        $message = 'Failed to upload video file.';
                        $message_type = 'error';
                    }
                } else {
                    $message = 'Invalid video format. Please use MP4, WebM, or OGG.';
                    $message_type = 'error';
                }
            }
            
            if (empty($message)) {
                $stmt = $db->prepare("UPDATE slider SET title = ?, subtitle = ?, description = ?, button_text = ?, button_link = ?, background_image = ?, background_video = ?, text_position = ?, overlay_opacity = ?, sort_order = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
                if ($stmt->execute([$title, $subtitle, $description, $button_text, $button_link, $background_image, $background_video, $text_position, $overlay_opacity, $sort_order, $status, $slider_id])) {
                    $message = 'Slide updated successfully!';
                    $message_type = 'success';
                    $action = 'list';
                } else {
                    $message = 'Error updating slide.';
                    $message_type = 'error';
                }
            }
        }
    }
}

// Handle delete action
if ($action == 'delete' && $slider_id) {
    // Get slide data for file deletion
    $stmt = $db->prepare("SELECT background_image, background_video FROM slider WHERE id = ?");
    $stmt->execute([$slider_id]);
    $slide = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $stmt = $db->prepare("DELETE FROM slider WHERE id = ?");
    if ($stmt->execute([$slider_id])) {
        // Delete image and video files
        if ($slide['background_image'] && file_exists($slide['background_image'])) {
            deleteImage($slide['background_image']);
        }
        if ($slide['background_video'] && file_exists($slide['background_video'])) {
            unlink($slide['background_video']);
        }
        $message = 'Slide deleted successfully!';
        $message_type = 'success';
    } else {
        $message = 'Error deleting slide.';
        $message_type = 'error';
    }
    $action = 'list';
}

// Get all slides for listing
if ($action == 'list') {
    $stmt = $db->prepare("SELECT * FROM slider ORDER BY sort_order ASC, created_at DESC");
    $stmt->execute();
    $slides = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get slide data for editing
if ($action == 'edit' && $slider_id) {
    $stmt = $db->prepare("SELECT * FROM slider WHERE id = ?");
    $stmt->execute([$slider_id]);
    $slide = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$slide) {
        $action = 'list';
        $message = 'Slide not found.';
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
                <h5 class="mb-0">Slider Management</h5>
                <a href="slider.php?action=add" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Slide
                </a>
            </div>
            <div class="card-body">
                <?php if (!empty($slides)): ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Preview</th>
                                <th>Title</th>
                                <th>Subtitle</th>
                                <th>Button</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($slides as $slide): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($slide['background_image'])): ?>
                                        <?php 
                                        // Simplified path handling - try both formats
                                        $filename = $slide['background_image'];
                                        
                                        // If it contains 'images/', it's old format, use as-is with ../ prefix
                                        if (strpos($filename, 'images/') === 0) {
                                            $web_path = '../' . $filename;
                                            $file_path = $filename;
                                        } else {
                                            // New format: just filename, construct full paths
                                            $web_path = '../uploads/slider/' . $filename;
                                            $file_path = SLIDER_UPLOAD_DIR . $filename;
                                        }
                                        
                                        $file_exists = file_exists($file_path);
                                        ?>
                                        
                                        <?php if ($file_exists): ?>
                                            <img src="<?php echo $web_path; ?>" alt="Slide Preview" 
                                                 style="width: 80px; height: 50px; object-fit: cover; border-radius: 5px;" 
                                                 title="<?php echo $filename; ?> (Found)">
                                        <?php else: ?>
                                            <div style="width: 80px; height: 50px; background: #f8f9fa; border-radius: 5px; display: flex; align-items: center; justify-content: center;" 
                                                 title="<?php echo $filename; ?> (Not Found at: <?php echo $file_path; ?>)">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    <?php elseif (!empty($slide['background_video'])): ?>
                                        <?php 
                                        $video_filename = $slide['background_video'];
                                        $video_path = strpos($video_filename, 'images/') === 0 ? $video_filename : SLIDER_UPLOAD_DIR . $video_filename;
                                        ?>
                                        <?php if (file_exists($video_path)): ?>
                                            <div style="width: 80px; height: 50px; background: #333; border-radius: 5px; display: flex; align-items: center; justify-content: center;" title="Video: <?php echo $video_filename; ?>">
                                                <i class="fas fa-play text-white"></i>
                                            </div>
                                        <?php else: ?>
                                            <div style="width: 80px; height: 50px; background: #f8f9fa; border-radius: 5px; display: flex; align-items: center; justify-content: center;" title="Video not found: <?php echo $video_filename; ?>">
                                                <i class="fas fa-video text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <div style="width: 80px; height: 50px; background: #f8f9fa; border-radius: 5px; display: flex; align-items: center; justify-content: center;" title="No media">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($slide['title']); ?></strong>
                                    <?php if ($slide['description']): ?>
                                    <br><small class="text-muted"><?php echo htmlspecialchars(substr($slide['description'], 0, 50)) . '...'; ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($slide['subtitle']); ?></td>
                                <td>
                                    <?php if ($slide['button_text']): ?>
                                    <span class="badge badge-info"><?php echo htmlspecialchars($slide['button_text']); ?></span>
                                    <?php else: ?>
                                    <span class="text-muted">No Button</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge badge-secondary"><?php echo $slide['sort_order']; ?></span>
                                </td>
                                <td>
                                    <span class="badge badge-<?php echo $slide['status'] ? 'success' : 'secondary'; ?>">
                                        <?php echo $slide['status'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="slider.php?action=edit&id=<?php echo $slide['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="slider.php?action=delete&id=<?php echo $slide['id']; ?>" class="btn btn-sm btn-danger btn-delete">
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
                    <i class="fas fa-sliders-h fa-3x text-muted mb-3"></i>
                    <p class="text-muted">No slides found. <a href="slider.php?action=add">Add your first slide</a></p>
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
                <h5 class="mb-0"><?php echo $action == 'add' ? 'Add New Slide' : 'Edit Slide'; ?></h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label for="title">Main Title *</label>
                                <input type="text" name="title" id="title" class="form-control" required value="<?php echo isset($slide) ? htmlspecialchars($slide['title']) : ''; ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="sort_order">Sort Order</label>
                                <input type="number" name="sort_order" id="sort_order" class="form-control" value="<?php echo isset($slide) ? $slide['sort_order'] : '0'; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="subtitle">Subtitle</label>
                        <input type="text" name="subtitle" id="subtitle" class="form-control" value="<?php echo isset($slide) ? htmlspecialchars($slide['subtitle']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" class="form-control" rows="3"><?php echo isset($slide) ? htmlspecialchars($slide['description']) : ''; ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="button_text">Button Text</label>
                                <input type="text" name="button_text" id="button_text" class="form-control" value="<?php echo isset($slide) ? htmlspecialchars($slide['button_text']) : ''; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="button_link">Button Link</label>
                                <input type="text" name="button_link" id="button_link" class="form-control" placeholder="e.g., contact.php" value="<?php echo isset($slide) ? htmlspecialchars($slide['button_link']) : ''; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="background_image">Background Image</label>
                        <input type="file" name="background_image" id="background_image" class="form-control-file" accept="image/*" data-preview="image-preview">
                        <?php if (isset($slide) && !empty($slide['background_image'])): ?>
                            <?php 
                            // Simplified path handling for edit form preview
                            $filename = $slide['background_image'];
                            
                            if (strpos($filename, 'images/') === 0) {
                                // Old format with images/ prefix
                                $preview_web_path = '../' . $filename;
                                $preview_file_path = $filename;
                            } else {
                                // New format: just filename
                                $preview_web_path = '../uploads/slider/' . $filename;
                                $preview_file_path = SLIDER_UPLOAD_DIR . $filename;
                            }
                            ?>
                            <?php if (file_exists($preview_file_path)): ?>
                        <div class="mt-2">
                            <p>Current Image:</p>
                            <img src="<?php echo $preview_web_path; ?>" alt="Current Image" style="max-width: 300px; height: auto; border-radius: 5px;">
                        </div>
                            <?php else: ?>
                        <div class="mt-2">
                            <p class="text-warning">Current Image: <?php echo htmlspecialchars($filename); ?> (File not found)</p>
                        </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        <img id="image-preview" src="#" alt="Preview" style="max-width: 300px; height: auto; margin-top: 10px; display: none; border-radius: 5px;">
                    </div>
                    
                    <div class="form-group">
                        <label for="background_video">Background Video (Optional)</label>
                        <input type="file" name="background_video" id="background_video" class="form-control-file" accept="video/*">
                        <?php if (isset($slide) && $slide['background_video']): ?>
                            <?php 
                            // Handle both new filename-only format and old full-path format for video
                            if (strpos($slide['background_video'], 'images/') === 0) {
                                // Old format with images/ prefix (unlikely for video, but consistency)
                                $check_video_path = $slide['background_video'];
                                $video_filename = basename($slide['background_video']);
                            } else {
                                // New format with filename only
                                $check_video_path = SLIDER_UPLOAD_DIR . $slide['background_video'];
                                $video_filename = $slide['background_video'];
                            }
                            ?>
                            <?php if (file_exists($check_video_path)): ?>
                        <div class="mt-2">
                            <p>Current Video: <?php echo $video_filename; ?></p>
                        </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        <small class="form-text text-muted">Supported formats: MP4, WebM, OGG. Video will overlay the background image.</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="text_position">Text Position</label>
                                <select name="text_position" id="text_position" class="form-control">
                                    <option value="center" <?php echo (isset($slide) && $slide['text_position'] == 'center') ? 'selected' : ''; ?>>Center</option>
                                    <option value="left" <?php echo (isset($slide) && $slide['text_position'] == 'left') ? 'selected' : ''; ?>>Left</option>
                                    <option value="right" <?php echo (isset($slide) && $slide['text_position'] == 'right') ? 'selected' : ''; ?>>Right</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="overlay_opacity">Overlay Opacity</label>
                                <input type="range" name="overlay_opacity" id="overlay_opacity" class="form-control-range" min="0" max="1" step="0.1" value="<?php echo isset($slide) ? $slide['overlay_opacity'] : '0.7'; ?>">
                                <small class="form-text text-muted">Dark overlay opacity: <span id="opacity-value"><?php echo isset($slide) ? $slide['overlay_opacity'] : '0.7'; ?></span></small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="form-check">
                            <input type="checkbox" name="status" id="status" class="form-check-input" <?php echo (!isset($slide) || $slide['status']) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="status">Active</label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> <?php echo $action == 'add' ? 'Add Slide' : 'Update Slide'; ?>
                        </button>
                        <a href="slider.php" class="btn btn-secondary">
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
                <h6 class="mb-0">Tips</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled small">
                    <li><i class="fas fa-lightbulb text-warning"></i> Use high-resolution images (1920x1080px recommended)</li>
                    <li><i class="fas fa-lightbulb text-warning"></i> Keep video files small for faster loading</li>
                    <li><i class="fas fa-lightbulb text-warning"></i> Use overlay opacity to ensure text readability</li>
                    <li><i class="fas fa-lightbulb text-warning"></i> Sort order determines slide sequence (lower numbers first)</li>
                    <li><i class="fas fa-lightbulb text-warning"></i> Button links can be relative (contact.php) or absolute URLs</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
// Opacity range slider
$('#overlay_opacity').on('input', function() {
    $('#opacity-value').text($(this).val());
});
</script>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>
