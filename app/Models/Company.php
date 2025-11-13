<?php

namespace App\Models;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use App\Traits\HasSmartBasic;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory, HasSmartBasic;

    protected $table = 'companies';

    protected $fillable = [
        'company_name',
        'legal_representative_name',
        'legal_representative_nit',
        'person_type',
        'legal_representative_email',
        'legal_name_company',
        'bank_name',
        'account_type',
        'user_id'
    ];

    /**
     * Relación belongsTo con User
     * Foreign key: user_id
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


    /**
     * Relación hasMany con Category
     * Foreign key: company_id
     */
    public function categories()
    {
        return $this->hasMany(Category::class, 'company_id');
    }


    /**
     * Relación hasMany con Service
     * Foreign key: company_id
     */
    public function services()
    {
        return $this->hasMany(Service::class, 'company_id');
    }


    /**
     * Relación hasMany con Product
     * Foreign key: company_id
     */
    public function products()
    {
        return $this->hasMany(Product::class, 'company_id');
    }


    /**
     * Relación hasMany con Order
     * Foreign key: company_id
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'company_id');
    }
}
