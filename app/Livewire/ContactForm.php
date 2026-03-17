<?php

namespace App\Livewire;

use App\Models\Submission;
use Livewire\Attributes\Rule;
use Livewire\Component;

class ContactForm extends Component
{
    #[Rule('required|min:2')]
    public string $name = '';

    #[Rule('required|email')]
    public string $email = '';

    #[Rule('nullable|string|max:255')]
    public string $subject = '';

    #[Rule('required|min:10')]
    public string $message = '';

    public bool $isSubmitted = false;

    public function submit()
    {
        $this->validate();

        Submission::create([
            'name' => $this->name,
            'email' => $this->email,
            'subject' => $this->subject,
            'message' => $this->message,
        ]);

        $this->isSubmitted = true;
        $this->reset(['name', 'email', 'subject', 'message']);
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
