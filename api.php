<?php
include 'ajax.php';

$method = $_SERVER['REQUEST_METHOD'];
$params = $_GET['ajax'];

switch($method) {
    case 'GET':
        if($params=="false"){
            getItems();
        }else if ($params!="false" and $params!="true"){
            getList($params);
        }
        else {
            getAjax();
        }
        break;
    case 'POST':
        addItem();
        break;
    case 'PUT':
        updateItem();
        break;
    case 'DELETE':
        deleteItem();
        break;
    default:
        echo json_encode(['error' => 'Method not allowed']);
        break;
}