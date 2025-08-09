<div>
    <ul class="space-y-2 text-center">  
    <input 
    type="text-red-500"
    class="p-2 rounded-md bg-gray-800 text-teal-200" 
    wire:keydom.enter="addTodo" 
    placeholder="Add a new todo..." 
    wire:model="todo"
    >

    <button 
    class="p-2 bg-red-600 rounded-md text-red"     
    wire:click="addTodo">Add Todo</button>
    <ul>
    @if(count($todos) > 0)
        @foreach($todos as $todo)
            <li>{{ $todo }}</li>
        @endforeach
    @else
        <li class="text-gray-400 italic">No todos yet</li>
    @endif
</ul>
</div>