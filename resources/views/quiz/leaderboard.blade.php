<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-[3rem] shadow-xl p-10 border border-slate-100">
                
                <div class="flex flex-col md:flex-row justify-between items-center mb-12 gap-6">
                    <div>
                        <h2 class="text-4xl font-black text-slate-900 tracking-tight">Leaderboard</h2>
                        <div class="flex items-center gap-2 text-slate-500 mt-1">
                            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                            <span class="font-bold text-sm uppercase tracking-tighter">Live Rankings</span>
                        </div>
                    </div>

                    <div class="flex bg-slate-100 p-1.5 rounded-2xl border border-slate-200 shadow-inner">
                        @foreach(['All', 'easy', 'medium', 'hard'] as $diff)
                            <a href="{{ route('leaderboard', ['topic' => $currentTopic, 'difficulty' => $diff]) }}" 
                               class="px-6 py-2.5 rounded-xl text-sm font-black transition-all {{ $currentDiff == $diff ? 'bg-white text-indigo-600 shadow-md' : 'text-slate-400 hover:text-slate-600' }}">
                                {{ ucfirst($diff) }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="relative mb-12">
                    <div class="flex overflow-x-auto py-2 gap-3 no-scrollbar custom-slider snap-x">
                        <a href="{{ route('leaderboard', ['topic' => 'Global', 'difficulty' => $currentDiff]) }}" 
                           class="flex-none snap-start px-8 py-3 rounded-2xl font-bold transition-all {{ $currentTopic == 'Global' ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-200' : 'bg-white border border-slate-200 text-slate-500 hover:bg-slate-50' }}">
                            Global
                        </a>
                        @foreach($availableTopics as $topic)
                            <a href="{{ route('leaderboard', ['topic' => $topic['name'], 'difficulty' => $currentDiff]) }}" 
                               class="flex-none snap-start px-8 py-3 rounded-2xl font-bold transition-all {{ $currentTopic == $topic['name'] ? 'bg-indigo-600 text-white shadow-xl shadow-indigo-200' : 'bg-white border border-slate-200 text-slate-500 hover:bg-slate-50' }}">
                                {{ $topic['name'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="bg-slate-50 rounded-[2.5rem] p-4 border border-slate-100">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="text-[11px] uppercase tracking-[0.2em] text-slate-400 font-black">
                                <th class="px-8 py-6">Rank</th>
                                <th class="px-8 py-6">Player</th>
                                <th class="px-8 py-6">Topic</th>
                                <th class="px-8 py-6 text-right">Points</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($scores as $index => $score)
                            <tr class="group hover:bg-white hover:shadow-lg transition-all duration-200 rounded-2xl">
                                <td class="px-8 py-6">
                                    @php $rank = $scores->firstItem() + $index; @endphp
                                    <span class="text-2xl font-black {{ $rank <= 3 ? 'text-indigo-600' : 'text-slate-300' }}">
                                        #{{ $rank }}
                                    </span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 rounded-2xl overflow-hidden bg-indigo-100 border border-indigo-200 flex items-center justify-center shadow-sm">
                                            @if($score->user->profile_photo_path)
                                                <img src="{{ asset('storage/'.$score->user->profile_photo_path) }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="text-indigo-600 font-black text-lg">{{ strtoupper(substr($score->user->name, 0, 1)) }}</span>
                                            @endif
                                        </div>
                                        <a href="#" class="font-black text-slate-700 text-lg hover:text-indigo-600 transition-colors">
                                            {{ $score->user->name }}
                                        </a>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <span class="px-4 py-1.5 rounded-full bg-slate-200 text-[10px] font-black text-slate-500 uppercase tracking-wider">
                                        {{ $score->topic }}
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <span class="text-2xl font-black text-slate-900 tracking-tighter">{{ number_format($score->points) }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="py-20 text-center font-bold text-slate-400">No records found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-8 px-4">{{ $scores->links() }}</div>
            </div>
        </div>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .custom-slider::-webkit-scrollbar { height: 4px; }
        .custom-slider::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    </style>
</x-app-layout>