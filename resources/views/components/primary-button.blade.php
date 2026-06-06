<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn-accent text-sm px-5 py-2.5']) }}>
    {{ $slot }}
</button>
