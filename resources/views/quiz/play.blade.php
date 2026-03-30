<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen" x-data="quizApp()">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-[3rem] shadow-xl overflow-hidden border border-slate-100">
                
                <div class="h-2 bg-slate-100">
                    <div class="h-full bg-indigo-600 transition-all duration-500" 
                         :style="`width: ${((currentIndex + 1) / questions.length) * 100}%` "></div>
                </div>

                <div class="p-10">
                    <div class="flex justify-between items-center mb-10">
                        <div class="bg-indigo-50 px-6 py-2 rounded-2xl">
                            <span class="text-indigo-600 font-black text-2xl" x-text="score">0</span>
                            <span class="text-indigo-300 text-xs font-bold uppercase ml-1 tracking-widest">Score</span>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $topic_name }}</p>
                            <p class="text-xl font-black text-slate-800 capitalize">{{ $difficulty }}</p>
                        </div>
                    </div>

                    <template x-if="!quizFinished">
                        <div>
                            <div class="mb-8">
                                <span class="text-slate-300 font-black text-sm uppercase tracking-widest">Question <span x-text="currentIndex + 1"></span> of 10</span>
                                <h2 class="text-3xl font-black text-slate-900 mt-2 leading-tight" x-html="currentQuestion.question"></h2>
                            </div>

                            <div class="grid grid-cols-1 gap-4">
                                <template x-for="(answer, index) in currentQuestion.answers" :key="index">
                                    <button 
                                        @click="selectAnswer(answer)"
                                        :disabled="answered"
                                        :class="{
                                            'border-slate-200 hover:border-indigo-500 hover:bg-indigo-50': !answered,
                                            'bg-green-100 border-green-500 text-green-700': answered && answer === currentQuestion.correct,
                                            'bg-red-100 border-red-500 text-red-700': answered && selectedAnswer === answer && answer !== currentQuestion.correct,
                                            'opacity-50 cursor-not-allowed': answered
                                        }"
                                        class="w-full p-6 text-left border-2 rounded-2xl transition-all duration-200 group flex justify-between items-center"
                                    >
                                        <span class="text-lg font-bold" x-html="answer"></span>
                                        <div class="w-6 h-6 rounded-full border-2 border-slate-200 group-hover:border-indigo-500 flex items-center justify-center">
                                            <div class="w-2 h-2 rounded-full bg-indigo-500 opacity-0 group-hover:opacity-100"></div>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>

                    <template x-if="quizFinished">
                        <div class="text-center py-10">
                            <div class="w-24 h-24 bg-indigo-600 rounded-3xl mx-auto flex items-center justify-center rotate-12 shadow-xl shadow-indigo-200 mb-8">
                                <img src="{{ asset('images/logo.png') }}" class="w-12 h-12 invert">
                            </div>
                            <h2 class="text-4xl font-black text-slate-900 mb-2">Quiz Complete!</h2>
                            <p class="text-slate-500 font-medium mb-8">You scored <span class="text-indigo-600 font-black" x-text="score"></span> points.</p>
                            
                            <a href="{{ route('leaderboard') }}" class="inline-block px-10 py-4 bg-slate-900 text-white rounded-2xl font-black hover:bg-slate-800 transition-colors shadow-lg">
                                VIEW LEADERBOARD
                            </a>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <script>
        function quizApp() {
            return {

                questions: @json($localQuestions),
                currentIndex: 0,
                score: 0,
                answered: false,
                selectedAnswer: null,
                quizFinished: false,

                get currentQuestion() {
                    if (this.questions && this.questions[this.currentIndex]) {
                        return this.questions[this.currentIndex];
                    }
                    return { question: 'Loading...', answers: [], correct: '' };
                },

                selectAnswer(answer) {
                    this.answered = true;
                    this.selectedAnswer = answer;

                    if (answer === this.currentQuestion.correct) {
                        this.score += 100;
                    }

                    setTimeout(() => {
                        if (this.currentIndex < this.questions.length - 1) {
                            this.currentIndex++;
                            this.answered = false;
                            this.selectedAnswer = null;
                        } else {
                            this.finishQuiz();
                        }
                    }, 1500);
                },

                finishQuiz() {
                    this.quizFinished = true;
                    
                    fetch("{{ route('quiz.submit') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            points: this.score,
                            topic: "{{ $topic_name }}",
                            difficulty: "{{ $difficulty }}"
                        })
                    });
                }
            }
        }
    </script>
</x-app-layout>