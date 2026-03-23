<?php
require 'db.php';
session_start();
$artistId = $_SESSION['aid'];

// Fetch appointments here to use later in the HTML
$query = "SELECT * FROM tbl_appointment WHERE artist_id = $artistId";
$result = mysqli_query($mysql, $query);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins&display=swap');

        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #fdf0f5;
        }

        .appointment-table {
            width: 90%;
            margin: 40px auto;
            border-collapse: separate;
            border-spacing: 0;
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.05);
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        /* Table Headings */
        .appointment-table thead {
            background-color: #f4f4f4;
        }

        .appointment-table th {
            padding: 16px;
            text-align: left;
            font-weight: 500;
            color: #333;
            border-bottom: 2px solid #ddd;
            font-size: 16px;
        }

        /* Table Data */
        .appointment-table td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            font-size: 15px;
        }

        /* Zebra Striping */
        .appointment-table tbody tr:nth-child(even) {
            background-color: #fdf0f5;
        }

        .appointment-table tbody tr:hover {
            background-color: #f9e1ec;
            transition: background-color 0.3s ease;
        }

        h2.appointment-title {
            text-align: center;
            color: #d63384;
            font-family: 'Pacifico', cursive;
            margin-top: 40px;
            font-size: 36px;
        }

        @media (max-width: 768px) {
            .appointment-table {
                width: 100%;
                font-size: 14px;
            }

            .appointment-table th,
            .appointment-table td {
                padding: 10px;
            }

            h2.appointment-title {
                font-size: 28px;
            }

        }

        .container {
            margin-top: 10%;
        }
    </style>
    <!-- Add SweetAlert CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body>

    <header>
        <?php
        require 'navbar.php';
        ?>
    </header>

    <div class="container">
        <h2 class="appointment-title">My Appointments</h2>

        <?php
        if (mysqli_num_rows($result) > 0) {
            echo "<table class='appointment-table'>";
            echo "<thead>";
            echo "<tr>";
            echo "<th>Service</th>";
            echo "<th>Date</th>";
            echo "<th>Shape of Nail</th>";
            echo "<th>Time</th>";
            echo "<th>Size of Nail</th>";
            echo "<th>Type of Nail Art</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";

            while ($row = mysqli_fetch_row($result)) {
                echo "<tr>";

                echo "<td>" . $row[8] . "</td>";
                echo "<td>" . $row[3] . "</td>";
                echo "<td>" . $row[6] . "</td>";
                echo "<td>" . $row[4] . "</td>";
                echo "<td>" . $row[5] . "</td>";
                echo "<td>" . $row[7] . "</td>";
                echo "</tr>";
            }

            echo "</tbody>";
            echo "</table>";
        }
        ?>

    </div>

    <!-- Add SweetAlert JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        <?php if(mysqli_num_rows($result) == 0): ?>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: 'No Appointments Found',
                text: 'You currently have no appointments scheduled.',
                icon: 'info',
                confirmButtonColor: '#d63384',
                confirmButtonText: 'OK'
            });
        });
        <?php endif; ?>
    </script>

</body>

</html>