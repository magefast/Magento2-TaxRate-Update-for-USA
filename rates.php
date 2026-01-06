<?php

$errorFileRateNotExist = [];
$part1 = 'TAXRATES_ZIP5_';
$part2 = '202501';
$rateData = [];

$dirFileRates = __DIR__ . '/rates';

$states = array(
    'AK' => 'Alaska',
    'AL' => 'Alabama',
    'AR' => 'Arkansas',
    'AZ' => 'Arizona',
    'CA' => 'California',
    'CO' => 'Colorado',
    'CT' => 'Connecticut',
    'DC' => 'District Of Columbia',
    'DE' => 'Delaware',
    'FL' => 'Florida',
    'GA' => 'Georgia',
    'HI' => 'Hawaii',
    'IA' => 'Iowa',
    'ID' => 'Idaho',
    'IL' => 'Illinois',
    'IN' => 'Indiana',
    'KS' => 'Kansas',
    'KY' => 'Kentucky',
    'LA' => 'Louisiana',
    'MA' => 'Massachusetts',
    'MD' => 'Maryland',
    'ME' => 'Maine',
    'MI' => 'Michigan',
    'MN' => 'Minnesota',
    'MO' => 'Missouri',
    'MS' => 'Mississippi',
    'MT' => 'Montana',
    'NC' => 'North Carolina',
    'ND' => 'North Dakota',
    'NE' => 'Nebraska',
    'NH' => 'New Hampshire',
    'NJ' => 'New Jersey',
    'NM' => 'New Mexico',
    'NV' => 'Nevada',
    'NY' => 'New York',
    'OH' => 'Ohio',
    'OK' => 'Oklahoma',
    'OR' => 'Oregon',
    'PA' => 'Pennsylvania',
    'PR' => 'Puerto Rico',
    'RI' => 'Rhode Island',
    'SC' => 'South Carolina',
    'SD' => 'South Dakota',
    'TN' => 'Tennessee',
    'TX' => 'Texas',
    'UT' => 'Utah',
    'VA' => 'Virginia',
    'VT' => 'Vermont',
    'WA' => 'Washington',
    'WI' => 'Wisconsin',
    'WV' => 'West Virginia',
    'WY' => 'Wyoming',
);




$rateFiles = [];

$dir    = '/tmp';
$files1 = scandir($dirFileRates);
$statesTemp = $states;

foreach ($files1 as $f) {
    if($f=='.' || $f=='..') {
        continue;
    }

    foreach ($states as $key=>$value) {
        $fileName = $dirFileRates . '/' .$part1. $key .$part2. '.csv';
        $rateFiles[$fileName] = $fileName;
        unset($statesTemp[$key]);
    }
}

/**
 * Check errors
 */
if(count($statesTemp)!=0) {
    foreach ($statesTemp as $s) {
        $errorFileRateNotExist[] = 'Not exist Rate files  for' . $s . '.csv';
    }
}

processErrors($errorFileRateNotExist);


/**
 * Processing Rate CSV
 */
$rateData = processingRateCSV($rateFiles);

/**
 * Error
 */
if(count($rateData)==0) {
    $errorFileRateNotExist[] = 'Not exist Data Rate';
}
processErrors($errorFileRateNotExist);

$fileCSV = createCSV($rateData, $dirFileRates);

echo '<h1>'.$fileCSV.'</h1>';
exit();



/**
 * @param array $errors
 */
function processErrors($errors = [])
{
    foreach ($errors as $error) {
        echo '<br>';
        echo '<strong style="color: red">' . $error . '</strong>';
    }

    if (count($errors) > 0) {
        exit();
    }
}



function createCSV($array = [], $dirFileRates = '')
{
    $fp = fopen($dirFileRates.'/MagentoRateUSA.csv', 'w');

    foreach ($array as $fields) {
        fputcsv($fp, $fields, ",", '"');
    }

    fclose($fp);

    return $dirFileRates.'/MagentoRateUSA.csv';
}


function processingRateCSV($rateFiles = [])
{
    $rateData = [];
    $rateData[] = array(
        'Code'=>'Code',
        'Country'=>'Country',
        'State'=>'State',
        'Zip/Post Code'=>'Zip/Post Code',
        'Rate'=>'Rate',
        'Zip/Post is Range'=>'Zip/Post is Range',
        'Range From'=>'Range From',
        'Range To'=>'Range To'
    );

    foreach ($rateFiles as $f) {

        if (($handle = fopen($f, "r")) !== FALSE) {
            $i = 0;
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $i++;
                if($i==1) {
                    continue;
                }
                $num = count($data);
                for ($c=0; $c < $num; $c++) {
                    $rateCode = 'US-'.$data[0].'-'.$data[1].'-'.$data[2];
                    $rateData[$rateCode] = array(
                        'Code'=>$rateCode,
                        'Country'=>'US',
                        'State'=>$data[0],
                        'Zip/Post Code'=>$data[1],
                        'Rate'=>$data[3]*100,
                        'Zip/Post is Range'=>'',
                        'Range From'=>'',
                        'Range To'=>''
                    );
                }
            }
            fclose($handle);
        }
    }

    return $rateData;
}