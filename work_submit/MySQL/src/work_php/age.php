<?php
//年齢リスト定義
$arrayAge = [
  "1" => "20歳未満",
  "2" => "20~29歳",
  "3" => "30~39歳",
  "4" => "40~49歳",
  "5" => "50~59歳",
  "6" => "60~69歳",
  "7" => "70歳以上"
];

//年齢コード変換
function getAgeValue($arrayAge, $ageCode)
{
  return $arrayAge[$ageCode] ?? "";
}
