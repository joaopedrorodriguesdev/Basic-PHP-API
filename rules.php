<?php
function set_valid(array &$data, bool $value) {
    $data['valid'] = $value;
}
function send_response(array &$data) {
    echo json_encode($data);
    die();
}
function get_info(array &$data, string $info) {
    switch($info) {
        case "cat":
            $data['info'] = "your cat's name";
            break;
        case "dad":
            $data['info'] = "your dad's name";
            break;
        case "mom":
            $data['info'] = "your mom's name";
            break;
        case "girlfriend":
            $data['info'] = "your girlfriend's name";
            break;
        default:
            $data['valid'] = false;
            $data['error'] = "No info about: ".$info;
            break;
    }
    send_response($data);
}