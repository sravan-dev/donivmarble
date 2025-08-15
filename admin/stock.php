<?php
require_once '../config/config.php';

// // Check if user is logged in
// if (!isset($_SESSION['admin_logged_in'])) {
//     header('Location: login.php');
//     exit;
// }

$message = '';
$message_type = '';

// Handle form submission for adding/editing stock
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add' || $_POST['action'] == 'edit') {
        // Get form data
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $name = sanitize($_POST['name'] ?? '');
        $category = sanitize($_POST['category'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $origin = sanitize($_POST['origin'] ?? '');
        $thickness = sanitize($_POST['thickness'] ?? '');
        $finish = sanitize($_POST['finish'] ?? '');
        $in_stock = isset($_POST['in_stock']) ? 1 : 0;
        $featured = isset($_POST['featured']) ? 1 : 0;
        
        // Handle image upload if provided
        $image = '';
        if (!empty($_FILES['image']['name'])) {
            $upload_dir = '../uploads/stock/';
            
            // Create directory if it doesn't exist
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $file_name = time() . '_' . basename($_FILES['image']['name']);
            $upload_path = $upload_dir . $file_name;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = 'uploads/stock/' . $file_name;
            } else {
                $message = 'Error uploading image.';
                $message_type = 'error';
            }
        }
        
        // Add or update stock
        try {
            if ($_POST['action'] == 'add') {
                $stmt = $db->prepare("INSERT INTO stock (name, category, description, origin, thickness, finish, in_stock, featured, image) 
                                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $category, $description, $origin, $thickness, $finish, $in_stock, $featured, $image]);
                
                $message = 'Stock item added successfully.';
                $message_type = 'success';
            } else {
                // Edit existing stock
                if (!empty($image)) {
                    // If new image uploaded, update image as well
                    $stmt = $db->prepare("UPDATE stock SET name = ?, category = ?, description = ?, 
                                          origin = ?, thickness = ?, finish = ?, in_stock = ?, featured = ?, image = ? 
                                          WHERE id = ?");
                    $stmt->execute([$name, $category, $description, $origin, $thickness, $finish, $in_stock, $featured, $image, $id]);
                } else {
                    // Don't update the image if not provided
                    $stmt = $db->prepare("UPDATE stock SET name = ?, category = ?, description = ?, 
                                          origin = ?, thickness = ?, finish = ?, in_stock = ?, featured = ? 
                                          WHERE id = ?");
                    $stmt->execute([$name, $category, $description, $origin, $thickness, $finish, $in_stock, $featured, $id]);
                }
                
                $message = 'Stock item updated successfully.';
                $message_type = 'success';
            }
        } catch (PDOException $e) {
            $message = 'Database error: ' . $e->getMessage();
            $message_type = 'error';
        }
    } 
    // Handle delete action
    else if ($_POST['action'] == 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        
        try {
            // First get the image path to delete the file
            $stmt = $db->prepare("SELECT image FROM stock WHERE id = ?");
            $stmt->execute([$id]);
            $stock = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($stock && !empty($stock['image'])) {
                $image_path = '../' . $stock['image'];
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
            }
            
            // Now delete the stock record
            $stmt = $db->prepare("DELETE FROM stock WHERE id = ?");
            $stmt->execute([$id]);
            
            $message = 'Stock item deleted successfully.';
            $message_type = 'success';
        } catch (PDOException $e) {
            $message = 'Database error: ' . $e->getMessage();
            $message_type = 'error';
        }
    }
}

// Get stock item for editing if ID is provided
$edit_item = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $db->prepare("SELECT * FROM stock WHERE id = ?");
    $stmt->execute([$id]);
    $edit_item = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get all stock items
