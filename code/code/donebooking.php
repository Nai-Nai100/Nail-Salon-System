<?php
session_start();
require 'db.php';

// Check if appointment ID is provided
if (!isset($_GET['id'])) {
    header('Location: listapp.php');
    exit();
}

$appointment_id = (int)$_GET['id'];

// Get appointment details
$query = "SELECT a.*, ar.artist_name, u.uname, u.email 
          FROM tbl_appointment a
          JOIN tbl_artist ar ON a.artist_id = ar.aid
          JOIN tbl_user u ON a.user_id = u.user_id
          WHERE a.app_id = ?";
$stmt = mysqli_prepare($mysql, $query);
mysqli_stmt_bind_param($stmt, 'i', $appointment_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$appointment = mysqli_fetch_assoc($result);

if (!$appointment) {
    header('Location: listapp.php');
    exit();
}

// Check if appointment is completed (date/time has passed)
$currentDateTime = new DateTime();
$appointmentDateTime = new DateTime($appointment['date'] . ' ' . $appointment['time']);
$isCompleted = $currentDateTime > $appointmentDateTime;

// Determine progress bar width and steps
if ($appointment['artist_id']) {
    $progressWidth = '100%';
} else {
    $progressWidth = '66%';
}
?>
<!DOCTYPE html>
<html lang="en">    

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmed</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #ff69b4;
            --primary-light: rgba(255, 105, 180, 0.1);
            --text: #333333;
            --text-light: #6b7280;
            --border: #e5e7eb;
            --bg: #f9fafb;
            --white: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Playfair Display', serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .confirmation-container {
            display: flex;
            max-width: 1200px;
            width: 100%;
            background-color: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .confirmation-hero {
            flex: 1;
            background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px;
            color: white;
            text-align: center;
        }

        .confirmation-icon {
            width: 100px;
            height: 100px;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
        }

        .confirmation-icon svg {
            width: 50px;
            height: 50px;
            fill: white;
        }

        .confirmation-hero h1 {
            font-size: 2.5rem;
            margin-bottom: 16px;
            font-weight: 600;
        }

        .confirmation-number {
            background-color: rgba(255, 255, 255, 0.2);
            padding: 12px 24px;
            border-radius: 30px;
            font-family: monospace;
            font-size: 1rem;
            margin-bottom: 30px;
        }

        .confirmation-content {
            flex: 1.5;
            padding: 60px;
            display: flex;
            flex-direction: column;
        }

        .status-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .status-icon {
            width: 50px;
            height: 50px;
            background-color: rgba(255, 165, 0, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
        }

        .status-icon svg {
            width: 24px;
            height: 24px;
            fill: #FFA500;
        }

        .status-content h3 {
            font-size: 1.5rem;
            color: var(--text);
            margin-bottom: 8px;
        }

        .status-content p {
            color: var(--text-light);
            font-size: 1rem;
        }

        .progress-tracker {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 40px 0;
            padding: 0 40px;
        }

        .progress-tracker::before {
            content: '';
            position: absolute;
            top: 15px;
            left: 0;
            right: 0;
            height: 3px;
            background-color: var(--border);
            z-index: 0;
        }

        .progress-fill {
            position: absolute;
            top: 15px;
            left: 0;
            height: 3px;
            background-color: var(--primary);
            width: <?php echo $progressWidth; ?>;
            z-index: 1;
            transition: width 0.3s ease;
        }

        .progress-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            z-index: 2;
        }

        .step-marker {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 8px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .step-marker.completed {
            background-color: var(--primary);
            color: var(--white);
        }

        .step-marker.pending {
            background-color: #FFA500;
            color: var(--white);
        }

        .step-label {
            font-size: 0.9rem;
            color: var(--text-light);
            text-align: center;
            max-width: 100px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-bottom: 40px;
        }

        .detail-item {
            margin-bottom: 20px;
        }

        .detail-label {
            font-size: 0.95rem;
            color: var(--text-light);
            margin-bottom: 8px;
            display: block;
        }

        .detail-value {
            font-weight: 500;
            font-size: 1.1rem;
        }

        .detail-value.price {
            color: var(--primary);
            font-weight: 600;
            font-size: 1.2rem;
        }

        .action-buttons {
            display: flex;
            gap: 20px;
            margin-top: auto;
        }

        .btn {
            padding: 14px 28px;
            border-radius: 30px;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 1rem;
            flex: 1;
            border: none;
            outline: none;
        }

        .btn a {
            color: inherit;
            text-decoration: none;
            display: block;
            width: 100%;
            height: 100%;
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
        }

        .btn-outline {
            background-color: transparent;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 105, 180, 0.3);
        }

        .btn:active {
            transform: translateY(0);
        }

        @media (max-width: 992px) {
            .confirmation-container {
                flex-direction: column;
            }

            .confirmation-hero {
                padding: 30px 20px;
            }

            .confirmation-content {
                padding: 40px;
            }
        }

        @media (max-width: 768px) {
            .details-grid {
                grid-template-columns: 1fr;
            }

            .progress-tracker {
                padding: 0 20px;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    <div class="confirmation-container">
        <div class="confirmation-hero">
            <div class="confirmation-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" />
                </svg>
            </div>
            <h1>Booking <?php echo $isCompleted ? 'Completed' : 'Confirmed'; ?>!</h1>
            <div class="confirmation-number">#BK<?php echo str_pad($appointment['app_id'], 5, '0', STR_PAD_LEFT); ?></div>
            <p><?php echo $isCompleted ? 'We hope you enjoyed your service!' : 'Thank you for choosing our service. We\'re excited to work with you!'; ?></p>
        </div>

        <div class="confirmation-content">
            <div class="status-header">
                <div class="status-icon">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                </div>
                <div class="status-content">
                    <h3><?php echo $isCompleted ? 'Service Completed' : ($appointment['artist_id'] ? 'Artist Assigned' : 'Artist Assignment Pending'); ?></h3>
                    <p><?php echo $isCompleted ? 'Your appointment has been successfully completed' : ($appointment['artist_id'] ? 'Your artist has been assigned' : 'We\'ll notify you once an artist is assigned to your booking'); ?></p>
                </div>
            </div>

            <div class="progress-tracker">
                <div class="progress-fill"></div>
                <div class="progress-step">
                    <div class="step-marker completed">✓</div>
                    <div class="step-label active">Booked</div>
                </div>
                <div class="progress-step">
                    <div class="step-marker <?php echo $appointment['artist_id'] || $isCompleted ? 'completed' : 'pending'; ?>">
                        <?php echo $appointment['artist_id'] || $isCompleted ? '✓' : ''; ?>
                    </div>
                    <div class="step-label">Artist Assigned</div>
                </div>
               
            </div>

            <div class="details-grid">
                <div>
                    <div class="detail-item">
                        <span class="detail-label">Customer Name</span>
                        <span class="detail-value"><?php echo htmlspecialchars($appointment['uname']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Email</span>
                        <span class="detail-value"><?php echo htmlspecialchars($appointment['email']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Our Phone</span>
                        <span class="detail-value"> 9876543210</span>
                    </div>
                </div>
                <div>
                    <div class="detail-item">
                        <span class="detail-label">Service Type</span>
                        <span class="detail-value" id="serviceType"><?php echo htmlspecialchars($appointment['service']); ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Date & Time</span>
                        <span class="detail-value" id="appointmentDateTime">
                            <?php echo date('M j, Y', strtotime($appointment['date'])); ?> • 
                            <?php echo htmlspecialchars($appointment['time']); ?>
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Total</span>
                        <span class="detail-value price">$<?php echo number_format($appointment['price'], 2); ?></span>
                    </div>
                </div>
            </div>

            <div class="action-buttons">
 
                  
    
                <button class="btn btn-outline"><a href="listapp.php">View Other Appointments</a></button>
            </div>
        </div>
    </div>

    <script>
        // Simple animation for buttons
        document.querySelectorAll('.btn').forEach(button => {
            button.addEventListener('mousedown', () => {
                button.style.transform = 'translateY(1px)';
            });
            button.addEventListener('mouseup', () => {
                button.style.transform = 'translateY(0)';
            });
            button.addEventListener('mouseleave', () => {
                button.style.transform = 'translateY(0)';
            });
        });
       
    </script>
</body>
</html>