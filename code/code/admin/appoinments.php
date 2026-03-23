<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Appointments</title>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="appoinment.css">
</head>

<body>
    <!-- Sidebar -->
   
    <?php
        require 'sidebar.php';
    ?>

    <!-- Main Content -->
    <div class="main-content">
        <h1>Appointments Management</h1>

        <div class="appointments-management">
            <?php
            require 'db.php';

            // Fetch artists
            $artists_dropdown_q = "SELECT aid, artist_name, pro_pic FROM tbl_artist";
            $artists_dropdown_res = mysqli_query($mysql, $artists_dropdown_q) or die("Error fetching artists");

            $artists = [];
            while ($artist = mysqli_fetch_assoc($artists_dropdown_res)) {
                $artists[$artist['aid']] = $artist;
            }

            // Fetch appointments
            $appointments_q = "
            SELECT 
                tbl_appointment.app_id, 
                tbl_appointment.user_id, 
                tbl_user.uname AS client_name,
                tbl_appointment.date,
                tbl_appointment.time,
                tbl_appointment.service, 
                tbl_appointment.artist_id
            FROM tbl_appointment
            LEFT JOIN tbl_user ON tbl_appointment.user_id = tbl_user.user_id
        ";

            $appointments_res = mysqli_query($mysql, $appointments_q) or die("Error fetching appointments");

            if (mysqli_num_rows($appointments_res) > 0): ?>
                <table>
                    <tr>
                        <th>Client Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Service</th>
                        <th>Assign Artist</th>
                    </tr>
                    <?php while ($appointment = mysqli_fetch_assoc($appointments_res)):
                        $appId = $appointment['app_id'];
                        $assignedArtistId = $appointment['artist_id'];

                        $buttonContent = 'Select Artist';
                        $isAssigned = false;

                        if ($assignedArtistId && isset($artists[$assignedArtistId])) {
                            $assignedArtist = $artists[$assignedArtistId];
                            $buttonContent = "
                                <img src='../admin/profilepicartist/{$assignedArtist['pro_pic']}' alt='Profile' 
                                style='width:30px; height:30px; border-radius:50%; object-fit:cover;'> 
                                {$assignedArtist['artist_name']}";
                            $isAssigned = true;
                        }
                    ?>
                        <tr data-app-id="<?= $appId ?>" <?= $isAssigned ? 'class="assigned-row"' : '' ?>>
                        <td><?= htmlspecialchars($appointment['client_name']) ?></td>
                            <td><?= htmlspecialchars($appointment['date']) ?></td>
                            <td><?= htmlspecialchars($appointment['time']) ?></td>
                            <td><?= htmlspecialchars($appointment['service']) ?></td>
                            <td>
                                <div class="action-buttons">
                                    <div class="custom-dropdown" data-app-id="<?= $appId ?>">
                                        <button type="button" class="dropdown-btn" <?= $isAssigned ? 'disabled' : '' ?>>
                                            <?= $buttonContent ?>
                                        </button>
                                        <div class="dropdown-content">
                                            <?php foreach ($artists as $artist): ?>
                                                <div class="dropdown-item" data-artist-id="<?= $artist['aid'] ?>">
                                                    <img src="../admin/profilepicartist/<?= htmlspecialchars($artist['pro_pic']) ?>" alt="Profile">
                                                    <span><?= htmlspecialchars($artist['artist_name']) ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    <?php if ($isAssigned): ?>
                                        <button type="button" class="unassign-artist-btn" data-app-id="<?= $appId ?>">
                                            Unassign
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="select-artist-btn">
                                            Select
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
                <!-- <div class="pagination">
                    <?php if ($current_page > 1): ?>
                        <a href="?page=<?= $current_page - 1 ?>" class="prev">&laquo; Prev</a>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <a href="?page=<?= $i ?>" class="<?= ($i == $current_page) ? 'active' : '' ?>"><?= $i ?></a>
                    <?php endfor; ?>

                    <?php if ($current_page < $total_pages): ?>
                        <a href="?page=<?= $current_page + 1 ?>" class="next">Next &raquo;</a>
                    <?php endif; ?>
                </div> -->
            <?php else: ?>
                <p>No appointments found.</p>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const selectedArtists = {}; // Track selected artist per appointment

            const dropdowns = document.querySelectorAll('.custom-dropdown');

            dropdowns.forEach(dropdown => {
                const button = dropdown.querySelector('.dropdown-btn');
                const dropdownContent = dropdown.querySelector('.dropdown-content');

                // Move dropdown content to be a sibling of the button for better positioning
                dropdown.appendChild(dropdownContent);

                button.addEventListener('click', (e) => {
                    e.stopPropagation();

                    // Toggle the dropdown instead of just showing it
                    const isShowing = dropdownContent.classList.contains('show');
                    closeAllDropdowns();

                    if (!isShowing) {
                        dropdownContent.classList.add('show');

                        // Position the dropdown below the button
                        const rect = button.getBoundingClientRect();
                        dropdownContent.style.position = 'absolute';
                        dropdownContent.style.left = '0';
                        dropdownContent.style.top = '100%';
                    }
                });

                const items = dropdownContent.querySelectorAll('.dropdown-item');
                items.forEach(item => {
                    item.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const artistName = item.querySelector('span').innerText;
                        const artistImgSrc = item.querySelector('img').src;
                        const artistId = item.getAttribute('data-artist-id');
                        const appId = dropdown.getAttribute('data-app-id');

                        selectedArtists[appId] = artistId;

                        button.innerHTML = `<img src="${artistImgSrc}" alt="Profile" style="width:30px; height:30px; border-radius:50%; object-fit:cover;"> ${artistName}`;

                        dropdownContent.classList.remove('show');
                    });
                });
            });

            document.addEventListener('click', () => {
                closeAllDropdowns();
            });

            function closeAllDropdowns() {
                document.querySelectorAll('.dropdown-content').forEach(content => {
                    content.classList.remove('show');
                });
            }

            // Handle artist assignment
            document.addEventListener('click', function(event) {
                if (event.target.classList.contains('select-artist-btn')) {
                    const appRow = event.target.closest('tr');
                    const appId = appRow.getAttribute('data-app-id');
                    const artistId = selectedArtists[appId];

                    if (!artistId) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Oops...',
                            text: 'Please select an artist first!',
                            confirmButtonColor: '#ff69b4'
                        });
                        return;
                    }

                    assignArtist(appId, artistId, appRow, event.target);
                }

                // Handle artist unassignment
                if (event.target.classList.contains('unassign-artist-btn')) {
                    const appRow = event.target.closest('tr');
                    const appId = appRow.getAttribute('data-app-id');

                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You're about to unassign the artist from this appointment",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ff69b4',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, unassign!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            unassignArtist(appId, appRow, event.target);
                        }
                    });
                }
            });

            function assignArtist(appId, artistId, appRow, button) {
                fetch('assign_artist.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `app_id=${appId}&artist_id=${artistId}`
                    })
                    .then(response => response.text())
                    .then(response => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response,
                            confirmButtonColor: '#ff69b4'
                        });

                        // Update UI
                        appRow.classList.add('assigned-row');
                        const dropdownBtn = appRow.querySelector('.dropdown-btn');
                        dropdownBtn.setAttribute('disabled', 'disabled');

                        // Replace Select button with Unassign button
                        const actionButtons = appRow.querySelector('.action-buttons');
                        button.remove();
                        const unassignBtn = document.createElement('button');
                        unassignBtn.className = 'unassign-artist-btn';
                        unassignBtn.setAttribute('data-app-id', appId);
                        unassignBtn.textContent = 'Unassign';
                        actionButtons.appendChild(unassignBtn);
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong!',
                            confirmButtonColor: '#ff69b4'
                        });
                    });
            }

            function unassignArtist(appId, appRow, button) {
                fetch('unassign_artist.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `app_id=${appId}`
                    })
                    .then(response => response.text())
                    .then(response => {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response,
                            confirmButtonColor: '#ff69b4'
                        });

                        // Update UI
                        appRow.classList.remove('assigned-row');
                        const dropdownBtn = appRow.querySelector('.dropdown-btn');
                        dropdownBtn.removeAttribute('disabled');
                        dropdownBtn.innerHTML = 'Select Artist';

                        // Replace Unassign button with Select button
                        const actionButtons = appRow.querySelector('.action-buttons');
                        button.remove();
                        const selectBtn = document.createElement('button');
                        selectBtn.className = 'select-artist-btn';
                        selectBtn.textContent = 'Select';
                        actionButtons.appendChild(selectBtn);

                        // Clear selected artist
                        delete selectedArtists[appId];
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong!',
                            confirmButtonColor: '#ff69b4'
                        });
                    });
            }
        });
    </script>
</body>

</html>
