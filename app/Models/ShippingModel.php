<?php 

namespace App\Models;
use CodeIgniter\Model;

class ShippingModel extends Model {
protected $table = 'shippings';
protected $primaryKey = 'shipping_id';
protected $allowedFields = ['shipping_id','order_id','status','estimated_days','cost'];
}