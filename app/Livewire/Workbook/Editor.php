<?php

namespace App\Livewire\Workbook;

use App\Livewire\Forms\WorkbookForm;
use App\Models;
use Livewire\Component;

class Editor extends Component
{
    public Models\Workbook $workbook;
    public WorkbookForm $form;

    // component params
    public string $workbook_id;

    // delete modal
    public bool $delete_modal = false;

    public bool $is_saved = false;

    public function toggle_delete_modal(): void
    {
        $this->delete_modal = !$this->delete_modal;
    }

    public function mount(): void
    {
        $this->fetch_workbook();
    }

    protected function fetch_workbook(): void
    {
        if (!isset($this->workbook_id)) return;

        $this->workbook = Models\Workbook::findOrFail($this->workbook_id);
        $this->form->fill($this->workbook);
    }

    public function update_workbook(): void
    {
        $validated = $this->form->validate();

        $this->workbook->fill($validated);
        $this->workbook->save();
        $this->is_saved = true;
    }

    public function delete_workbook(): void
    {
        $this->workbook->delete();
        $this->redirect(route('workbook'), navigate: true);
    }

    public function render()
    {
        return view('livewire.workbook.editor');
    }
}
