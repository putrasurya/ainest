<?php

namespace App\Livewire\Forms;

use App\Models\Workbook;
use Livewire\Attributes\Rule;
use Livewire\Form;

class WorkbookForm extends Form
{
    #[Rule('required|max:100')]
    public string $title;

    #[Rule('required|max:5000')]
    public string $content;
}
