<?php
echo "Travaux Pratiques Algo".'<br/>';

echo "<br/>";
// Exo 1 : FirstUpperCase
function firstUpperCase($string){
$result = "";
$tab = explode(" ", $string);
// print_r($tab);
for($i = 0; $i < count($tab); $i++){
    $ind = $tab[$i];
    $res = "";
    for( $j = 0; $j < strlen($ind); $j++){
        if($j == 0){
            $res .= strtoupper($tab[$i][$j]);
        }else{
            $res .= strtolower($tab[$i][$j]);
        }
        }
        $result .= "$res ";
    
}
return $result;
}
// echo firstUpperCase("bonjour tout le monde");

// Exo 2 : LongestWord

function longestWord($string){
    // je vais transformer le str en tableau
    $tab = explode(" ", $string);
    $length = 0;
    $index = null;
    for($i = 0; $i < count($tab); $i++){
        $val = $tab[$i];
        if(strlen($val) > $length){
            $length = strlen($val);
            $index = $i;
        }
    }
    return $length;
}
// echo longestWord("bonjour a tous");
// echo longestWord("les chaussettes de l'archiduchesse");

// Exo 3 : LargestNumber

function largestNumber($arr){
$big = 0;
for ($i=0; $i < count($arr); $i++) { 
    if($arr[$i] > $big){
        $big = $arr[$i];
    }
}
return $big;
}
// echo largestNumber([20, 32, 97]);

function confirmEnd($string, $end){
    $tab = str_split($string);
    $length = count($tab);
    return $end === $tab[$length-1] ? var_dump(true) : var_dump(false);
}
// echo confirmEnd("bonjour", "n");

echo "<br/>";
function truncate($str, $num){
    $length = strlen($str);
    if($length <= $num) return $str;
    return substr($str,0, $num).'...';
}
// echo truncate("bonjour a tous", 5);

echo "<br/>";

function franckenSplice($arr1, $arr2, $index){
    $res = $arr2;
    array_splice($res, $index,0, $arr1);
    return $res;
}
// print_r(franckenSplice([1, 2, 3], [4, 5], 1));

// echo ucwords(strtolower("bonjour tout le monde"));

  
function smash(array $words): string {
    $str = implode(" ", $words);
  return $str; // Your code here
}
echo smash(['hello', 'world', 'this', 'is', 'great']);

?>