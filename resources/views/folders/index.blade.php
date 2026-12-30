<x-layout>
    <!-- <p>You Sir, are a fish.</p>
    <img src="{{ asset('fish.jpg') }}" alt=""> -->

    <div class="folders">
        @foreach($folders as $folder)
            <div class="folder">
                <h2>{{ ucfirst($folder->folder_name) }}</h2>
                <p>{{ $folder->folder_create_date }}</p>
                <p>{{ $folder->folder_status }}</p>
                <p>{{ $folder->folder_path }}</p>
            </div>
        @endforeach
    </div>
</x-layout>