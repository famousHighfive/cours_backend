<?php
// function solution(array $a, array $b): float {

//     $tab = [];
//     $sum = null;
//     $length = count($a);

//     for($i = 0; $i < count($a); $i++){
//         $val = $a[$i] - $b[$i];
//         $sum += pow(abs($val), 2);
//     }
//     // $moy = array_reduce($tab, fn($sum, $acc) => $sum+$acc, 0) / $length;
//     $moy = $sum / $length;

//     return $moy;
// }

// echo solution([1, 2, 3], [4, 5, 6]);

function alphanumeric(string $s): bool {
    if ($s === "") return false;

    for ($i = 0; $i < strlen($s); $i++) {
        $char = $s[$i];

        if (!ctype_alnum($char)) {
            return false;
        }
    }

    return true;
}
echo alphanumeric('Mazinkaiser');
echo alphanumeric('hello world_');

?>