<x-app-layout>

<div class="max-w-2xl mx-auto text-center p-8">

    <h2 class="text-2xl font-bold mb-6">
        {{ $question['question'] }}
    </h2>

    <form method="POST" action="{{ route('quiz.answer') }}">
        @csrf

        <div class="grid gap-4">

            @foreach($question['answers'] as $answer)
                <button name="answer"
                        value="{{ $answer }}"
                        class="p-4 bg-gray-200 rounded-lg hover:bg-green-400 hover:text-white transition text-lg">
                    {{ $answer }}
                </button>
            @endforeach

        </div>

    </form>

    <div class="mt-6">
        Score: {{ session('score') }} |
        Streak: 🔥 {{ session('streak') }}
    </div>

</div>

</x-app-layout>