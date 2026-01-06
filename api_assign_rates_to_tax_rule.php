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

$taxRuleDetails = getTaxRuleById($site, $headers);

$taxRuleDetails['tax_rate_ids'] = $allRatesIds;

/**
 * POST Update TAX rule
 */
$requestUrl = $site . '/rest/default/V1/taxRules';

$headers[] = 'Content-Type:application/json';
$ch = curl_init($requestUrl);

curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['rule' => $taxRuleDetails]));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);


$result = curl_exec($ch);
$result = json_decode($result, true);

//printing result
$taxRules = $result;
print_r($result);


die('----');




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

function getTaxRuleById($site, $headers, $taxRuleId = 1)
{
    $requestUrl = $site . '/rest/default/V1/taxRules/'.$taxRuleId;

    $ch = curl_init($requestUrl);

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

    $result = curl_exec($ch);
    $result = json_decode($result, true);

    return $result;
}