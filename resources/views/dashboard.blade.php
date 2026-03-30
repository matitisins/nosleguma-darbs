<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-10 text-center md:text-left">
                <h1 class="text-4xl font-black text-slate-900">Ready for a challenge?</h1>
                <p class="text-slate-500 mt-2 text-lg font-medium">Pick a category and climb the leaderboard.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($topics as $topic)
                    <div class="group relative bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-200 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 overflow-hidden">
                        <div class="absolute -top-4 -right-4 opacity-[0.03] group-hover:opacity-10 transition-opacity">
                             <img src="{{ asset('images/logo.png') }}" class="w-32 h-32">
                        </div>
                        
                        <h3 class="text-2xl font-black text-slate-800 mb-1">{{ $topic['name'] }}</h3>
                        <p class="text-slate-400 text-sm mb-8 font-bold">10 QUESTIONS • MIXED</p>

                        <form action="{{ route('quiz.start') }}" method="POST">
                            @csrf
                            <input type="hidden" name="category_id" value="{{ $topic['id'] }}">
                            <input type="hidden" name="topic_name" value="{{ $topic['name'] }}">
                            
                            <div class="space-y-5">
                                <div>
                                    <label class="text-[10px] uppercase font-black text-slate-400 tracking-widest ml-1">Difficulty</label>
                                    <select name="difficulty" class="w-full mt-1.5 rounded-2xl border-slate-200 bg-slate-50 text-slate-700 font-bold focus:ring-indigo-500 focus:border-indigo-500 py-3">
                                        <option value="easy">Easy</option>
                                        <option value="medium">Medium</option>
                                        <option value="hard">Hard</option>
                                    </select>
                                </div>
                                
                                <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black shadow-lg shadow-indigo-200 transition-all flex items-center justify-center gap-3 active:scale-95">
                                    START PLAYING
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                </button>
                            </div>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>