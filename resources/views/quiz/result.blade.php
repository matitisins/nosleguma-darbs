<x-app-layout>

<div class="text-center p-12">

    <h1 class="text-4xl font-bold mb-6">
        Game Over
    </h1>

    <p class="text-xl mb-6">
        Final Score: {{ session('score') }}
    </p>

    <a href="{{ route('home') }}"
       class="px-6 py-3 bg-blue-500 text-white rounded-lg">
        Play Again
    </a>

</div>

</x-app-layout>