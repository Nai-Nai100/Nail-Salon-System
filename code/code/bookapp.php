<?php
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

$isLoggedIn = isset($_SESSION['user_id']);
$userId = $_SESSION['user_id'] ?? null;

if (!$isLoggedIn) {
    header('Location: login.php');
    exit();
}

require 'db.php';

// Initialize variables
$service_id = $_GET['service_id'] ?? '';
$name = urldecode($_GET['name'] ?? '');
$description = urldecode($_GET['description'] ?? '');
$price = urldecode($_GET['price'] ?? '');
$duration = urldecode($_GET['duration'] ?? '');
$image = urldecode($_GET['image'] ?? '');

$showAllServices = empty($service_id) && empty($name) && empty($description) && empty($price) && empty($duration) && empty($image);

$services = [];
if ($showAllServices) {
    $query = "SELECT * FROM tbl_service";
    $result = mysqli_query($mysql, $query);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $services[] = $row;
        }
    } else {
        die("Database error: " . mysqli_error($mysql));
    }
}

// Handle form submission
if (isset($_POST['submit'])) {
    // Validate required fields
    if (empty($_POST['service']) || empty($_POST['date']) || empty($_POST['time'])) {
        echo "<script>alert('Please fill all required fields');</script>";
        exit();
    }

    // Escape all user inputs
    $service = mysqli_real_escape_string($mysql, $_POST['service']);
    $date = mysqli_real_escape_string($mysql, $_POST['date']);
    $time = mysqli_real_escape_string($mysql, $_POST['time']);
    $sizeOfNail = mysqli_real_escape_string($mysql, $_POST['sizeOfNail'] ?? '');
    $shapeOfNail = mysqli_real_escape_string($mysql, $_POST['shapeOfNail'] ?? '');
    $typeOfNailArt = mysqli_real_escape_string($mysql, $_POST['typeOfNailArt'] ?? '');
    $price = mysqli_real_escape_string($mysql, $_POST['price'] ?? '0');
    $color1 = mysqli_real_escape_string($mysql, $_POST['color1'] ?? '');
    $color2 = mysqli_real_escape_string($mysql, $_POST['color2'] ?? '');
    $color3 = mysqli_real_escape_string($mysql, $_POST['color3'] ?? '');

    // Insert into database
    $query = "INSERT INTO tbl_appointment (user_id, artist_id, date, sizeofnail, shapofnail, time, typeofnailart, service, price, color, color2, color3) 
              VALUES ('$userId', 0, '$date', '$sizeOfNail', '$shapeOfNail', '$time', '$typeOfNailArt', '$service', '$price', '$color1', '$color2', '$color3')";

    if (mysqli_query($mysql, $query)) {
        // In your bookapp.php after successful booking:
        header("Location: listapp.php?from_bookapp=true");
        exit();
    } else {
        echo "<script>alert('Error: " . addslashes(mysqli_error($mysql)) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Nail Salon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="bookapp.css">
    <link rel="stylesheet" href="comman.css">
    <link rel="stylesheet" href="dropdown.css">
    <script src="dropdwon.js"></script>
    <style>
        .nav {
            background-color: white;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            position: fixed;
            width: 95%;
            left: 50%;
            transform: translateX(-50%);
            z-index: 50;
            top: 0;
            border-radius: 20px;
            padding: 10px 0;
        }

        .nav-container {
            max-width: 100%;
            padding: 0 1rem;
            width: 100%;
        }

        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 3rem;
            width: 95%;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            margin-left: 20px;
        }

        .logo-text {
            font-size: 1.8rem;
            font-family: 'Pacifico', cursive;
            color: #FF69B4;
        }

        /* Color Picker Styles */
        .color-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 15px;
        }

        .color-option {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .color-picker {
            width: 50px;
            height: 50px;
            border: none;
            cursor: pointer;
            border-radius: 50%;
        }

        .color-label {
            font-weight: bold;
        }

        .add-color-btn {
            background: #ff69b4;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-top: 10px;
        }

        .add-color-btn:hover {
            background: #ff4785;
        }

        .remove-color {
            background: #ff6b6b;
            color: white;
            border: none;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            cursor: pointer;
            font-size: 14px;
            margin-left: 10px;
        }

        /* Color preview in summary */
        .color-preview {
            display: inline-block;
            width: 15px;
            height: 15px;
            border: 1px solid #ccc;
            margin-right: 5px;
            vertical-align: middle;
            border-radius: 50%;
        }

        .summary-color-row {
            display: flex;
            align-items: center;
            gap: 5px;
        }
    </style>
</head>

<body>
    <nav class="nav">
        <div class="nav-container">
            <div class="nav-content">
                <div class="nav-logo">
                    <span class="logo-text">Glossify</span>
                </div>
                <div class="nav-links">
                    <a href="home.php" class="nav-link">Home</a>
                    <a href="service.php" class="nav-link">Services</a>
                    <a href="aftercare.php" class="nav-link">After care</a>
                    <a href="artitswork.php" class="nav-link">Artist work</a>
                    <a href="shop.php" class="nav-link">Shop</a>
                    <a href="bookapp.php" class="nav-link active">Book Now</a>
                    <a href="contactus.php" class="nav-link">Contact</a>

                    <?php if (!$isLoggedIn): ?>
                        <a href="login.php" class="nav-link">Log in</a>
                        <a href="reg.php" class="nav-link">Registration</a>
                        <a href="artist/home.php" class="nav-link">For Artist Only</a>
                    <?php endif; ?>
                </div>
                <?php if ($isLoggedIn): ?>
                    <div class="nav-icons">
                        <button class="icon-button">
                            <a href="cart.php"><i class="ri-shopping-cart-line"></i></a>
                        </button>
                        <div class="dropdown">
                            <button class="icon-button" onclick="toggleDropdown()">
                                <i class="ri-user-line"></i>
                            </button>
                            <div class="dropdown-content" id="dropdownContent">
                                <a href="profile.php">Profile</a>
                                <a href="listapp.php">Appointments</a>
                                <a href="orderhistory.php">Orders</a>
                                <a href="feedback.php">Feedback</a>
                                <a href="logout.php">Logout</a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            <div class="breadcrumb">
                <a href="home.php" class="breadcrumb-link">Home</a>
                <i class="ri-arrow-right-s-line"></i>
                <span class="breadcrumb-current">Book Appointment</span>
            </div>

            <div class="content-left">
                <!-- Service Selection -->
                <div class="card">
                    <h2>Select Service</h2>
                    <div class="service-scroll-container">
                        <div class="service-grid">
                            <?php if ($showAllServices): ?>
                                <?php foreach ($services as $service): ?>
                                    <div class="service-card"
                                        data-service="<?= htmlspecialchars($service['name']) ?>"
                                        data-duration="<?= htmlspecialchars($service['duration']) ?> mins"
                                        data-price="<?= htmlspecialchars($service['price']) ?>">
                                        <img src="admin/<?= htmlspecialchars($service['pic']) ?>" alt="<?= htmlspecialchars($service['name']) ?>">
                                        <h3><?= htmlspecialchars($service['name']) ?></h3>
                                        <p><?= htmlspecialchars($service['des']) ?></p>
                                        <p><?= htmlspecialchars($service['duration']) ?> mins | ₹<?= htmlspecialchars($service['price']) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="service-card single-service selected"
                                    data-service="<?= htmlspecialchars($name) ?>"
                                    data-duration="<?= htmlspecialchars($duration) ?> mins"
                                    data-price="<?= htmlspecialchars($price) ?>">
                                    <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($name) ?>">
                                    <h3><?= htmlspecialchars($name) ?></h3>
                                    <p><?= htmlspecialchars($description) ?></p>
                                    <p><?= htmlspecialchars($duration) ?> mins | ₹<?= htmlspecialchars($price) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Date & Time Selection -->
                <div class="card">
                    <h2>Choose Date & Time</h2>
                    <div class="date-scroll-container">
                        <div class="date-grid" id="dateGrid"></div>
                    </div>
                    <div class="time-grid" id="timeGrid"></div>
                </div>

                <!-- Nail Size Selection -->
                <div class="card">
                    <h2>Select Nail Size</h2>
                    <?php
                    $query = "SELECT * FROM tbl_lengthognail";
                    $result = mysqli_query($mysql, $query);
                    while ($row = mysqli_fetch_assoc($result)): ?>
                        <div class="size" data-size="<?= $row['name'] ?>" data-price="<?= $row['price'] ?>">
                            <p><?= $row['name'] ?></p>
                            <p>₹<?= $row['price'] ?></p>
                        </div>
                    <?php endwhile; ?>
                </div>

                <!-- Nail Shape Selection -->
                <div class="card">
                    <h2>Select Nail Shape</h2>
                    <?php
                    $query = "SELECT * FROM tbl_shapeofnail";
                    $result = mysqli_query($mysql, $query);
                    while ($row = mysqli_fetch_assoc($result)): ?>
                        <div class="shap" data-shape="<?= $row['name'] ?>">
                            <p><?= $row['name'] ?></p>
                        </div>
                    <?php endwhile; ?>
                </div>

                <!-- Nail Art Selection -->
                <div class="card">
                    <h2>Select Nail Art</h2>
                    <div class="art-container">
                        <?php
                        $query = "SELECT * FROM tbl_nailart";
                        $result = mysqli_query($mysql, $query);
                        while ($row = mysqli_fetch_assoc($result)): ?>
                            <div class="art" data-art="<?= $row['name'] ?>" data-price="<?= $row['price'] ?>">
                                <img src="admin/<?= $row['pic'] ?>" alt="<?= $row['name'] ?>">
                                <p><?= $row['name'] ?></p>
                                <p>₹<?= $row['price'] ?></p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>

                <!-- Nail Color Selection -->
                <div class="card">
                    <h2>Select Nail Colors</h2>
                    <div class="color-container">
                        <div class="color-option">
                            <input type="color" name="color1" id="color1" class="color-picker" value="#ff69b4">
                            <span class="color-label">Color 1</span>
                        </div>
                        <div class="color-option" id="color2Container" style="display:none;">
                            <input type="color" name="color2" id="color2" class="color-picker" value="#ffffff">
                            <span class="color-label">Color 2</span>
                            <button type="button" class="remove-color" onclick="removeColor(2)">×</button>
                        </div>
                        <div class="color-option" id="color3Container" style="display:none;">
                            <input type="color" name="color3" id="color3" class="color-picker" value="#000000">
                            <span class="color-label">Color 3</span>
                            <button type="button" class="remove-color" onclick="removeColor(3)">×</button>
                        </div>
                    </div>
                    <button type="button" id="addColorBtn" class="add-color-btn">+ Add Another Color</button>
                </div>

                <!-- Booking Summary -->
                <form action="" method="POST">
                    <input type="hidden" id="serviceInput" name="service">
                    <input type="hidden" id="dateInput" name="date">
                    <input type="hidden" id="timeInput" name="time">
                    <input type="hidden" id="sizeInput" name="sizeOfNail">
                    <input type="hidden" id="shapeInput" name="shapeOfNail">
                    <input type="hidden" id="artInput" name="typeOfNailArt">
                    <input type="hidden" id="priceInput" name="price">
                    <input type="hidden" id="color1Input" name="color1" value="">
                    <input type="hidden" id="color2Input" name="color2" value="">
                    <input type="hidden" id="color3Input" name="color3" value="">

                    <div class="booking-summary">
                        <h2>Booking Summary</h2>
                        <div class="summary-content">
                            <div class="summary-item">
                                <span>Service</span>
                                <span id="summaryService">-</span>
                            </div>
                            <div class="summary-item">
                                <span>Date</span>
                                <span id="summaryDate">-</span>
                            </div>
                            <div class="summary-item">
                                <span>Time</span>
                                <span id="summaryTime">-</span>
                            </div>
                            <div class="summary-item">
                                <span>Duration</span>
                                <span id="summaryDuration">-</span>
                            </div>
                            <div class="summary-item">
                                <span>Nail Size</span>
                                <span id="summarySize">-</span>
                            </div>
                            <div class="summary-item">
                                <span>Nail Shape</span>
                                <span id="summaryShape">-</span>
                            </div>
                            <div class="summary-item">
                                <span>Nail Art</span>
                                <span id="summaryArt">-</span>
                            </div>
                            <div class="summary-item">
                                <span>Color 1</span>
                                <span id="summaryColor1">-</span>
                            </div>
                            <div class="summary-item" id="color2SummaryItem" style="display:none;">
                                <span>Color 2</span>
                                <span id="summaryColor2">-</span>
                            </div>
                            <div class="summary-item" id="color3SummaryItem" style="display:none;">
                                <span>Color 3</span>
                                <span id="summaryColor3">-</span>
                            </div>
                            <div class="summary-total">
                                <span>Total</span>
                                <span id="summaryTotal">₹0.00</span>
                            </div>
                            <button id="confirmBooking" name="submit" type="submit" class="confirm-button">Confirm Booking</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        // Color management
        let colorCount = 1;

        document.getElementById('addColorBtn').addEventListener('click', function() {
            if (colorCount < 3) {
                colorCount++;
                document.getElementById(`color${colorCount}Container`).style.display = 'flex';
                document.getElementById(`color${colorCount}SummaryItem`).style.display = 'flex';

                if (colorCount === 3) {
                    this.style.display = 'none';
                }
            }
            updateSummary();
        });

        function removeColor(colorNumber) {
            document.getElementById(`color${colorNumber}`).value = '';
            document.getElementById(`color${colorNumber}Container`).style.display = 'none';
            document.getElementById(`color${colorNumber}SummaryItem`).style.display = 'none';
            document.getElementById(`summaryColor${colorNumber}`).textContent = '-';
            document.getElementById(`color${colorNumber}Input`).value = '';
            colorCount--;
            document.getElementById('addColorBtn').style.display = 'block';
            updateSummary();
        }

        // Date generation for next 14 days
        function generateDates(numDays = 14) {
            const dateGrid = document.getElementById("dateGrid");
            const weekdays = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
            const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            const today = new Date();

            dateGrid.innerHTML = '';

            for (let i = 0; i < numDays; i++) {
                const date = new Date(today);
                date.setDate(today.getDate() + i);

                const dateCell = document.createElement("div");
                dateCell.classList.add("date-cell", "available");

                if (i === 0) {
                    dateCell.classList.add("selected");
                    updateDateInput(date);
                }

                dateCell.innerHTML = `
                    <div class="weekday">${weekdays[date.getDay()]}</div>
                    <div class="date">${date.getDate()}</div>
                    <div class="month">${months[date.getMonth()]}</div>
                `;

                dateCell.addEventListener("click", function() {
                    document.querySelectorAll(".date-cell").forEach(cell => cell.classList.remove("selected"));
                    this.classList.add("selected");
                    updateDateInput(date);
                    updateSummary();
                });

                dateGrid.appendChild(dateCell);
            }
        }

        function updateDateInput(date) {
            const formattedDate = `${date.getFullYear()}-${(date.getMonth()+1).toString().padStart(2, '0')}-${date.getDate().toString().padStart(2, '0')}`;
            document.getElementById("dateInput").value = formattedDate;
        }

        // Time slot generation
        function generateTimeSlots(startHour = 9, endHour = 20) {
            const timeGrid = document.getElementById("timeGrid");
            timeGrid.innerHTML = '';

            for (let hour = startHour; hour <= endHour; hour++) {
                const timeSlot = document.createElement("button");
                timeSlot.classList.add("time-slot", "available");
                timeSlot.textContent = hour.toString().padStart(2, "0") + ":00";

                if (hour === 10) {
                    timeSlot.classList.add("selected");
                    document.getElementById("timeInput").value = timeSlot.textContent;
                }

                timeSlot.addEventListener("click", function() {
                    document.querySelectorAll(".time-slot").forEach(slot => slot.classList.remove("selected"));
                    this.classList.add("selected");
                    document.getElementById("timeInput").value = this.textContent;
                    updateSummary();
                });

                timeGrid.appendChild(timeSlot);
            }
        }

        // Update booking summary
        function updateSummary() {
            const selectedService = document.querySelector(".service-card.selected");
            const selectedDate = document.querySelector(".date-cell.selected");
            const selectedTime = document.querySelector(".time-slot.selected");
            const selectedSize = document.querySelector(".size.selected");
            const selectedShape = document.querySelector(".shap.selected");
            const selectedArt = document.querySelector(".art.selected");
            const color1 = document.getElementById('color1').value;
            const color2 = document.getElementById('color2').value;
            const color3 = document.getElementById('color3').value;

            // Update fields
            if (selectedService) {
                document.getElementById("summaryService").textContent = selectedService.querySelector("h3")?.textContent || "-";
                const durationText = selectedService.querySelectorAll("p")[1]?.textContent;
                document.getElementById("summaryDuration").textContent = durationText || "-";
                document.getElementById("serviceInput").value = selectedService.getAttribute("data-service") ||
                    selectedService.querySelector("h3")?.textContent || "";
            }

            if (selectedDate) {
                document.getElementById("summaryDate").textContent =
                    `${selectedDate.querySelector(".month").textContent} ${selectedDate.querySelector(".date").textContent}`;
            }

            if (selectedTime) {
                document.getElementById("summaryTime").textContent = selectedTime.textContent;
                document.getElementById("timeInput").value = selectedTime.textContent;
            }

            if (selectedSize) {
                document.getElementById("summarySize").textContent = selectedSize.getAttribute("data-size");
                document.getElementById("sizeInput").value = selectedSize.getAttribute("data-size");
            }

            if (selectedShape) {
                document.getElementById("summaryShape").textContent = selectedShape.getAttribute("data-shape");
                document.getElementById("shapeInput").value = selectedShape.getAttribute("data-shape");
            }

            if (selectedArt) {
                document.getElementById("summaryArt").textContent = selectedArt.getAttribute("data-art");
                document.getElementById("artInput").value = selectedArt.getAttribute("data-art");
            }

            // Update colors in summary and hidden inputs
            if (color1) {
                document.getElementById("summaryColor1").innerHTML =
                    `<div class="summary-color-row">
                        <div class="color-preview" style="background-color: ${color1};"></div>
                        ${color1}
                    </div>`;
                document.getElementById("color1Input").value = color1;
            } else {
                document.getElementById("summaryColor1").textContent = '-';
                document.getElementById("color1Input").value = '';
            }

            if (color2) {
                document.getElementById("summaryColor2").innerHTML =
                    `<div class="summary-color-row">
                        <div class="color-preview" style="background-color: ${color2};"></div>
                        ${color2}
                    </div>`;
                document.getElementById("color2Input").value = color2;
                document.getElementById("color2SummaryItem").style.display = 'flex';
            } else {
                document.getElementById("summaryColor2").textContent = '-';
                document.getElementById("color2Input").value = '';
                document.getElementById("color2SummaryItem").style.display = 'none';
            }

            if (color3) {
                document.getElementById("summaryColor3").innerHTML =
                    `<div class="summary-color-row">
                        <div class="color-preview" style="background-color: ${color3};"></div>
                        ${color3}
                    </div>`;
                document.getElementById("color3Input").value = color3;
                document.getElementById("color3SummaryItem").style.display = 'flex';
            } else {
                document.getElementById("summaryColor3").textContent = '-';
                document.getElementById("color3Input").value = '';
                document.getElementById("color3SummaryItem").style.display = 'none';
            }

            // Calculate total
            let total = 0;

            if (selectedService) {
                const servicePrice = selectedService.getAttribute("data-price") ||
                    selectedService.querySelectorAll("p")[1]?.textContent.split("|")[1]?.trim().replace("₹", "") || "0";
                total += parseFloat(servicePrice);
            }

            if (selectedSize) {
                total += parseFloat(selectedSize.getAttribute("data-price") || "0");
            }

            if (selectedArt) {
                total += parseFloat(selectedArt.getAttribute("data-price") || "0");
            }

            document.getElementById("summaryTotal").textContent = `₹${total.toFixed(2)}`;
            document.getElementById("priceInput").value = total.toFixed(2);
        }

        // Initialize page
        document.addEventListener('DOMContentLoaded', () => {
            generateDates();
            generateTimeSlots();

            // Service cards
            document.querySelectorAll(".service-card").forEach(card => {
                card.addEventListener("click", function() {
                    document.querySelectorAll(".service-card").forEach(c => c.classList.remove("selected"));
                    this.classList.add("selected");
                    updateSummary();
                });
            });

            // Nail sizes
            document.querySelectorAll(".size").forEach(size => {
                size.addEventListener("click", function() {
                    document.querySelectorAll(".size").forEach(s => s.classList.remove("selected"));
                    this.classList.add("selected");
                    updateSummary();
                });
            });

            // Nail shapes
            document.querySelectorAll(".shap").forEach(shap => {
                shap.addEventListener("click", function() {
                    document.querySelectorAll(".shap").forEach(s => s.classList.remove("selected"));
                    this.classList.add("selected");
                    updateSummary();
                });
            });

            // Nail arts
            document.querySelectorAll(".art").forEach(art => {
                art.addEventListener("click", function() {
                    document.querySelectorAll(".art").forEach(a => a.classList.remove("selected"));
                    this.classList.add("selected");
                    updateSummary();
                });
            });

            // Color picker changes
            document.querySelectorAll('.color-picker').forEach(picker => {
                picker.addEventListener('input', updateSummary);
            });

            // Validate before submission
            const confirmButton = document.getElementById("confirmBooking");
            if (confirmButton) {
                confirmButton.addEventListener("click", function(e) {
                    if (!document.querySelector(".service-card.selected") ||
                        !document.querySelector(".date-cell.selected") ||
                        !document.querySelector(".time-slot.selected")) {
                        e.preventDefault();
                        alert("Please select a service, date, and time before confirming.");
                    }
                });
            }

            // Initialize summary with default selections
            updateSummary();
        });
    </script>
    <script src="dropdwon.js"></script>
</body>

</html>