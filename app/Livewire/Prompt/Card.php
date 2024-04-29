<?php

namespace App\Livewire\Prompt;

use App\Attributes\ExtPromptCard;
use App\Helpers\ExtensionReflection;
use App\Models\Prompt;
use Livewire;
use Livewire\Component;

class Card extends Component
{
    // component param
    public Prompt $prompt;

    // assign inside
    public bool $detail = false;
    public string $class;
    public array $render_extension_components = [];

    public function mount()
    {
        $this->load_extension_components();
    }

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
        if ($this->detail) {
            return view('livewire.prompt.card-detail');
        }
        return view('livewire.prompt.card');
    }

    private function load_extension_components()
    {
        $active_extension = ExtensionReflection::GetActiveExtensionsClasses();

        foreach ($active_extension as $extension) {
            foreach (ExtensionReflection::GetExtensionClassWithAttribute($extension, ExtPromptCard::class) as $class) {
                Livewire::component($class['livewire_class'], $class['class']);
                $this->render_extension_components[] = $class['livewire_class'];
            }
        }
    }
}
