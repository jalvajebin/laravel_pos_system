<?php

namespace App\Imports;
use App\Models\Supplier;
use Maatwebsite\Excel\Concerns\ToModel;
class ExcelImport implements ToModel
{
    /**
    * @param Collection $collection
    */
    protected $mapping;

    public function __construct($mapping)
    {
        $this->mapping = $mapping;
    }

    public function model(array $row)
    {
        return new Supplier([
            // Map columns from the Excel sheet to the fields in the User model based on user's field selection
            'supplier_name'  => $row[$this->mapping['supplier_name']],
            'email' => $row[$this->mapping['email']],
            'phone_number'   => $row[$this->mapping['phone_number']],
            'country'   => $row[$this->mapping['country']],
            'city'   => $row[$this->mapping['city']],
            'address'   => $row[$this->mapping['address']],
         ]);
    }
    
}
