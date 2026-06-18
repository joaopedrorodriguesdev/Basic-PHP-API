<?php
require("rules.php");

header("Content-Type:application/json");

$data = [];
$data['error'] = null;
$data['info'] = null;
$data['valid'] = false;

if(isset($_GET['info'])) {
    set_valid($data, true);
} else {
    set_valid($data, false);
    $data['error'] = "Invalid request parameters";
    send_response($data);
}
get_info($data, $_GET['info']);



