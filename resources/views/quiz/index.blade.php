<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-12 text-center">
                <h2 class="text-5xl font-black text-gray-900 mb-4 tracking-tighter">Choose Your Challenge</h2>
                <p class="text-gray-500 text-lg font-medium">Pick a topic and difficulty to start earning points.</p>
            </div>

            <form action="{{ route('quiz.start') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                    @foreach($topics as $topic)
                    <label class="relative group cursor-pointer">
                        <input type="radio" name="category_id" value="{{ $topic['id'] }}" class="peer hidden" required>
                        <input type="hidden" name="topic_name" value="{{ $topic['name'] }}">
                        
                        <div class="h-full p-6 bg-white border-2 border-gray-100 rounded-3xl transition-all peer-checked:border-blue-500 peer-checked:bg-blue-50 group-hover:shadow-xl">
                            <div class="w-12 h-12 bg-blue-100 rounded-2xl mb-4 flex items-center justify-center text-blue-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                            </div>
                            <h3 class="font-black text-gray-800 text-lg">{{ $topic['name'] }}</h3>
                        </div>
                    </label>
                    @endforeach
                </div>

                <div class="max-w-2xl mx-auto bg-white p-8 rounded-3xl shadow-sm border border-gray-100">
                    <h4 class="text-center font-black text-gray-400 uppercase tracking-widest text-xs mb-6">Select Difficulty</h4>
                    <div class="flex justify-center gap-4">
                        @foreach(['easy', 'medium', 'hard'] as $level)
                        <label class="cursor-pointer">
                            <input type="radio" name="difficulty" value="{{ $level }}" class="peer hidden" {{ $level == 'medium' ? 'checked' : '' }}>
                            <span class="px-6 py-3 rounded-2xl border-2 border-gray-100 font-bold text-gray-500 transition-all peer-checked:bg-gray-900 peer-checked:text-white peer-checked:border-gray-900 capitalize block">
                                {{ $level }}
                            </span>
                        </label>
                        @endforeach
                    </div>
                    
                    <button type="submit" class="w-full mt-8 bg-blue-600 text-white py-5 rounded-2xl font-black text-xl shadow-lg shadow-blue-200 transition-all hover:bg-blue-700 active:scale-95">
                        START QUIZ
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>