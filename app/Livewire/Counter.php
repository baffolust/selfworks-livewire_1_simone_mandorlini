<?php

namespace App\Livewire;

use Livewire\Component;

class Counter extends Component
{

    public string $title;
    public int $count;
    public int $myNumber;

    public function mount(string $title, int $count, int $myNumber){
        $this->title = $title;
        $this->count = $count;
        $this->myNumber = $myNumber;
    }


    public function increment(){
        $this->count++;
    }

    public function decrement(){
        $this->count--;
    }

    public function incrementByNumber(){
        $this->count += $this->myNumber;
    }

    public function decrementByNumber(){
        $this->count -= $this->myNumber;
    }

    public function render()
    {
        return view('livewire.counter');
    }
}
