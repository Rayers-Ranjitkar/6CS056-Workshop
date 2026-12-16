@props(['type' => 'success'])

@if(session($type))

    <div class="mb-4 p-4 rounded-md border border-green-300
                bg-green-50 text-green-700">

        {{ session($type) }}

    </div>

@endif