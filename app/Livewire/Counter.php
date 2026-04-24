<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{

    public string $title;
    public int $count;
    public int $myNumber;

    public function mount(string $title, int $count){
        $this->title = $title;
        $this->count = $count;
    }


    public function increment(){
        $this->count++;
    }

    public function decrement(){
        $this->count--;
    }

    public function render()
    {
        return view('livewire.counter');
    }
}
