<?php

$localhost = "localhost";
$username = "root";
$password = "";
$database = "t_project";
$conn = new mysqli($localhost, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$name = "";
$email = "";
$phone = "";
$address = "";
$responseMsg = "";

$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : "";

if ($action == "create") {

    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $insertId = null;
    $failed = 0;
    if (empty($name) || empty($phone) || empty($email) || empty($address)) {
        $responseMsg = "All fields are required";
        $failed  = 1;
    }


    try {
        if ($failed != 1) {
            $stmt = $conn->prepare("INSERT INTO clients (name, email, phone, address) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $phone, $address);
            $stmt->execute();

        
            $responseMsg = "The client was successfully created";
        }
    } catch (Exception $ex) {
        $responseMsg = "Invalid query: " . $ex->getMessage();
        $failed  = 1;
    }

    $responseArray = ['status' => !$failed, 'message' => $responseMsg];
    die(json_encode($responseArray));
}
 if ($action == "edit") {
    
    $id = $_POST['rowId'];
    $failed = 0;
    $data=[];

    try {
        $stmt =$conn->prepare("update clients set name=?, email=?, phone=?, address=? where id=?");
        $stmt->bind_param("ssssi", $_POST['name'], $_POST['email'], $_POST['phone'], $_POST['address'], $id);
        $stmt->execute();
        
        $result = $stmt->get_result();
        if ($stmt->affected_rows > 0) {
            $responseMsg = "The client was successfully updated";
        } else {
            $responseMsg = "No client found with the given ID or no changes made";
            $failed = 1;
        }
    } catch (Exception $ex) {
        $responseMsg = "Invalid query: " . $ex->getMessage();
        $failed  = 1;
    }

    $responseArray = ['status' => !$failed, 'message' => $responseMsg];
    die(json_encode($responseArray));
}

if ($action == "fetch") {
    $data = [];
    $failed = 0;
    try {
        $sql = "SELECT * FROM clients";
        $result = $conn->query($sql);
        if (!$result) {
            $responseMsg = "Query failed: " . $conn->error;
            $failed  = 1;
        } else if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        } else {
            $responseMsg = "No clients found.";
        }
    } catch (Exception $ex) {
        $responseMsg = "Invalid query: " . $ex->getMessage();
        $failed  = 1;
    }

    $responseArray = ['status' => !$failed, 'message' => $responseMsg, 'data' => $data];
    die(json_encode($responseArray));
}

if($action =="delete"){
    $id = $_POST['rowId'];
    $failed = 0;
    try {
        $stmt = $conn->prepare("DELETE FROM clients WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        if ($stmt->affected_rows > 0) {
            $responseMsg = "The client was successfully deleted";
        } else {
            $responseMsg = "No client found with the given ID";
            $failed = 1;
        }
    } catch (Exception $ex) {
        $responseMsg = "Invalid query: " . $ex->getMessage();
        $failed  = 1;
    }
    $responseArray = ['status' => !$failed, 'message' => $responseMsg];
    die(json_encode($responseArray));
}
