<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Your Quizzinho Statistics') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __("Track your learning progress and high scores.") }}
        </p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
        <div class="bg-blue-50 p-4 rounded-xl border border-blue-100">
            <div class="text-blue-600 text-xs font-bold uppercase tracking-widest">Total Points</div>
            <div class="text-2xl font-black text-blue-900">{{ number_format($stats['total_points']) }}</div>
        </div>

        <div class="bg-green-50 p-4 rounded-xl border border-green-100">
            <div class="text-green-600 text-xs font-bold uppercase tracking-widest">Games Played</div>
            <div class="text-2xl font-black text-green-900">{{ $stats['games_played'] }}</div>
        </div>

        <div class="bg-purple-50 p-4 rounded-xl border border-purple-100">
            <div class="text-purple-600 text-xs font-bold uppercase tracking-widest">Personal Best</div>
            <div class="text-2xl font-black text-purple-900">{{ number_format($stats['best_score']) }}</div>
        </div>
    </div>

    <div class="mt-8">
        <h3 class="text-sm font-bold text-gray-700 uppercase mb-4">Last 5 Games</h3>
        <div class="bg-gray-50 rounded-lg overflow-hidden">
            @forelse($stats['recent_scores'] as $score)
                <div class="flex justify-between items-center p-3 border-b border-gray-200 last:border-0">
                    <div>
                        <span class="font-bold text-gray-800">{{ $score->topic }}</span>
                        <span class="text-xs text-gray-500 ml-2">({{ ucfirst($score->difficulty) }})</span>
                    </div>
                    <div class="font-mono font-bold text-blue-600">+{{ $score->points }}</div>
                </div>
            @empty
                <div class="p-4 text-center text-gray-500 text-sm italic">No games played yet. Go train!</div>
            @endforelse
        </div>
    </div>
</section>