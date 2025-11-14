@props(['text' => $text, 'target' => $target, 'class' => ''])

<button 
    class="btn btn-primary box-shadow-5 px-2 mb-1 {{ $class }}" 
    type="button" 
    aria-haspopup="true" 
    data-toggle="modal" 
    data-target="{{ $target }}" 
    aria-expanded="true">
    {{ $text }}
</button>
