<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['client_logged_in']) || !$_SESSION['client_logged_in']) {
    header('Location: client-portal.php');
    exit;
}

$petName = $_GET['pet'] ?? 'Unknown';
$pets = [
    'buddy' => [
        'name' => 'Buddy',
        'breed' => 'Golden Retriever',
        'age' => '3 years old',
        'weight' => '28 kg',
        'gender' => 'Male',
        'color' => 'Golden',
        'microchip' => 'MC123456789',
        'emoji' => '🐕',
        'status' => 'Healthy',
        'last_visit' => 'September 15, 2025',
        'next_appointment' => 'October 15, 2025',
        'vaccinations' => [
            ['vaccine' => 'Rabies', 'date' => '2025-03-15', 'due' => '2026-03-15', 'status' => 'current'],
            ['vaccine' => 'DHPP', 'date' => '2025-09-15', 'due' => '2026-09-15', 'status' => 'current'],
            ['vaccine' => 'Bordetella', 'date' => '2025-09-15', 'due' => '2025-12-15', 'status' => 'current']
        ],
        'medical_history' => [
            ['date' => '2025-09-15', 'type' => 'Annual Check-up', 'doctor' => 'Dr. Sarah Johnson', 'notes' => 'Excellent health, all vitals normal. Continue current diet and exercise routine.'],
            ['date' => '2025-03-20', 'type' => 'Vaccination', 'doctor' => 'Dr. Michael Chen', 'notes' => 'Annual vaccinations completed. No adverse reactions observed.'],
            ['date' => '2024-11-10', 'type' => 'Dental Cleaning', 'doctor' => 'Dr. Emily Davis', 'notes' => 'Professional dental cleaning completed. Teeth in excellent condition.']
        ]
    ],
    'whiskers' => [
        'name' => 'Whiskers',
        'breed' => 'Maine Coon',
        'age' => '5 years old',
        'weight' => '6.2 kg',
        'gender' => 'Female',
        'color' => 'Brown Tabby',
        'microchip' => 'MC987654321',
        'emoji' => '🐱',
        'status' => 'Check-up Due',
        'last_visit' => 'June 20, 2025',
        'next_appointment' => 'Not scheduled',
        'vaccinations' => [
            ['vaccine' => 'FVRCP', 'date' => '2024-10-20', 'due' => '2025-10-20', 'status' => 'due'],
            ['vaccine' => 'Rabies', 'date' => '2024-06-20', 'due' => '2025-06-20', 'status' => 'overdue'],
            ['vaccine' => 'FeLV', 'date' => '2024-10-20', 'due' => '2025-10-20', 'status' => 'due']
        ],
        'medical_history' => [
            ['date' => '2025-06-20', 'type' => 'Dental Cleaning', 'doctor' => 'Dr. Michael Chen', 'notes' => 'Professional dental cleaning completed. Mild tartar buildup removed.'],
            ['date' => '2024-12-15', 'type' => 'Routine Check-up', 'doctor' => 'Dr. Sarah Johnson', 'notes' => 'Overall good health. Recommend dental care and weight management.']
        ]
    ],
    'snowball' => [
        'name' => 'Snowball',
        'breed' => 'Holland Lop',
        'age' => '2 years old',
        'weight' => '1.8 kg',
        'gender' => 'Male',
        'color' => 'White',
        'microchip' => 'MC456789123',
        'emoji' => '🐰',
        'status' => 'Healthy',
        'last_visit' => 'August 10, 2025',
        'next_appointment' => 'November 10, 2025',
        'vaccinations' => [
            ['vaccine' => 'RHDV2', 'date' => '2025-08-10', 'due' => '2026-08-10', 'status' => 'current'],
            ['vaccine' => 'Myxomatosis', 'date' => '2025-08-10', 'due' => '2025-11-10', 'status' => 'current']
        ],
        'medical_history' => [
            ['date' => '2025-08-10', 'type' => 'Routine Check-up', 'doctor' => 'Dr. Emily Davis', 'notes' => 'Excellent health. Normal weight and activity level. Continue current care routine.'],
            ['date' => '2025-02-14', 'type' => 'Spay Surgery', 'doctor' => 'Dr. Sarah Johnson', 'notes' => 'Spay surgery completed successfully. Recovery was excellent with no complications.']
        ]
    ]
];

