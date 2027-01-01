<x-layout>
    @php
        $splitPath = explode('/', Route::current()->path);
        array_splice($splitPath, count($splitPath) - 1, count($splitPath) - 1);
    @endphp

    <a href="{{route('items.path', ['path' => join('/', $splitPath)])}}">< Back</a>
    <div class="item-img">
        <img src="{{asset('storage/'. $item->item_path)}}" alt="">
        <h2>{{ $item->item_name }}</h2>
    </div>
</x-layout>