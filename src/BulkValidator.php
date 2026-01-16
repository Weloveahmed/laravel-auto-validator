<?php

namespace Weloveahmed\AutoValidator;

use Illuminate\Support\Facades\Validator;

class BulkValidator
{
    public function __construct(protected array $rules) {}

    /**
     * Validate an array of rows and return a results object.
     */
    public function validateRows(array $rows): BulkResults
    {
        $results = new BulkResults();

        foreach ($rows as $index => $row) {
            $validator = Validator::make($row, $this->rules);

            if ($validator->fails()) {
                $results->addError($index, $validator->errors()->toArray());
            } else {
                $results->addValid($index, $validator->validated());
            }
        }

        return $results;
    }
}
