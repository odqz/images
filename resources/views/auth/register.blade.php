<x-layout>
    <form action="{{ route('register') }}" method="post">
        @csrf
        <div class="field">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" max="255" required placeholder="John Doe">
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" max="255" required placeholder="johnd@example.com">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" min="8" max="255" required placeholder="************">
        </div>
        <div class="action">
            <button type="submit">Create account</button>
        </div>
    </form>
</x-layout>