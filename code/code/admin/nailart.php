<?php
require 'db.php';
// Pagination setup
$records_per_page = 3;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = max(0, ($current_page - 1) * $records_per_page);

// Fetch total records count
$total_query = "SELECT COUNT(*) FROM tbl_nailart";
$total_res = mysqli_query($mysql, $total_query);
$total_row = mysqli_fetch_array($total_res);
$total_records = $total_row[0];
$total_pages = ceil($total_records / $records_per_page);

// Fetch services with pagination
$q = "SELECT * FROM tbl_nailart ORDER BY nailart_id ASC LIMIT $records_per_page OFFSET $offset";
$res = mysqli_query($mysql, $q) or die("Error in query");
$nor = mysqli_num_rows($res);
// Handle add service form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_nailart'])) {
    $name = mysqli_real_escape_string($mysql, $_POST['name']);
    $price = mysqli_real_escape_string($mysql, $_POST['price']);


    // Handle image upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/nailart/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_name = uniqid() . '_' . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $target_file;
        }
    }

    // Insert into database
    $query = "INSERT INTO tbl_nailart (name,  price,  pic) 
              VALUES ('$name',  '$price',  '$image_path')";
    mysqli_query($mysql, $query) or die("Error adding service: " . mysqli_error($mysql));

    // Redirect to refresh the page
    header("Location: nailart.php");
    exit();
}

// Handle edit service form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_nailart'])) {
    $id = mysqli_real_escape_string($mysql, $_POST['id']);
    $name = mysqli_real_escape_string($mysql, $_POST['name']);
    $price = mysqli_real_escape_string($mysql, $_POST['price']);

    // Handle image upload
    $image_update = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "uploads/nailart/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_name = uniqid() . '_' . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image_name;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_update = ", pic = '$target_file'";
        }
    }

    // Update database
    $query = "UPDATE tbl_nailart SET 
              name = '$name', 
              price = '$price'
              $image_update
              WHERE nailart_id = $id";
    mysqli_query($mysql, $query) or die("Error updating service: " . mysqli_error($mysql));

    // Redirect to refresh the page
    header("Location: nailart.php");
    exit();
}

// Handle delete service
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($mysql, $_GET['id']);
    $query = "DELETE FROM tbl_nailart WHERE nailart_id = $id";
    mysqli_query($mysql, $query) or die("Error deleting service: " . mysqli_error($mysql));

    // Redirect to refresh the page
    header("Location: nailart.php");
    exit();
}

