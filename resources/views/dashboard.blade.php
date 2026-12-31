<x-layout>
    <p>You Sir, are a fish.</p>
    <img src="{{ asset('fish.jpg') }}" alt="">
</x-layout>

<!-- <table class="items">
    <thead>
        <tr>
            <th>Name</th>
            <th>Status</th>
            <th>Path</th>
            <th>Create Date</th>
        </tr>
    </thead>
    <tbody>
        foreach here
        <tr class="item">
            <td>
                <a href=""></a>
            </td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </tbody>
</table> -->

@foreach($items as $item)
    <p>{{ $item->item_name }}</p>

    <img src="{{ asset('storage/user_1/' . $item->item_path) }}" alt="" class="item-img">
@endforeach