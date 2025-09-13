<?php

namespace App\enum;

enum OrderStatus: string
{
    case pending = 'pending';
    case Approved = 'Approved';
    case delivered = 'delivered';
    case canceled = 'canceled';

     public function getLabel(): string {
        return match($this) {
           self::pending => 'To be processed',
             self::Approved => 'Ready for shipment',
           self::delivered => 'Product received',
            self::canceled => 'Order canceled',
     };
    }

}