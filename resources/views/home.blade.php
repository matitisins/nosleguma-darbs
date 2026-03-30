<x-app-layout>

<style>
body {
    background: linear-gradient(135deg,#0f172a,#1e293b);
    color:white;
}

.game-container {
    max-width:900px;
    margin:auto;
    text-align:center;
    padding-top:40px;
}

.title {
    font-size:48px;
    font-weight:800;
    margin-bottom:10px;
}

.subtitle {
    opacity:.7;
    margin-bottom:40px;
}

.mode-grid {
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
}

.mode-card {
    background:rgba(255,255,255,0.05);
    border-radius:20px;
    padding:30px;
    transition:.25s;
    border:1px solid rgba(255,255,255,.1);
}

.mode-card:hover {
    transform:translateY(-8px) scale(1.03);
    background:rgba(255,255,255,0.08);
}

.play-btn {
    margin-top:15px;
    background:#22c55e;
    padding:12px 25px;
    border-radius:10px;
    text-decoration:none;
    color:white;
    font-weight:bold;
    display:inline-block;
}

.play-btn:hover {
    background:#16a34a;
}

.leaderboard {
    margin-top:60px;
    background:rgba(0,0,0,.25);
    padding:20px;
    border-radius:15px;
}
</style>

<div class="game-container">

    <div class="title">🎮 Quizzinho</div>
    <div class="subtitle">
        Train your memory. Beat the leaderboard. Survive the quiz.
    </div>

    <h2>Choose Game Mode</h2>

    <div class="mode-grid">

        <!-- Classic -->
        <div class="mode-card">
            <h3>🧠 Classic Mode</h3>
            <p>Answer questions and earn points.</p>

            <a href="{{ route('quiz.start','classic') }}"
               class="play-btn">
               Play
            </a>
        </div>

        <!-- Survive -->
        <div class="mode-card">
            <h3>🔥 Survive Mode</h3>
            <p>1 wrong answer = GAME OVER.</p>

            <a href="{{ route('quiz.start','infinite') }}"
               class="play-btn">
               Survive
            </a>
        </div>

        <!-- Practice -->
        <div class="mode-card">
            <h3>🎯 Practice</h3>
            <p>Relaxed learning without pressure.</p>

            <a href="{{ route('quiz.start','classic') }}"
               class="play-btn">
               Practice
            </a>
        </div>

    </div>

    <div class="leaderboard">
        <h2>🏆 Leaderboard</h2>
        <p>(Scores will appear here soon)</p>
    </div>

</div>

</x-app-layout>