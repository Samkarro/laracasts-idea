<nav class="border-b border-border px-6">
    <div class="max-w-7xl mx-auto h-16 flex items-center justify-between">
        <div>
            <a href="/" class="flex items-center gap-1">
                <img src="/images/logo.png" width="70" alt="Idea logo"></img>
                <p class=" font-mono font-bold">Samkarro</p>
            </a>
        </div>

        @guest
            <div class="flex gap-x-5">
                <a href="/login">Sign in</a>
                <a href="/register" class="btn">Register</a>
            </div>
        @endguest

        @auth
            <div class="flex gap-x-5">
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="btn" data-test="logout-button">Log out</button>
                </form>
            </div>
        @endauth

    </div>
</nav>
