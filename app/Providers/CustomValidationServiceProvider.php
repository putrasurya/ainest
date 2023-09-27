<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class CustomValidationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        Validator::extend('array_size_match', function ($attribute, $value, $parameters, $validator) {
            // $attribute is the name of the attribute being validated
            // $value is the value of the attribute
            // $parameters contains the validation rule parameters (none in this case)
            // $validator is the validator instance

            // Get the other field to compare
            $otherField = $parameters[0];

            // Check if the sizes of the two arrays match
            return count($value) === count($validator->getData()[$otherField]);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
