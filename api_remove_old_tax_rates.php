<?php

$site = 'https://site.com';

/**
 * Get TOKEN API
 */
$apiURL = $site . "/rest/V1/integration/admin/token";

$data = array("username" => "LOGIN", "password" => "PASSWORD");
$data_string = json_encode($data);
$ch = curl_init($apiURL);

curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json", "Content-Length: " . strlen($data_string)));

$token = curl_exec($ch);
$token = json_decode($token);

//var_dump($token);

//Using above token into header
$headers = array("Authorization: Bearer " . $token);

$allRatesIds = getAllRatesId($site, $headers);

foreach ($allRatesIds as $rateId) {
    $result = deleteTaxRateById($site, $headers, $rateId);
    var_dump($result);
}

function getAllRatesId($site, $headers)
{
    $requestUrl = $site . '/rest/default/V1/taxRates/search?searchCriteria[pageSize]=1000000';

    $ch = curl_init($requestUrl);

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

    $result = curl_exec($ch);
    $result = json_decode($result, true);

    $ids = [];
    foreach ($result['items'] as $item) {
        $ids[] = $item['id'];
    }

    return $ids;
}

function deleteTaxRateById($site, $headers, $taxRateId)
{
    $requestUrl = $site . '/rest/default/V1/taxRates/' . $taxRateId;

    $ch = curl_init($requestUrl);

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");

    $result = curl_exec($ch);
    $result = json_decode($result, true);

    return $result;
}