$pet = $pets[strtolower($petName)] ?? $pets['buddy'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pet['name']); ?>'s Profile - MoboVet</title>
    <link rel="stylesheet" href="../styling/main.css">
    <style>
        .profile-header {
            background: linear-gradient(135deg, var(--color-cream) 0%, var(--color-warm-cream) 100%);
            padding: 2rem;
            border-radius: var(--border-radius-md);
            margin-bottom: 2rem;
        }
        
        .profile-info {
            display: grid;
            grid-template-columns: 120px 1fr auto;
            gap: 2rem;
            align-items: center;
        }
        
        .pet-avatar-large {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, var(--color-biscuit-tan) 0%, var(--color-dark-tan) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
            box-shadow: var(--shadow-medium);
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        
        .info-item {
            background-color: var(--color-white);
            padding: 1rem;
            border-radius: var(--border-radius-sm);
            border-left: 4px solid var(--color-biscuit-tan);
        }
        
        .vaccination-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        
        .vaccination-table th,
        .vaccination-table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid var(--color-medium-gray);
        }
        
        .vaccination-table th {
            background-color: var(--color-cream);
            font-weight: 600;
            color: var(--color-deep-brown);
        }
        
        .medical-record {
            background-color: var(--color-white);
            border-radius: var(--border-radius-sm);
            padding: 1.5rem;
            margin-bottom: 1rem;
            border-left: 4px solid var(--color-biscuit-tan);
        }
        
        .record-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .tabs {
            display: flex;
            border-bottom: 2px solid var(--color-medium-gray);
            margin-bottom: 2rem;
        }
        
        .tab {
            padding: 1rem 2rem;
            background: none;
            border: none;
            cursor: pointer;
            font-family: var(--font-primary);
            font-weight: 500;
            color: var(--color-text-gray);
            transition: var(--transition-fast);
        }
        
        .tab.active {
            color: var(--color-deep-brown);
            border-bottom: 2px solid var(--color-biscuit-tan);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="../index.php">Mobo<span>Vet</span></a>
                </div>
                
                <nav class="main-nav">
                    <ul class="nav-links">
                        <li><a href="client-portal.php">← Back to Dashboard</a></li>
                        <li><a href="../index.php">Home</a></li>
                        <li><a href="logout.php" class="btn btn-secondary">Logout</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Pet Profile Content -->
    <section class="section" style="padding-top: 120px;">
        <div class="container">
            <!-- Profile Header -->
            <div class="profile-header">
                <div class="profile-info">
                    <div class="pet-avatar-large"><?php echo $pet['emoji']; ?></div>
                    
                    <div>
                        <h1 style="margin: 0 0 0.5rem 0;"><?php echo htmlspecialchars($pet['name']); ?></h1>
                        <p style="margin: 0; color: var(--color-text-gray); font-size: 1.1rem;">
                            <?php echo htmlspecialchars($pet['breed']); ?> • <?php echo htmlspecialchars($pet['age']); ?>
                        </p>
                        <?php
                        $statusClass = '';
                        switch(strtolower($pet['status'])) {
                            case 'healthy': $statusClass = 'badge-success'; break;
                            case 'check-up due': $statusClass = 'badge-warning'; break;
                            default: $statusClass = 'badge-info';
                        }
                        ?>
                        <span class="badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($pet['status']); ?></span>
                    </div>
                    
                    <div>
                        <button class="btn btn-primary btn-appointment" data-pet="<?php echo htmlspecialchars($pet['name']); ?>">Book Appointment</button>
                    </div>
                </div>
                
                <!-- Basic Info Grid -->
                <div class="info-grid">
                    <div class="info-item">
                        <strong>Weight:</strong><br>
                        <?php echo htmlspecialchars($pet['weight']); ?>
                    </div>
                    <div class="info-item">
                        <strong>Gender:</strong><br>
                        <?php echo htmlspecialchars($pet['gender']); ?>
                    </div>
                    <div class="info-item">
                        <strong>Color:</strong><br>
                        <?php echo htmlspecialchars($pet['color']); ?>
                    </div>
                    <div class="info-item">
                        <strong>Microchip:</strong><br>
                        <?php echo htmlspecialchars($pet['microchip']); ?>
                    </div>
                    <div class="info-item">
                        <strong>Last Visit:</strong><br>
                        <?php echo htmlspecialchars($pet['last_visit']); ?>
                    </div>
                    <div class="info-item">
                        <strong>Next Appointment:</strong><br>
                        <?php echo htmlspecialchars($pet['next_appointment']); ?>
                    </div>
                </div>
            </div>

            <!-- Tabs Navigation -->
            <div class="tabs">
                <button class="tab active" onclick="showTab('vaccinations')">Vaccinations</button>
                <button class="tab" onclick="showTab('medical-history')">Medical History</button>
                <button class="tab" onclick="showTab('medications')">Medications</button>
                <button class="tab" onclick="showTab('documents')">Documents</button>
            </div>

            <!-- Vaccinations Tab -->
            <div id="vaccinations" class="tab-content active">
                <div class="card">
                    <div class="card-header">
                        <h3 style="margin: 0;">Vaccination Records</h3>
                    </div>
                    <div class="card-body">
                        <table class="vaccination-table">
                            <thead>
                                <tr>
                                    <th>Vaccine</th>
                                    <th>Last Given</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pet['vaccinations'] as $vaccine): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($vaccine['vaccine']); ?></strong></td>
                                    <td><?php echo date('M j, Y', strtotime($vaccine['date'])); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($vaccine['due'])); ?></td>
                                    <td>
                                        <?php
                                        $badgeClass = '';
                                        switch($vaccine['status']) {
                                            case 'current': $badgeClass = 'badge-success'; break;
                                            case 'due': $badgeClass = 'badge-warning'; break;
                                            case 'overdue': $badgeClass = 'badge-danger'; break;
                                        }
                                        ?>
                                        <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($vaccine['status']); ?></span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Medical History Tab -->
            <div id="medical-history" class="tab-content">
                <div class="card">
                    <div class="card-header">
                        <h3 style="margin: 0;">Medical History</h3>
                    </div>
                    <div class="card-body">
                        <?php foreach ($pet['medical_history'] as $record): ?>
                        <div class="medical-record">
                            <div class="record-header">
                                <div>
                                    <h4 style="margin: 0;"><?php echo htmlspecialchars($record['type']); ?></h4>
                                    <p style="margin: 0; color: var(--color-text-gray);">
                                        <?php echo date('M j, Y', strtotime($record['date'])); ?> • <?php echo htmlspecialchars($record['doctor']); ?>
                                    </p>
                                </div>
                            </div>
                            <p style="margin-top: 1rem;"><?php echo htmlspecialchars($record['notes']); ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Medications Tab -->
            <div id="medications" class="tab-content">
                <div class="card">
                    <div class="card-header">
                        <h3 style="margin: 0;">Current Medications</h3>
                    </div>
                    <div class="card-body">
                        <div class="medical-record">
                            <div class="record-header">
                                <div>
                                    <h4 style="margin: 0;">Heartworm Prevention</h4>
                                    <p style="margin: 0; color: var(--color-text-gray);">Monthly • Next due: October 1, 2025</p>
                                </div>
                                <span class="badge badge-info">Active</span>
                            </div>
                            <p style="margin-top: 1rem;">Monthly heartworm prevention medication. Administer on the 1st of each month with food.</p>
                        </div>
                        
                        <div class="medical-record">
                            <div class="record-header">
                                <div>
                                    <h4 style="margin: 0;">Flea & Tick Prevention</h4>
                                    <p style="margin: 0; color: var(--color-text-gray);">Monthly • Next due: October 5, 2025</p>
                                </div>
                                <span class="badge badge-info">Active</span>
                            </div>
                            <p style="margin-top: 1rem;">Monthly flea and tick prevention. Apply topically between shoulder blades.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents Tab -->
            <div id="documents" class="tab-content">
                <div class="card">
                    <div class="card-header">
                        <h3 style="margin: 0;">Medical Documents</h3>
                    </div>
                    <div class="card-body">
                        <div class="medical-record">
                            <div class="record-header">
                                <div>
                                    <h4 style="margin: 0;">📄 Vaccination Certificate</h4>
                                    <p style="margin: 0; color: var(--color-text-gray);">Issued: September 15, 2025</p>
                                </div>
                                <a href="#" class="btn btn-outline">Download PDF</a>
                            </div>
                        </div>
                        
                        <div class="medical-record">
                            <div class="record-header">
                                <div>
                                    <h4 style="margin: 0;">📊 Lab Results</h4>
                                    <p style="margin: 0; color: var(--color-text-gray);">Blood Panel • September 15, 2025</p>
                                </div>
                                <a href="#" class="btn btn-outline">View Results</a>
                            </div>
                        </div>
                        
                        <div class="medical-record">
                            <div class="record-header">
                                <div>
                                    <h4 style="margin: 0;">🏥 Health Certificate</h4>
                                    <p style="margin: 0; color: var(--color-text-gray);">Travel Certificate • Valid until March 2026</p>
                                </div>
                                <a href="#" class="btn btn-outline">Download PDF</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="../js/main.js"></script>
    <script>
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Add active class to clicked tab
            event.target.classList.add('active');
        }
    </script>
</body>
</html>