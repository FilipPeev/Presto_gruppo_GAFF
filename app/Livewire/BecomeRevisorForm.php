<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use App\Mail\BecomeRevisor;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class BecomeRevisorForm extends Component
{
    #[Validate]
    public $name;
    #[Validate]
    public $email;
    #[Validate]
    public $motivation;

    protected function rules()
    {
        return [
            'name' => 'required|min:2|max:150',
            'email' => 'required|email',
            'motivation' => 'required|min:10',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Il campo nome è obbligatorio',
            'name.min' => 'Il campo nome deve essere di almeno :min caratteri',
            'name.max' => 'Il campo nome deve essere di massimo :max caratteri',
            'email.required' => 'Il campo email è obbligatorio',
            'email.email' => 'Devi inserire un indirizzo email valido',
            'motivation.required' => 'Il campo motivazione è obbligatorio',
            'motivation.min' => 'Il campo motivazione deve essere di almeno :min caratteri',
        ];
    }

    public function mount()
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    public function submit()
    {
        
        $this->validate();

        // Creare un utente "fittizio" per rappresentare la richiesta
        $user = Auth::user();
        $user->name = $this->name;
        $user->email = $this->email;
        $user->motivation = $this->motivation;

        
        Mail::to('admin@example.com')->send(new BecomeRevisor($user));

       
        $this->reset(['name', 'email', 'motivation']);

        
        session()->flash('message', 'Richiesta inviata con successo! Ti contatteremo a breve.');
    }
    

       
    
    
    public function render()
    {
     

        return view('livewire.become-revisor-form');
    }
}
