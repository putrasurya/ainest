<?php

namespace App\Providers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class CustomValidationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        /// to validate if array A has equivalent size with array B, example of usage:
        /// 'field_A' => 'array_size_match:field_B'
        ///
        Validator::extend('array_size_match', function ($attribute, $field_A, $parameters, $validator) {
            $field_B = data_get($validator->getData(), $parameters[0]);
            return count($field_A) === count($field_B);
        });

        /// to validate if array values is all unique, example of usage:
        /// 'field' => 'array_unique'
        ///
        Validator::extend('array_unique', function ($attribute, $value) {
            return count($value) === count(array_unique($value));
        });

        Validator::replacer('array_unique', function ($message, $attribute) {
            return str_replace(':attribute', $attribute, 'Each :attribute must be unique.');
        });
    }
}
