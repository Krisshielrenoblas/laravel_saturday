<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{

    public $count = 0;

    public function increment()
    {
        $this->count++;
    }

    public function decrement(){

         if($this->count <= 0) {
            return;
         } // Prevent decrementing below zero
        $this->count--;
    }   
    public function render()
    {
        return view('Livewire.counter');
    }
}
