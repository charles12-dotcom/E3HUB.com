<?php 
    // Copy this file to connect.php and fill in your database credentials.
    // DO NOT commit connect.php to version control - it is in .gitignore.

    $db_name = 'mysql:host=localhost;dbname=e3_hub;charset=utf8mb4';
    $user_name = 'root';           // change to your DB username
    $user_password = '';           // change to your DB password

    try {
        $conn = new PDO($db_name, $user_name, $user_password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    } catch (PDOException $e) {
        die('Database connection failed: ' . $e->getMessage());
    }

    function unique_id() {
       $chars = '0123456789abcdefhijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
       $charLength = strlen($chars);
       $randomString = '';
       for ($i = 0; $i < 20; $i++) {
           $randomString .= $chars[mt_rand(0, $charLength - 1)];
       }
       return $randomString;
    }

    function clean_input($data) {
       $data = trim($data ?? '');
       $data = stripslashes($data);
       return $data;
    }

    function e($value) {
       return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }

    function count_rows($conn, $sql, $params = []) {
        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            return (int) $stmt->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }