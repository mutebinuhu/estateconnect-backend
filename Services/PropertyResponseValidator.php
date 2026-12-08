<?php
namespace App\Services;

class PropertyResponseValidator
{
    public function validate(array $data): array
    {
        $errors = [];
        if(!isset($data["property_id"]))
            {
                $errors[] = "Property ID is Required";
            }
        if(empty($data["title"]))
            {
                $errors[] = "Title is Required";
            }
          if(!isset($data["price"]) || !is_numeric($data["price"]))
            {
                $errors[] = "Price must be numeric";
            }elseif($data["price"] <= 0)
            {
                $errors[] = 'Property price must be positive';

            }

           if (empty($data['currency'])) {
                $errors[] = 'Currency is missing';
            }
            return [
                'valid' => empty($errors),
                'errors' => $errors
            ];
    }
}