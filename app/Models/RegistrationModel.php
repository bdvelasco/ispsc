<?php

namespace App\Models;
use CodeIgniter\Model;

class RegistrationModel extends Model {
    // The table this model primarily works with.
    protected $table  = 'registrations';
    
    // The primary key for the table.
    protected $primaryKey = 'reg_no';

    // The type of result to return (e.g., 'array', 'object').
    protected $returnType = 'object';

    // Columns that can be saved to the database.
    protected $allowedFields = [
        'reg_email', 
        'reg_firstname',
        'reg_middlename',
        'reg_lastname',
        'reg_contactnumber'
    ];

    
}
