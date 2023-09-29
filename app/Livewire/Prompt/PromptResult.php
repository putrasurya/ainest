<?php

namespace App\Livewire\Prompt;

use App\Models\Prompt;
use Livewire\Component;

class PromptResult extends Component
{
    // component param
    public Prompt $prompt;

    // route param
    public string $id;
    public string $history_id;
    public string $result = <<<END
Sure thing! Let's continue with our example of students and courses to explain "ON UPDATE CASCADE."

Imagine you have that same relationship between the "Students" and "Courses" tables. You have a student named John who is enrolled in a course called "Math."

Now, let's say John's student ID changes for some reason (maybe a typo was corrected in the database), and you need to update his student ID in the "Students" table.

If you have "ON UPDATE CASCADE" set up, it means that when you update John's student ID in the "Students" table, it will automatically update any related records in the "Courses" table that have his old student ID. So, it ensures that all references to John in the database are updated to match his new student ID.

In simpler terms, "ON UPDATE CASCADE" helps you maintain consistency in your database. If some information changes in one place, it automatically updates all the related information in other places, so everything stays accurate and connected.

So, it's like a rule that says, "If you change something about a student, make sure that change ripples through and updates everywhere that student's information is used."';
END;

    public function mount()
    {
        // get history
    }

    public function render()
    {
        return view('livewire.prompt.prompt-result');
    }
}
