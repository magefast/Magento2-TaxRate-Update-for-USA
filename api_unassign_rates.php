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

$taxRuleDetails = getTaxRuleById($site, $headers);

# set firs ID // tax_rate_ids - can not be empty
$taxRuleDetails['tax_rate_ids'] = [
    # AK tax rate with 0%
    0 => 53
];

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


function getTaxRuleById($site, $headers, $taxRuleId = 1)
{
    $requestUrl = $site . '/rest/default/V1/taxRules/' . $taxRuleId;

    $ch = curl_init($requestUrl);

    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

    $result = curl_exec($ch);
    $result = json_decode($result, true);

    return $result;
}