// Fetch services
// $q = "SELECT * FROM tbl_nailart";
// $res = mysqli_query($mysql, $q) or die("Error in query");
// $nor = mysqli_num_rows($res);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Nail Art</title>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="service.css">
    <style>
        /* Your existing CSS styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #fdf6f9;
            color: #333333;
            display: flex;
            height: 100vh;
        }

        /* Main content styles */
        .main-content {
            flex-grow: 1;
            padding: 40px;
            background-color: #ffffff;
            border-top-left-radius: 30px;
            border-bottom-left-radius: 30px;
            box-shadow: -5px 0 20px rgba(0, 0, 0, 0.05);
            overflow-y: auto;
        }

        .main-content h1 {
            font-family: 'Pacifico', cursive;
            color: #ff69b4;
            font-size: 36px;
            margin-bottom: 30px;
        }

        /* Button styles */
        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #ff69b4;
            color: white;
        }

        .btn-primary:hover {
            background-color: #e05d9c;
        }

        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #fff5f9;
            color: #ff69b4;
        }

        .service-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        .action-btn {
            padding: 6px 12px;
            border-radius: 6px;
            margin-right: 5px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .edit-btn {
            background-color: #4CAF50;
            margin-bottom: 5px;
            color: white;
        }

        .delete-btn {
            background-color: #f44336;
            color: white;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            overflow: auto;
        }

        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 30px;
            border-radius: 15px;
            width: 50%;
            max-width: 600px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
            position: relative;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }

        .modal-title {
            color: #ff69b4;
            font-size: 20px;
            font-weight: 500;
        }

        .close-btn {
            color: #aaa;
            font-size: 24px;
            cursor: pointer;
            background: none;
            border: none;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            border-color: #ff69b4;
            outline: none;
            box-shadow: 0 0 0 2px rgba(255, 105, 180, 0.2);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 20px;
            gap: 10px;
        }

        .current-image {
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .current-image img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .modal-content {
                width: 90%;
                margin: 10% auto;
                padding: 20px;
            }

            .sidebar {
                position: fixed;
                height: 100%;
                left: -260px;
                top: 0;
                transition: left 0.3s ease;
                z-index: 1000;
            }

            .sidebar.active {
                left: 0;
            }
        }

        .custom-file-upload {
            background: linear-gradient(180deg, #ff85b3, #ff69b4);
            color: white;
            padding: 10px 15px;
            border-radius: 20px;
            font-family: Pacifico display;
            font-size: 16px;
            display: inline-block;
            cursor: pointer;
            transition: 0.3s ease;
            text-align: center;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Hover effect */
        .custom-file-upload:hover {
            background: linear-gradient(180deg, #ff69b4, #ff85b3);
            box-shadow: 2px 2px 15px rgba(0, 0, 0, 0.2);
        }

        /* Wrapper to align text properly */
        .file-upload-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 20px;
            gap: 8px;
        }

        .pagination a {
            padding: 10px 15px;
            margin: 0 5px;
            background: #ff69b4;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background 0.3s;
        }

        .pagination a.active {
            background: #e05d9c;
        }

        .pagination a:hover {
            background: #ff85b3;
        }

        .pagination .prev,
        .pagination .next {
            background: #ff85b3;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <?php
        require 'sidebar.php';
    ?>

    <!-- Main Content -->
    <div class="main-content">
        <h1>Services Management</h1>

        <div class="services-management">
            <div class="action-buttons">
                <button class="btn btn-primary" onclick="openAddModal()">
                    <i class="fas fa-plus"></i> Add New Nail Art
                </button>
            </div>

            <?php if ($nor > 0): ?>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                    <?php while ($r = mysqli_fetch_array($res)): ?>
                        <tr>
                            <td><?= htmlspecialchars($r[0]) ?></td>
                            <td><img src="<?= htmlspecialchars($r[3]) ?>" alt="Nail Art Image" class="service-image"></td>
                            <td><?= htmlspecialchars($r[1]) ?></td>
                            <td><?= htmlspecialchars($r[2]) ?></td>
                            <td>
                                <button class="action-btn edit-btn" onclick="openEditModal(<?= $r[0] ?>, '<?= htmlspecialchars($r[1], ENT_QUOTES) ?>', '<?= htmlspecialchars($r[2], ENT_QUOTES) ?>', '<?= htmlspecialchars($r[3], ENT_QUOTES) ?>')">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="action-btn delete-btn" name='delete' onclick="confirmDelete(<?= $r[0] ?>)">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
                <div class="pagination">
                    <?php if ($current_page > 1): ?>
                        <a href="?page=<?= $current_page - 1 ?>" class="prev">&laquo; Prev</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?= $i ?>" class="<?= ($i == $current_page) ? 'active' : '' ?>"> <?= $i ?> </a>
                    <?php endfor; ?>

                    <?php if ($current_page < $total_pages): ?>
                        <a href="?page=<?= $current_page + 1 ?>" class="next">Next &raquo;</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <p>No Nail Art found.</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add Service Modal -->
    <div id="addServiceModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Add New Nail Art</h3>
                <button class="close-btn" onclick="closeAddModal()">&times;</button>
            </div>
            <form action="nailart.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Nail Art Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="price">Price (₹)</label>
                    <input type="number" class="form-control" id="price" name="price" required min="0" step="1">
                </div>
                <div class="form-group">
                    <label for="image">Nail Art Image</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" onclick="closeAddModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary" name="add_nailart">Add Nail Art</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Service Modal -->
    <div id="editServiceModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Edit Service</h3>
                <button class="close-btn" onclick="closeEditModal()">&times;</button>
            </div>
            <form action="nailart.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="editId" name="id">
                <div class="form-group">
                    <label for="editName">Nail Art Name</label>
                    <input type="text" class="form-control" id="editName" name="name" required>
                </div>
                <div class="form-group">
                    <label for="editPrice">Price (₹)</label>
                    <input type="number" class="form-control" id="editPrice" name="price" required min="0" step="1">
                </div>
                <div class="form-group">
                    <label for="editImage">Change Image (optional)</label>
                    <input type="file" class="form-control" id="editImage" name="image" accept="image/*">
                    <div class="current-image">
                        <span>Current Image:</span>
                        <img id="currentImage" src="" alt="Current Nail Art Image" class="service-image">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" onclick="closeEditModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary" name="edit_nailart">Update Nail Art</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Modal functions
        function openAddModal() {
            document.getElementById('addServiceModal').style.display = 'block';
        }

        function closeAddModal() {
            document.getElementById('addServiceModal').style.display = 'none';
        }

        function openEditModal(id, name, price, image) {
            document.getElementById('editId').value = id;
            document.getElementById('editName').value = name;
            document.getElementById('editPrice').value = price;
            document.getElementById('currentImage').src = image;
            document.getElementById('editServiceModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editServiceModal').style.display = 'none';
        }

        function confirmDelete(nailartId) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff69b4',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'nailart.php?action=delete&id=' + nailartId;
                }
            });
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                closeAddModal();
                closeEditModal();
            }
        }
        // Custom File Input - Show Selected File Name
        document.addEventListener("DOMContentLoaded", function() {
            const fileInput = document.getElementById("file-upload");
            const fileNameDisplay = document.getElementById("file-name");

            if (fileInput) {
                fileInput.addEventListener("change", function() {
                    fileNameDisplay.textContent = this.files.length > 0 ? this.files[0].name : "No file chosen";
                });
            }
        });
    </script>
</body>

</html>