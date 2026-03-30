<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-2xl text-gray-900 leading-tight">
                Leaderboard
            </h2>
            <a href="{{ route('quiz.home') }}" class="px-4 py-2 rounded-2xl bg-gray-900 text-white hover:bg-black transition">
                Back
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white shadow rounded-3xl p-6 sm:p-8">
                <form method="GET" action="{{ route('leaderboard') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="rounded-2xl border p-4">
                        <div class="text-sm text-gray-500 mb-2">Topic</div>
                        <select name="topic_id" class="w-full rounded-xl border-gray-300">
                            <option value="">All</option>
                            @foreach($topics as $t)
                                <option value="{{ $t->id }}" @selected(($filters['topic_id'] ?? '') == $t->id)>{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="rounded-2xl border p-4">
                        <div class="text-sm text-gray-500 mb-2">Difficulty</div>
                        <select name="difficulty" class="w-full rounded-xl border-gray-300">
                            <option value="">All</option>
                            <option value="easy" @selected(($filters['difficulty'] ?? '') === 'easy')>Easy</option>
                            <option value="medium" @selected(($filters['difficulty'] ?? '') === 'medium')>Medium</option>
                            <option value="hard" @selected(($filters['difficulty'] ?? '') === 'hard')>Hard</option>
                        </select>
                    </div>

                    <div class="rounded-2xl border p-4">
                        <div class="text-sm text-gray-500 mb-2">Mode</div>
                        <select name="mode" class="w-full rounded-xl border-gray-300">
                            <option value="">All</option>
                            <option value="classic" @selected(($filters['mode'] ?? '') === 'classic')>Classic</option>
                            <option value="survive" @selected(($filters['mode'] ?? '') === 'survive')>Survive</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button class="w-full py-3 rounded-2xl bg-gray-900 text-white font-semibold hover:bg-black transition">
                            Filter
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow rounded-3xl overflow-hidden">
                <div class="p-6 sm:p-8 border-b">
                    <div class="text-sm text-gray-500">Top 50 runs</div>
                    <div class="text-xl font-semibold text-gray-900">Best Scores</div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr class="text-left">
                                <th class="py-3 px-6">#</th>
                                <th class="py-3 px-6">Player</th>
                                <th class="py-3 px-6">Topic</th>
                                <th class="py-3 px-6">Difficulty</th>
                                <th class="py-3 px-6">Mode</th>
                                <th class="py-3 px-6">Answered</th>
                                <th class="py-3 px-6">Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($top as $i => $run)
                                <tr class="border-t hover:bg-gray-50 transition">
                                    <td class="py-3 px-6 font-semibold">{{ $i + 1 }}</td>
                                    <td class="py-3 px-6">
                                        <div class="flex items-center gap-3">
                                            @if($run->user->avatarUrl())
                                                <img src="{{ $run->user->avatarUrl() }}" class="w-9 h-9 rounded-full object-cover" />
                                            @else
                                                <div class="w-9 h-9 rounded-full bg-gray-200"></div>
                                            @endif
                                            <div class="font-semibold text-gray-900">{{ $run->user->displayName() }}</div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-6">{{ $run->topic->name ?? '-' }}</td>
                                    <td class="py-3 px-6">{{ strtoupper($run->difficulty) }}</td>
                                    <td class="py-3 px-6">{{ strtoupper($run->mode) }}</td>
                                    <td class="py-3 px-6">{{ $run->questions_answered }}</td>
                                    <td class="py-3 px-6 text-lg font-black">{{ $run->score }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-10 px-6 text-center text-gray-600">
                                        No scores yet. Play a game to appear here!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>