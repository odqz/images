<!-- The modal for creating an item -->
<div id="createItemModal" class="modal">
    <div class="content">
        <h1>Add Item</h1>
        <form action="{{route('items.store')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="field">
                <label for="item_name">Name</label>
                <input type="text" name="item_name" id="item_name" max="50" required placeholder="Enter a name here...">
            </div>
            <div class="field">
                <label for="item_status">Status</label>
                <select name="item_status" id="item_status">
                    <option value="" selected disabled>Choose an option</option>
                    <option value="public">Public</option>
                    <option value="private">Private</option>
                </select>
            </div>
            <div class="field">
                <label for="item_image">Image (Leave empty for directory)</label>
                <input type="file" name="item_image" id="item_image">
            </div>
            <div class="actions">
                <button type="button" onclick="closeModal('createItemModal')">Close</button>
                <button type="submit">Add item</button>
            </div>
        </form>
    </div>
</div>