<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class coffee_shop_employee extends Authenticatable
{
    use HasFactory;

    protected $table = 'coffee_shop_employee';
    protected $primaryKey = 'employee_id';
    
    protected $fillable = [
        'admin_id',
        'employee_name',
        'employee_age',
        'employee_sex',
        'employee_phone',
        'employee_email',
        'employee_address',
        'employee_password',
    ];

    protected $hidden = [
        'employee_password', 
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Employee belongs to one admin
    public function admin()
    {
        return $this->belongsTo(coffee_shop_admin::class, 'admin_id', 'admin_id');
    }

    // Employee has many orders
    public function orders()
    {
        return $this->hasMany(orders::class, 'employee_id', 'employee_id');
    }

    /**
     * Get the password for the employee.
     * Required for authentication.
     */
    public function getAuthPassword()
    {
        return $this->employee_password;
    }

    /**
     * Get the name of the unique identifier for the user.
     * Required for authentication.
     */
    public function getAuthIdentifierName()
    {
        return 'employee_id';
    }

    /**
     * Get the unique identifier for the user.
     * Required for authentication.
     */
    public function getAuthIdentifier()
    {
        return $this->employee_id;
    }
}