$stmt = $db->prepare("SELECT * FROM stock ORDER BY created_at DESC");
$stmt->execute();
$stocks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Include header
include 'includes/header.php';
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Stock Management</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Stock Management</li>
    </ol>
    
    <?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type == 'success' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <?php endif; ?>
    
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-cubes me-1"></i>
            <?php echo isset($edit_item) ? 'Edit Stock Item' : 'Add New Stock Item'; ?>
        </div>
        <div class="card-body">
            <form action="stock.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="<?php echo isset($edit_item) ? 'edit' : 'add'; ?>">
                <?php if (isset($edit_item)): ?>
                <input type="hidden" name="id" value="<?php echo $edit_item['id']; ?>">
                <?php endif; ?>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Name *</label>
                        <input type="text" class="form-control" id="name" name="name" required
                               value="<?php echo isset($edit_item) ? htmlspecialchars($edit_item['name']) : ''; ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="category" class="form-label">Category *</label>
                        <select class="form-control" id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="Marble" <?php echo (isset($edit_item) && $edit_item['category'] == 'Marble') ? 'selected' : ''; ?>>Marble</option>
                            <option value="Granite" <?php echo (isset($edit_item) && $edit_item['category'] == 'Granite') ? 'selected' : ''; ?>>Granite</option>
                            <option value="Quartz" <?php echo (isset($edit_item) && $edit_item['category'] == 'Quartz') ? 'selected' : ''; ?>>Quartz</option>
                            <option value="Limestone" <?php echo (isset($edit_item) && $edit_item['category'] == 'Limestone') ? 'selected' : ''; ?>>Limestone</option>
                            <option value="Other" <?php echo (isset($edit_item) && $edit_item['category'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-12">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?php echo isset($edit_item) ? htmlspecialchars($edit_item['description']) : ''; ?></textarea>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="origin" class="form-label">Origin</label>
                        <input type="text" class="form-control" id="origin" name="origin" 
                               value="<?php echo isset($edit_item) ? htmlspecialchars($edit_item['origin']) : ''; ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="thickness" class="form-label">Thickness</label>
                        <input type="text" class="form-control" id="thickness" name="thickness" 
                               value="<?php echo isset($edit_item) ? htmlspecialchars($edit_item['thickness']) : ''; ?>">
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="finish" class="form-label">Finish</label>
                        <input type="text" class="form-control" id="finish" name="finish" 
                               value="<?php echo isset($edit_item) ? htmlspecialchars($edit_item['finish']) : ''; ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <?php if (isset($edit_item) && !empty($edit_item['image'])): ?>
                        <small class="form-text text-muted">Leave blank to keep existing image.</small>
                        <div class="mt-2">
                            <img src="../<?php echo $edit_item['image']; ?>" alt="Current Image" class="img-thumbnail" style="max-height: 100px;">
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="in_stock" name="in_stock" value="1" 
                                  <?php echo (!isset($edit_item) || (isset($edit_item) && $edit_item['in_stock'])) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="in_stock">
                                In Stock
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="featured" name="featured" value="1"
                                  <?php echo (isset($edit_item) && $edit_item['featured']) ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="featured">
                                Featured Item
                            </label>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">
                        <?php echo isset($edit_item) ? 'Update Stock' : 'Add Stock'; ?>
                    </button>
                    <?php if (isset($edit_item)): ?>
                    <a href="stock.php" class="btn btn-secondary">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Stock Items
        </div>
        <div class="card-body">
            <table id="stockTable" class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Origin</th>
                        <th>Thickness</th>
                        <th>In Stock</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stocks as $stock): ?>
                    <tr>
                        <td><?php echo $stock['id']; ?></td>
                        <td>
                            <?php if (!empty($stock['image'])): ?>
                            <img src="../<?php echo $stock['image']; ?>" alt="<?php echo htmlspecialchars($stock['name']); ?>" 
                                 class="img-thumbnail" style="max-height: 50px;">
                            <?php else: ?>
                            <span class="text-muted">No image</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($stock['name']); ?></td>
                        <td><?php echo htmlspecialchars($stock['category']); ?></td>
                        <td><?php echo htmlspecialchars($stock['origin']); ?></td>
                        <td><?php echo htmlspecialchars($stock['thickness']); ?></td>
                        <td>
                            <span class="badge badge-<?php echo $stock['in_stock'] ? 'success' : 'danger'; ?>">
                                <?php echo $stock['in_stock'] ? 'Yes' : 'No'; ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-<?php echo $stock['featured'] ? 'primary' : 'secondary'; ?>">
                                <?php echo $stock['featured'] ? 'Yes' : 'No'; ?>
                            </span>
                        </td>
                        <td>
                            <a href="stock.php?edit=<?php echo $stock['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                            <form action="stock.php" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this item?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $stock['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize DataTable
        $('#stockTable').DataTable({
            responsive: true,
            order: [[0, 'desc']]
        });
    });
</script>

<?php include 'includes/footer.php'; ?>
