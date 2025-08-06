<?php
// api_handler.php

// קבלת הפרמטרים מהבקשה
$apiPhone = isset($_REQUEST['ApiPhone']) ? $_REQUEST['ApiPhone'] : 'לא זוהה מספר';

// יצירת ההודעה שתושמע למאזין
$message = "שלום רב, המערכת מזהה כי מספר הטלפון ממנו התקשרת הוא $apiPhone";

// לוגיקה לדוגמה: שמירת הנתונים ללוג
$logData = [
    'ApiPhone' => $apiPhone,
    'Message' => $message,
    'Timestamp' => date('Y-m-d H:i:s')
];
file_put_contents('call_log.txt', json_encode($logData) . PHP_EOL, FILE_APPEND);

// תגובה למערכת ימות המשיח עם id_list_message
header('Content-Type: application/json');
echo json_encode([
    'status' => 'success',
    'id_list_message' => $message
]);
?>
