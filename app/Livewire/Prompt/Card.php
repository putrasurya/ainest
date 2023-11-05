<?php

namespace App\Livewire\Prompt;

use App\Models\Prompt;
use Livewire\Component;

class Card extends Component
{
    // component param
    public Prompt $prompt;

    // assign inside
    public bool $detail = false;
    public string $class;

    public function set_feature_ai()
    {
        $this->prompt->is_featured = true;
        $this->prompt->save();
    }

    public function unset_feature_ai()
    {
        $this->prompt->is_featured = null;
        $this->prompt->save();
    }

    public function render()
    {
        return view('livewire.prompt.card');
    }
}
