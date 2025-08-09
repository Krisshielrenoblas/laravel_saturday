<?php
namespace App\Livewire;

use Livewire\Component;

class Todo extends Component
{
    public $todos = [];
    public $todo = "";

    public function addTodo()
    {
        $this->todos[] = $this->todo;   
        $this->reset('todo');
    }
    public function removeTodo($index)
    {
        $cleanTodo = trim($this->todo);

    if ($cleanTodo === "") {
        $this->errorMessage = "⚠ Please enter a valid todo.";
        return;
    }

    $this->todos[] = $cleanTodo;
    $this->todo = "";
    $this->errorMessage = "";
        unset($this->todos[$index]);
        $this->todos = array_values($this->todos); // Re-index the array
    }

    public function render()
    {
        return view('livewire.todo');
    }
}
        