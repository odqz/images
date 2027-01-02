<x-layout>
    @php
        $splitPath = explode('/', Route::current()->path);
        array_splice($splitPath, count($splitPath) - 1, count($splitPath) - 1);
    @endphp

    <div class="action-container">
        <a href="{{route('items.path', ['path' => join('/', $splitPath)])}}">< Back</a>
        <button onclick="openModal('createItemModal')">Add Item</button>
    </div>
    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Path</th>
                <th>Status</th>
                <th>Create Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <td>
                        <a href="{{route('items.path', ['path' => $item->item_path])}}">{{$item->item_name}}</a>
                    </td>
                    <td>{{$item->item_path}}</td>
                    <td>{{$item->item_status->label()}}</td>
                    <td>{{$item->item_create_date}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-layout>
<x-items.create />