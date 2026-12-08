<x-layout>
    <x-form title="Register an account" subtitle="Start tracking your ideas today.">
        <form action="/register" method="POST" class="mt-18 space-y-4">
            @csrf

            <x-form.field label="Name" name="name" />
            <x-form.field label="Email" name="email" type="email" />
            <x-form.field label="Password" name="password" type="password" />

            <button data-test="register-button" type="submit" class="btn mt-2 h-10 w-full">Create Account</button>
        </form>
    </x-form>
</x-layout>
