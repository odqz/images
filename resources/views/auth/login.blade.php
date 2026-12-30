<x-layout>
    <form action="{{ route('login') }}" method="post">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" max="255" required placeholder="johnd@example.com">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" min="8" max="255" required placeholder="************">
        </div>
        <div class="action">
            <button type="submit">Sign in</button>
        </div>
    </form>

    @error('email')
        <div class="errors">
            <p>{{ $message }}</p>
        </div>
    @enderror
</x-layout>