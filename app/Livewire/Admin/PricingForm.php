<?php

namespace App\Livewire\Admin;

use App\Enums\WebConfigEnum;
use App\Helpers\Helper;
use App\Helpers\WebConfig;
use App\Livewire\Forms\TokenPricingForm;
use App\Models\TokenPricing;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Config;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

class PricingForm extends Component
{
    public TokenPricingForm $form;

    // assigned internal
    public string $page_title = '';
    public string $submit_text = '';
    #[Locked]
    public bool $is_updating = false;

    // route param
    public string $token_id;

    public function mount(): void
    {
        $this->determine_texts();
        $this->determine_if_is_update();
    }

    private function determine_texts(): void
    {
        if (Route::is('admin.pricing.add')) {
            $this->page_title = 'Add New Pricing';
            $this->submit_text = 'Create Pricing';
            $this->is_updating = false;
        }
        if (Route::is('admin.pricing.edit')) {
            $this->page_title = 'Edit Pricing';
            $this->submit_text = 'Update Pricing';
            $this->is_updating = true;
        }
    }

    private function determine_if_is_update(): void
    {
        if (!Route::is('admin.pricing.edit')) return;
        $token = TokenPricing::findOrFail($this->token_id);
        $this->form->setForm($token);
    }

    public function submit(): void
    {
        if (Helper::IsSettingsLocked()) return;

        if (false === $this->is_updating) {
            $token = $this->form->store();
            $this->redirect(route('admin.pricing.edit', ['token_id' => $token->id]), navigate: true);
        }

        if (true === $this->is_updating) {
            $this->form->update();
        }
    }

    public function deactivate(): void
    {
        if (Helper::IsSettingsLocked()) return;
        if (!$this->is_updating) return;

        $this->form->model->delete();
        $this->redirect(route('admin.pricing'), navigate: true);
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.admin.pricing-form');
    }
}
