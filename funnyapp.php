<?php
//change this to your host's url
const URL = "http://localhost/api.com/api/funnyapi.php?info=";

function get_response(string $info) {
    $handle = curl_init(URL.$info);
    curl_setopt($handle, CURLOPT_RETURNTRANSFER, true);
    $response = json_decode(curl_exec($handle), true);
    if($response['valid']) {
        echo "OK!<br>";
        echo $response['info']."<br>";
    } else {
        echo $response['error']."<br>";
    }
}
get_response("dad");