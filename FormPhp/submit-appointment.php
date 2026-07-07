<?php
require_once 'config.php';

$response = ['success' => false, 'error' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerName = trim($_POST['customerName'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $appointmentDate = trim($_POST['appointmentDate'] ?? '');
    $appointmentTime = trim($_POST['appointmentTime'] ?? '');
    $serviceType = trim($_POST['serviceType'] ?? '');
    $note = trim($_POST['note'] ?? '');

    $phone = preg_replace('/[^\d+]/', '', $phone);

    if (empty($customerName) || empty($phone) || empty($appointmentDate) || empty($appointmentTime) || empty($serviceType)) {
        $response['error'] = "Please fill in all required fields.";
    } elseif (strlen($phone) < 8 || strlen($phone) > 16) { 
        $response['error'] = "Please enter a valid international phone number.";
    } else {
        try {
       
            $dateParts = explode('-', $appointmentDate);
            $formattedDate = (count($dateParts) === 3) ? "{$dateParts[1]}/{$dateParts[2]}/{$dateParts[0]}" : "";

     
            $payload = [
                'fieldData' => [
                    'customerName'  => $customerName,
                    'customerPhone' => $phone,
                    'note'          => $note,
                    'startDate'     => $formattedDate,    
                    'startTime'     => $appointmentTime, 
                    'serviceType'   => $serviceType
                ]
            ];

            $result = fmRequest("/layouts/" . LAYOUT . "/records", "POST", $payload);
            
            if (isset($result['response']['recordId'])) {
                // Keep server session tracking active
                $_SESSION['last_booking'] = [
                    'name' => $customerName,
                    'phone' => $phone,
                    'date' => date("l, F j, Y", strtotime($appointmentDate)),
                    'time' => $appointmentTime,
                    'service' => $serviceType,
                    'ticket' => $result['response']['recordId']
                ];

                $response['data'] = [
                    'customerName'    => $customerName,
                    'phone'           => $phone,
                    'appointmentDate' => $appointmentDate,
                    'appointmentTime' => $appointmentTime,
                    'serviceType'     => $serviceType,
                    'note'            => $note
                ];
                
                $response['success'] = true;
            } else {
                $response['error'] = "Failed to save record to database.";
            }

        } catch (Exception $e) {
            $response['error'] = $e->getMessage();
        }
    }
}

header('Content-Type: application/json');
echo json_encode($response);
exit;
?>