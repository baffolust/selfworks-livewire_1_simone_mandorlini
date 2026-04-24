<div>
    <h5>{{$title}}</h5>
    <h1>{{$count}}</h1>
    <div class="my-2">
        <button wire:click="increment" class="btn btn-primary counter-button">+</button>
        <button wire:click="decrement" class="btn btn-danger counter-button">-</button>
    </div>
    <div class="my-2">
        <button wire:click="incrementByNumber" class="btn btn-primary counter-button">+{{$myNumber}}</button>
        <button wire:click="decrementByNumber" class="btn btn-danger counter-button">-{{$myNumber}}</button>
    </div>
</div>
