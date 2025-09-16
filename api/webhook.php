<?php
// Simple Webhook for LINE Bot
header('Content-Type: text/plain');

// อ่านข้อมูลจาก LINE
$input = file_get_contents('php://input');
$events = json_decode($input, true);

// ถ้ามีคนพิมพ์ในกลุ่ม
if (isset($events['events'][0]['source']['type']) && 
    $events['events'][0]['source']['type'] === 'group') {
    
    $groupId = $events['events'][0]['source']['groupId'];
    
    // บันทึก Group ID ลงไฟล์ชั่วคราว
    $data = [
        'groupId' => $groupId,
        'time' => date('Y-m-d H:i:s'),
        'message' => 'Group ID updated successfully!'
    ];
    
    // สร้างไฟล์ JSON (Vercel จะเก็บไว้ชั่วคราว)
    file_put_contents('/tmp/group_data.json', json_encode($data));
}

// API สำหรับ ESP8266 เรียกใช้
if (isset($_GET['get'])) {
    switch ($_GET['get']) {
        case 'group':
            if (file_exists('/tmp/group_data.json')) {
                $data = json_decode(file_get_contents('/tmp/group_data.json'), true);
                echo $data['groupId'];
            } else {
                echo "waiting...";
            }
            break;
            
        case 'status':
            echo json_encode([
                'status' => 'online',
                'time' => date('Y-m-d H:i:s'),
                'hasData' => file_exists('/tmp/group_data.json')
            ]);
            break;
    }
    exit;
}

echo "Webhook Ready!";
?>
