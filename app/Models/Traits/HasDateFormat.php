<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Casts\Attribute;

/**
 * Trait HasDateFormat
 *
 * This trait provides methods for formatting date attributes in different date formats.
 *
 * @package App\Models\Traits
 */
trait HasDateFormat {
    public function updatedAtLong(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->convertToLongDate($this->updated_at)
        );
    }

    public function updatedAtShort(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->convertToShortDate($this->updated_at)
        );
    }

    public function createdAtLong(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->convertToLongDate($this->created_at)
        );
    }

    public function createdAtShort(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->convertToShortDate($this->created_at)
        );
    }

    public function convertToLongDate(string $date): string
    {
        return date_format(date_create($date), "j M Y H:i");
    }

    public function convertToShortDate(string $date): string
    {
        return date_format(date_create($date), "j M Y");
    }
}
