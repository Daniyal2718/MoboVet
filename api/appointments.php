<?php
/**
 * MoboVet Appointment API
 * Handles appointment-related operations
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once 'functions.php';

// Start session and check authentication for protected endpoints
startSession();

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// Rate limiting
if (!checkRateLimit('appointment_api', 20, 300)) { // 20 requests per 5 minutes
    http_response_code(429);
    echo json_encode(['error' => 'Rate limit exceeded. Please try again later.']);
    exit;
}

switch ($method) {
    case 'GET':
        handleGetRequest($action);
        break;
    case 'POST':
        handlePostRequest($action);
        break;
    case 'PUT':
        handlePutRequest($action);
        break;
    case 'DELETE':
        handleDeleteRequest($action);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

function handleGetRequest($action) {
    switch ($action) {
        case 'available-slots':
            getAvailableSlots();
            break;
        case 'appointments':
            getUserAppointments();
            break;
        case 'appointment':
            getAppointment();
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
            break;
    }
}

function handlePostRequest($action) {
    switch ($action) {
        case 'book':
            bookAppointment();
            break;
        case 'cancel':
            cancelAppointment();
            break;
        case 'reschedule':
            rescheduleAppointment();
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
            break;
    }
}

function handlePutRequest($action) {
    switch ($action) {
        case 'update':
            updateAppointment();
            break;
        case 'update-status':
            updateAppointmentStatus();
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
            break;
    }
}

function handleDeleteRequest($action) {
    switch ($action) {
        case 'cancel':
            cancelAppointment();
            break;
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
            break;
    }
}

function getAvailableSlots() {
    $date = $_GET['date'] ?? '';
    $veterinarianId = $_GET['veterinarian_id'] ?? null;
    
    if (empty($date)) {
        http_response_code(400);
        echo json_encode(['error' => 'Date is required']);
        return;
    }
    
    // Validate date format
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid date format. Use YYYY-MM-DD']);
        return;
    }
    
    // Check if date is not in the past
    if (strtotime($date) < strtotime('today')) {
        http_response_code(400);
        echo json_encode(['error' => 'Cannot book appointments in the past']);
        return;
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed']);
        return;
    }
    
    try {
        // Get business hours and appointment duration from settings
        $businessHours = [
            'start' => '09:00:00',
            'end' => '17:00:00',
            'lunch_start' => '12:00:00',
            'lunch_end' => '13:00:00'
        ];
        $appointmentDuration = 30; // minutes
        
        // Get existing appointments for the date
        $sql = "SELECT appointment_time, duration_minutes FROM appointments 
                WHERE appointment_date = ? AND status NOT IN ('cancelled', 'no_show')";
        $params = [$date];
        
        if ($veterinarianId) {
            $sql .= " AND veterinarian_id = ?";
            $params[] = $veterinarianId;
        }
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $bookedSlots = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Generate all possible time slots
        $availableSlots = [];
        $currentTime = strtotime($businessHours['start']);
        $endTime = strtotime($businessHours['end']);
        $lunchStart = strtotime($businessHours['lunch_start']);
        $lunchEnd = strtotime($businessHours['lunch_end']);
        
        while ($currentTime < $endTime) {
            $timeSlot = date('H:i:s', $currentTime);
            
            // Skip lunch hour
            if ($currentTime >= $lunchStart && $currentTime < $lunchEnd) {
                $currentTime += $appointmentDuration * 60;
                continue;
            }
            
            // Check if slot is available
            $isAvailable = true;
            foreach ($bookedSlots as $booking) {
                $bookingStart = strtotime($booking['appointment_time']);
                $bookingEnd = $bookingStart + ($booking['duration_minutes'] * 60);
                $slotEnd = $currentTime + ($appointmentDuration * 60);
                
                if (($currentTime >= $bookingStart && $currentTime < $bookingEnd) ||
                    ($slotEnd > $bookingStart && $slotEnd <= $bookingEnd)) {
                    $isAvailable = false;
                    break;
                }
            }
            
            if ($isAvailable) {
                $availableSlots[] = [
                    'time' => date('H:i', $currentTime),
                    'display_time' => date('g:i A', $currentTime)
                ];
            }
            
            $currentTime += $appointmentDuration * 60;
        }
        
        echo json_encode([
            'success' => true,
            'date' => $date,
            'available_slots' => $availableSlots
        ]);
        
    } catch (PDOException $e) {
        error_log("Get available slots error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to retrieve available slots']);
    }
}

function bookAppointment() {
    if (!isAuthenticated()) {
        http_response_code(401);
        echo json_encode(['error' => 'Authentication required']);
        return;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    $required = ['pet_id', 'date', 'time', 'type', 'reason'];
    foreach ($required as $field) {
        if (empty($input[$field])) {
            http_response_code(400);
            echo json_encode(['error' => "Field '{$field}' is required"]);
            return;
        }
    }
    
    // Validate CSRF token
    if (!validateCSRFToken($input['csrf_token'] ?? '')) {
        http_response_code(403);
        echo json_encode(['error' => 'Invalid CSRF token']);
        return;
    }
    
    $petId = (int)$input['pet_id'];
    $date = $input['date'];
    $time = $input['time'];
    $type = sanitizeInput($input['type']);
    $reason = sanitizeInput($input['reason']);
    $veterinarianId = isset($input['veterinarian_id']) ? (int)$input['veterinarian_id'] : null;
    $notes = sanitizeInput($input['notes'] ?? '');
    
    // Validate date and time
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid date format']);
        return;
    }
    
    if (!preg_match('/^\d{2}:\d{2}$/', $time)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid time format']);
        return;
    }
    
    // Check if date is not in the past
    if (strtotime($date) < strtotime('today')) {
        http_response_code(400);
        echo json_encode(['error' => 'Cannot book appointments in the past']);
        return;
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed']);
        return;
    }
    
    try {
        // Verify pet belongs to current user
        $stmt = $pdo->prepare("SELECT id FROM pets WHERE id = ? AND owner_id = ?");
        $stmt->execute([$petId, $_SESSION['client_id']]);
        if (!$stmt->fetch()) {
            http_response_code(403);
            echo json_encode(['error' => 'Pet not found or access denied']);
            return;
        }
        
        // Check if time slot is still available
        $stmt = $pdo->prepare("
            SELECT id FROM appointments 
            WHERE appointment_date = ? AND appointment_time = ? 
            AND status NOT IN ('cancelled', 'no_show')
        ");
        $stmt->execute([$date, $time . ':00']);
        if ($stmt->fetch()) {
            http_response_code(409);
            echo json_encode(['error' => 'Time slot is no longer available']);
            return;
        }
        
        // Create appointment
        $reference = generateAppointmentReference();
        
        $stmt = $pdo->prepare("
            INSERT INTO appointments (
                pet_id, veterinarian_id, appointment_date, appointment_time, 
                type, reason, notes, reference_number, status, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'scheduled', NOW())
        ");
        
        $result = $stmt->execute([
            $petId, $veterinarianId, $date, $time . ':00', 
            $type, $reason, $notes, $reference
        ]);
        
        if ($result) {
            $appointmentId = $pdo->lastInsertId();
            
            // Log activity
            logActivity($_SESSION['client_id'], 'appointment_booked', "Appointment {$reference} booked for {$date} at {$time}");

            // Send confirmation to user
            $user = getCurrentUser();
            $confirmationMessage = "Your appointment for {$appointment['pet_name']} has been booked successfully. Reference: {$reference}, Date: {$date}, Time: " . date('g:i A', strtotime($time));
            sendEmail($user['email'], "Appointment Confirmation - {$reference}", $confirmationMessage);
            sendSMS($user['email'], $confirmationMessage); // Note: using email as phone for demo

            // Send admin notification
            $adminMessage = "New appointment booked: {$reference} for {$appointment['pet_name']} on {$date} at " . date('g:i A', strtotime($time)) . ". Client: {$user['name']}";
            sendEmail('admin@mobovet.com', "New Appointment Notification - {$reference}", $adminMessage);
            sendSMS('admin@mobovet.com', $adminMessage); // Note: using email as phone for demo
            
            echo json_encode([
                'success' => true,
                'message' => 'Appointment booked successfully',
                'appointment_id' => $appointmentId,
                'reference_number' => $reference,
                'date' => $date,
                'time' => date('g:i A', strtotime($time))
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to book appointment']);
        }
        
    } catch (PDOException $e) {
        error_log("Book appointment error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Database error occurred']);
    }
}

function getUserAppointments() {
    if (!isAuthenticated()) {
        http_response_code(401);
        echo json_encode(['error' => 'Authentication required']);
        return;
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed']);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT 
                a.id, a.appointment_date, a.appointment_time, a.type, 
                a.status, a.reason, a.reference_number, a.notes,
                p.name as pet_name, p.species, p.breed,
                CONCAT(v.first_name, ' ', v.last_name) as veterinarian_name
            FROM appointments a
            JOIN pets p ON a.pet_id = p.id
            LEFT JOIN veterinarians v ON a.veterinarian_id = v.id
            WHERE p.owner_id = ?
            ORDER BY a.appointment_date DESC, a.appointment_time DESC
            LIMIT 50
        ");
        
        $stmt->execute([$_SESSION['client_id']]);
        $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Format the data for frontend
        $formattedAppointments = array_map(function($apt) {
            return [
                'id' => (int)$apt['id'],
                'reference_number' => $apt['reference_number'],
                'date' => $apt['appointment_date'],
                'time' => date('g:i A', strtotime($apt['appointment_time'])),
                'type' => $apt['type'],
                'status' => $apt['status'],
                'reason' => $apt['reason'],
                'notes' => $apt['notes'],
                'pet' => [
                    'name' => $apt['pet_name'],
                    'species' => $apt['species'],
                    'breed' => $apt['breed']
                ],
                'veterinarian' => $apt['veterinarian_name'] ?: 'To be assigned'
            ];
        }, $appointments);
        
        echo json_encode([
            'success' => true,
            'appointments' => $formattedAppointments
        ]);
        
    } catch (PDOException $e) {
        error_log("Get appointments error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to retrieve appointments']);
    }
}

function cancelAppointment() {
    if (!isAuthenticated()) {
        http_response_code(401);
        echo json_encode(['error' => 'Authentication required']);
        return;
    }
    
    $appointmentId = $_GET['id'] ?? '';
    if (empty($appointmentId)) {
        http_response_code(400);
        echo json_encode(['error' => 'Appointment ID is required']);
        return;
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed']);
        return;
    }
    
    try {
        // Verify appointment belongs to current user and is cancellable
        $stmt = $pdo->prepare("
            SELECT a.id, a.reference_number, a.appointment_date, a.status
            FROM appointments a
            JOIN pets p ON a.pet_id = p.id
            WHERE a.id = ? AND p.owner_id = ? AND a.status IN ('scheduled', 'confirmed')
        ");
        $stmt->execute([$appointmentId, $_SESSION['client_id']]);
        $appointment = $stmt->fetch();
        
        if (!$appointment) {
            http_response_code(404);
            echo json_encode(['error' => 'Appointment not found or cannot be cancelled']);
            return;
        }
        
        // Check if appointment is within 24 hours (optional business rule)
        $appointmentTime = strtotime($appointment['appointment_date']);
        $currentTime = time();
        $hoursDiff = ($appointmentTime - $currentTime) / 3600;
        
        if ($hoursDiff < 24) {
            http_response_code(400);
            echo json_encode([
                'error' => 'Appointments cannot be cancelled within 24 hours. Please call the clinic.',
                'phone' => '(555) 123-PETS'
            ]);
            return;
        }
        
        // Cancel the appointment
        $stmt = $pdo->prepare("UPDATE appointments SET status = 'cancelled', updated_at = NOW() WHERE id = ?");
        $result = $stmt->execute([$appointmentId]);
        
        if ($result) {
            // Log activity
            logActivity($_SESSION['client_id'], 'appointment_cancelled', "Appointment {$appointment['reference_number']} cancelled");
            
            echo json_encode([
                'success' => true,
                'message' => 'Appointment cancelled successfully'
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to cancel appointment']);
        }
        
    } catch (PDOException $e) {
        error_log("Cancel appointment error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Database error occurred']);
    }
}

function getAppointment() {
    if (!isAuthenticated()) {
        http_response_code(401);
        echo json_encode(['error' => 'Authentication required']);
        return;
    }
    
    $appointmentId = $_GET['id'] ?? '';
    if (empty($appointmentId)) {
        http_response_code(400);
        echo json_encode(['error' => 'Appointment ID is required']);
        return;
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed']);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("
            SELECT 
                a.*,
                p.name as pet_name, p.species, p.breed, p.gender,
                CONCAT(v.first_name, ' ', v.last_name) as veterinarian_name,
                v.specialization
            FROM appointments a
            JOIN pets p ON a.pet_id = p.id
            LEFT JOIN veterinarians v ON a.veterinarian_id = v.id
            WHERE a.id = ? AND p.owner_id = ?
        ");
        
        $stmt->execute([$appointmentId, $_SESSION['client_id']]);
        $appointment = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$appointment) {
            http_response_code(404);
            echo json_encode(['error' => 'Appointment not found']);
            return;
        }
        
        // Format the response
        $formattedAppointment = [
            'id' => (int)$appointment['id'],
            'reference_number' => $appointment['reference_number'],
            'date' => $appointment['appointment_date'],
            'time' => date('g:i A', strtotime($appointment['appointment_time'])),
            'duration_minutes' => (int)$appointment['duration_minutes'],
            'type' => $appointment['type'],
            'status' => $appointment['status'],
            'reason' => $appointment['reason'],
            'notes' => $appointment['notes'],
            'pet' => [
                'name' => $appointment['pet_name'],
                'species' => $appointment['species'],
                'breed' => $appointment['breed'],
                'gender' => $appointment['gender']
            ],
            'veterinarian' => $appointment['veterinarian_name'] ? [
                'name' => $appointment['veterinarian_name'],
                'specialization' => $appointment['specialization']
            ] : null,
            'created_at' => $appointment['created_at'],
            'updated_at' => $appointment['updated_at']
        ];
        
        echo json_encode([
            'success' => true,
            'appointment' => $formattedAppointment
        ]);
        
    } catch (PDOException $e) {
        error_log("Get appointment error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Failed to retrieve appointment']);
    }
}

function rescheduleAppointment() {
    if (!isAuthenticated()) {
        http_response_code(401);
        echo json_encode(['error' => 'Authentication required']);
        return;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    $appointmentId = $input['appointment_id'] ?? '';
    $newDate = $input['new_date'] ?? '';
    $newTime = $input['new_time'] ?? '';
    
    if (empty($appointmentId) || empty($newDate) || empty($newTime)) {
        http_response_code(400);
        echo json_encode(['error' => 'Appointment ID, new date, and new time are required']);
        return;
    }
    
    // Validate CSRF token
    if (!validateCSRFToken($input['csrf_token'] ?? '')) {
        http_response_code(403);
        echo json_encode(['error' => 'Invalid CSRF token']);
        return;
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed']);
        return;
    }
    
    try {
        // Verify appointment exists and belongs to user
        $stmt = $pdo->prepare("
            SELECT a.id, a.reference_number
            FROM appointments a
            JOIN pets p ON a.pet_id = p.id
            WHERE a.id = ? AND p.owner_id = ? AND a.status IN ('scheduled', 'confirmed')
        ");
        $stmt->execute([$appointmentId, $_SESSION['client_id']]);
        $appointment = $stmt->fetch();
        
        if (!$appointment) {
            http_response_code(404);
            echo json_encode(['error' => 'Appointment not found or cannot be rescheduled']);
            return;
        }
        
        // Check if new time slot is available
        $stmt = $pdo->prepare("
            SELECT id FROM appointments 
            WHERE appointment_date = ? AND appointment_time = ? 
            AND status NOT IN ('cancelled', 'no_show') AND id != ?
        ");
        $stmt->execute([$newDate, $newTime . ':00', $appointmentId]);
        if ($stmt->fetch()) {
            http_response_code(409);
            echo json_encode(['error' => 'New time slot is not available']);
            return;
        }
        
        // Update appointment
        $stmt = $pdo->prepare("
            UPDATE appointments 
            SET appointment_date = ?, appointment_time = ?, updated_at = NOW() 
            WHERE id = ?
        ");
        $result = $stmt->execute([$newDate, $newTime . ':00', $appointmentId]);
        
        if ($result) {
            // Log activity
            logActivity($_SESSION['client_id'], 'appointment_rescheduled', 
                "Appointment {$appointment['reference_number']} rescheduled to {$newDate} at {$newTime}");
            
            echo json_encode([
                'success' => true,
                'message' => 'Appointment rescheduled successfully',
                'new_date' => $newDate,
                'new_time' => date('g:i A', strtotime($newTime))
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to reschedule appointment']);
        }
        
    } catch (PDOException $e) {
        error_log("Reschedule appointment error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Database error occurred']);
    }
}

function updateAppointmentStatus() {
    // This function is for admin use to approve/reject appointments
    // In a real application, this would require admin authentication

    $input = json_decode(file_get_contents('php://input'), true);

    $appointmentId = $input['appointment_id'] ?? '';
    $newStatus = $input['status'] ?? '';

    if (empty($appointmentId) || empty($newStatus)) {
        http_response_code(400);
        echo json_encode(['error' => 'Appointment ID and status are required']);
        return;
    }

    // Validate status
    $validStatuses = ['scheduled', 'confirmed', 'completed', 'cancelled', 'no_show'];
    if (!in_array($newStatus, $validStatuses)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid status']);
        return;
    }

    $pdo = getDBConnection();
    if (!$pdo) {
        http_response_code(500);
        echo json_encode(['error' => 'Database connection failed']);
        return;
    }

    try {
        // Get appointment details for notification
        $stmt = $pdo->prepare("
            SELECT a.id, a.reference_number, a.appointment_date, a.appointment_time,
                   p.name as pet_name, u.first_name, u.last_name, u.email, u.phone
            FROM appointments a
            JOIN pets p ON a.pet_id = p.id
            JOIN users u ON p.owner_id = u.id
            WHERE a.id = ?
        ");
        $stmt->execute([$appointmentId]);
        $appointment = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$appointment) {
            http_response_code(404);
            echo json_encode(['error' => 'Appointment not found']);
            return;
        }

        // Update appointment status
        $stmt = $pdo->prepare("UPDATE appointments SET status = ?, updated_at = NOW() WHERE id = ?");
        $result = $stmt->execute([$newStatus, $appointmentId]);

        if ($result) {
            // Send notification to user
            $userName = $appointment['first_name'] . ' ' . $appointment['last_name'];
            $userEmail = $appointment['email'];
            $userPhone = $appointment['phone'];
            $reference = $appointment['reference_number'];
            $date = $appointment['appointment_date'];
            $time = date('g:i A', strtotime($appointment['appointment_time']));

            $subject = "Appointment Status Update - {$reference}";
            $message = "Dear {$userName},\n\n";
            $message .= "Your appointment ({$reference}) for {$appointment['pet_name']} on {$date} at {$time} has been {$newStatus}.\n\n";

            if ($newStatus === 'confirmed') {
                $message .= "Please arrive 15 minutes early for check-in.\n\n";
            } elseif ($newStatus === 'cancelled') {
                $message .= "If you need to reschedule, please contact us.\n\n";
            }

            $message .= "Thank you for choosing MoboVet!\n\n";
            $message .= "Best regards,\nMoboVet Team";

            sendEmail($userEmail, $subject, nl2br($message));
            sendSMS($userPhone, "Your appointment {$reference} has been {$newStatus}.");

            echo json_encode([
                'success' => true,
                'message' => 'Appointment status updated successfully',
                'new_status' => $newStatus
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update appointment status']);
        }

    } catch (PDOException $e) {
        error_log("Update appointment status error: " . $e->getMessage());
        http_response_code(500);
        echo json_encode(['error' => 'Database error occurred']);
    }
}
?>
