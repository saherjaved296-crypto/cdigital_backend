<?php

namespace App\Http\Controllers;

abstract class Controller
{
    //
    public static function findSubstring($s, $k) {
        // return $k;
        $vowels = "aeiou";
        $maxlength = 0;
        $current = "";
        $longest = "";
        
        for($i=0; $i<strlen($s); $i++){
           if(strpos($vowels, $s[$i]) != false){
               $current .= $s[$i];
               
               if(strlen($current) > $maxlength){
                   $maxlength = strlen($current);
                   $longest = $current;
               }
           }else{
               $current = '';
           }
        }
       
        return $longest;
                
        // Write your code here
    
    }
}
