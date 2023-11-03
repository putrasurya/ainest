<?php

namespace App\Livewire\Admin;

use App\Enums\WebConfigEnum;
use App\Helpers\WebConfig;
use App\Livewire\Forms\MembershipPlanForm;
use App\Models\MembershipPlan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Config;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

class PricingForm extends Component
{
    public MembershipPlanForm $form;

    // assigned internal
    public string $page_title = '';
    public string $submit_text = '';
    public bool $quota_words_active = false;
    public bool $quota_words_visible = false;
    public bool $quota_tokens_active = false;
    public bool $quota_tokens_visible = false;
    #[Locked]
    public bool $is_updating = false;

    // route param
    public string $plan_id;

    public function mount(): void
    {
        $this->determine_texts();
        $this->determine_limit_status();
        $this->determine_if_plan_is_update();
    }

    private function determine_texts(): void
    {
        if (Route::is('admin.pricing.add')) {
            $this->page_title = 'Add New Plan';
            $this->submit_text = 'Create Plan';
            $this->is_updating = false;
        }
        if (Route::is('admin.pricing.edit')) {
            $this->page_title = 'Edit Plan';
            $this->submit_text = 'Update Plan';
            $this->is_updating = true;
        }
    }

    private function determine_limit_status(): void
    {
        $this->quota_words_active = WebConfig::Boolean(WebConfigEnum::MembershipQuotaWordLimitEnabled);
        $this->quota_words_visible = WebConfig::Boolean(WebConfigEnum::MembershipQuotaWordLimitVisible);
        $this->quota_tokens_active = WebConfig::Boolean(WebConfigEnum::MembershipQuotaTokenLimitEnabled);
        $this->quota_tokens_visible = WebConfig::Boolean(WebConfigEnum::MembershipQuotaTokenLimitVisible);
    }

    private function determine_if_plan_is_update(): void
    {
        if (!Route::is('admin.pricing.edit')) return;
        $plan = MembershipPlan::findOrFail($this->plan_id);
        $this->form->setForm($plan);
    }

    public function submit(): void
    {
        if (false === $this->is_updating) {
            $plan = $this->form->store();
            $this->redirect(route('admin.pricing.edit', ['plan_id' => $plan->id]), navigate: true);
        }

        if (true === $this->is_updating) {
            $this->form->update();
        }
    }

    public function deactivate(): void
    {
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
