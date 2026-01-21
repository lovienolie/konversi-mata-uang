<?php
// $a = 9;
// // ternary operator
// ($a == 10) ? "Angka Sepuluh" : "Bukan Angka Sepuluh!";
// // logic operator
// // if($a == 10){
// //     echo "Angka Sepuluh!";
// // }else{
// //     echo "Bukan Angka Sepuluh!";
// // }

$rp = $dollar = $baht = $yen = 0;

function cek_data($data){
    return (isset($_GET[$data]) == TRUE) ? ($_GET[$data] == NULL ? 0 : $_GET[$data]) : 0 ;
}

// Gunakan nama parameter yang berbeda, misal: $input
function konversi_rp($input){
    global $rp, $dollar, $baht, $yen;
    $rp = $input; 
    $dollar = $input * 0.000059;
    $baht = $input * 0.0018;
    $yen = $input * 0.0093;
}

function konversi_dr($input){
    global $rp, $dollar, $baht, $yen;
    $rp = $input * 16975; 
    $dollar = $input; // Sekarang ini akan merujuk ke global $dollar
    $baht = $input * 31.208;
    $yen = $input * 158;
}

function konversi_bt($input){
    global $rp, $dollar, $baht, $yen;
    $rp = $input * 543.909; 
    $dollar = $input * 0.032;
    $baht = $input;
    $yen = $input * 5.06;
}

function konversi_y($input){
    global $rp, $dollar, $baht, $yen;
    $rp = $input * 107.39; 
    $dollar = $input * 0.0063;
    $baht = $input * 0.19;
    $yen = $input;
}

// Logika pemanggilan tetap sama
if(cek_data("dor") == "rp"){
    konversi_rp(cek_data("rupiah"));
}
if(cek_data("dor") == "dr"){
    konversi_dr(cek_data("dollar"));
}
if(cek_data("dor") == "bt"){
    konversi_bt(cek_data("baht"));
}
if(cek_data("dor") == "y"){
    konversi_y(cek_data("yen"));
}

?>