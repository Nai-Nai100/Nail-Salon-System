<?php
require 'db.php';

// Pagination setup
$records_per_page = 4;
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = max(0, ($current_page - 1) * $records_per_page);

// Fetch total records count
$total_query = "SELECT COUNT(*) FROM tbl_artist";
$total_res = mysqli_query($mysql, $total_query);
$total_row = mysqli_fetch_array($total_res);
$total_records = $total_row[0];
$total_pages = ceil($total_records / $records_per_page);

// Fetch artists with pagination
$q = "SELECT * FROM tbl_artist ORDER BY aid ASC LIMIT $records_per_page OFFSET $offset";
$res = mysqli_query($mysql, $q) or die("Error in query");
$nor = mysqli_num_rows($res);

// Handle add artist form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_artist'])) {
    $name = mysqli_real_escape_string($mysql, $_POST['name']);
    $contact = mysqli_real_escape_string($mysql, $_POST['contact']);
    $email = mysqli_real_escape_string($mysql, $_POST['email']);
    
    // Handle image upload
    $image_path = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "profilepicartist/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_name = uniqid() . '_' . basename($_FILES['image']['name']);
        $target_file = $target_dir . $image_name;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $image_name;
        }
    }
    
    // Insert into database
    $query = "INSERT INTO tbl_artist (artist_name, contactno, email, pro_pic) 
              VALUES ('$name', '$contact', '$email', '$image_path')";
    mysqli_query($mysql, $query) or die("Error adding artist: " . mysqli_error($mysql));
    
    // Redirect to refresh the page
    header("Location: artists.php");
    exit();
}

// Handle delete artist
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = mysqli_real_escape_string($mysql, $_GET['id']);
    $query = "DELETE FROM tbl_artist WHERE aid = $id";
    mysqli_query($mysql, $query) or die("Error deleting artist: " . mysqli_error($mysql));
    
    // Redirect to refresh the page
    header("Location: artists.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Artists</title>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="artists.css">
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

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #fff5f9;
            color: #ff69b4;
        }

        .artist-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 50%;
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
            background-color: rgba(0,0,0,0.5);
            overflow: auto;
        }

        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 30px;
            border-radius: 15px;
            width: 50%;
            max-width: 600px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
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
            border-radius: 50%;
        }

        /* Pagination styles */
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
    </style>
</head>

<body>
    <!-- Sidebar -->
  <?php 
        require 'sidebar.php'; 
  ?>
    <!-- Main Content -->
    <div class="main-content">
        <h1>Artists Management</h1>

        <button class="btn btn-primary" onclick="openAddModal()">
            <i class="fas fa-plus"></i> Add New Artist
        </button>

        <?php if($nor > 0): ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
                <?php while($r = mysqli_fetch_array($res)): ?>
                    <tr>
                        <td><?= htmlspecialchars($r[0]) ?></td>
                        <td><img src="profilepicartist/<?= htmlspecialchars($r[5]) ?>" alt="Artist Image" class="artist-image"></td>
                        <td><?= htmlspecialchars($r[1]) ?></td>
                        <td><?= htmlspecialchars($r[2]) ?></td>
                        <td><?= htmlspecialchars($r[3]) ?></td>
                        <td>
                            <!-- <button class="action-btn edit-btn" onclick="openEditModal(
                                <?= $r[0] ?>, 
                                '<?= htmlspecialchars($r[1], ENT_QUOTES) ?>', 
                                '<?= htmlspecialchars($r[2], ENT_QUOTES) ?>', 
                                '<?= htmlspecialchars($r[3], ENT_QUOTES) ?>',
                                '<?= htmlspecialchars($r[5], ENT_QUOTES) ?>'
                            )">
                                <i class="fas fa-edit"></i> Edit
                            </button> -->
                            <button class="action-btn delete-btn" onclick="confirmDelete(<?= $r[0] ?>)">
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
                    <a href="?page=<?= $i ?>" class="<?= ($i == $current_page) ? 'active' : '' ?>"><?= $i ?></a>
                <?php endfor; ?>
                
                <?php if ($current_page < $total_pages): ?>
                    <a href="?page=<?= $current_page + 1 ?>" class="next">Next &raquo;</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <p>No artists found.</p>
        <?php endif; ?>
    </div>

    <!-- Add Artist Modal -->
    <div id="addArtistModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Add New Artist</h3>
                <button class="close-btn" onclick="closeAddModal()">&times;</button>
            </div>
            <form action="artists.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name">Artist Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="contact">Contact Number</label>
                    <input type="text" class="form-control" id="contact" name="contact" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="image">Profile Picture</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" onclick="closeAddModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary" name="add_artist">Add Artist</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Artist Modal -->
    <!-- <div id="editArtistModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Edit Artist</h3>
                <button class="close-btn" onclick="closeEditModal()">&times;</button>
            </div>
            <form action="artists.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" id="editId" name="id">
                <div class="form-group">
                    <label for="editName">Artist Name</label>
                    <input type="text" class="form-control" id="editName" name="name" required>
                </div>
                <div class="form-group">
                    <label for="editContact">Contact Number</label>
                    <input type="text" class="form-control" id="editContact" name="contact" required>
                </div>
                <div class="form-group">
                    <label for="editEmail">Email</label>
                    <input type="email" class="form-control" id="editEmail" name="email" required>
                </div>
                <div class="form-group">
                    <label for="editImage">Change Profile Picture (optional)</label>
                    <input type="file" class="form-control" id="editImage" name="image" accept="image/*">
                    <div class="current-image">
                        <span>Current Image:</span>
                        <img id="currentImage" src="" alt="Current Artist Image" class="artist-image">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" onclick="closeEditModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary" name="edit_artist">Update Artist</button>
                </div>
            </form>
        </div>
    </div> -->

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Modal functions
        function openAddModal() {
            document.getElementById('addArtistModal').style.display = 'block';
        }

        function closeAddModal() {
            document.getElementById('addArtistModal').style.display = 'none';
        }

        function openEditModal(id, name, contact, email, image) {
            document.getElementById('editId').value = id;
            document.getElementById('editName').value = name;
            document.getElementById('editContact').value = contact;
            document.getElementById('editEmail').value = email;
            document.getElementById('currentImage').src = 'profilepicartist/' + image;
            document.getElementById('editArtistModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editArtistModal').style.display = 'none';
        }

        function confirmDelete(artistId) {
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
                    window.location.href = 'artists.php?action=delete&id=' + artistId;
                }
            });
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            if (event.target.className === 'modal') {
                closeAddModal();
                closeEditModal();
            }
        };
    </script>
</body>
</html>