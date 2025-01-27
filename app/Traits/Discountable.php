<?php
// app/Traits/Discountable.php

namespace App\Traits;

trait Discountable
{
    // Method to apply percentage discount
    public function applyPercentageDiscount($amount, $percentage)
    {
        return  ($amount * ($percentage / 100));
    }

    // Method to apply amount discount
    public function applyAmountDiscount($amount, $discount)
    {
        return $amount - $discount;
    }


    
}
