<x-app-layout>

<style>
body {
    background: linear-gradient(135deg, #1f2937, #111827);
    color: #131517;
    font-family: 'Inter', sans-serif;
}

.game-container {
    max-width: 1000px;
    margin: auto;
    text-align: center;
    padding: 60px 20px;
}

.title {
    font-size: 3rem;
    font-weight: 800;
    margin-bottom: 10px;
}

.subtitle {
    color: #101113;
    font-size: 1.2rem;
    margin-bottom: 50px;
}

.mode-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 30px;
    margin-top: 30px;
}

.mode-card {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 20px;
    padding: 35px 25px;
    transition: transform 0.3s ease, background 0.3s ease;
    border: 1px solid rgba(255, 255, 255, 0.1);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
}

.mode-card:hover {
    transform: translateY(-10px) scale(1.05);
    background: rgba(255, 255, 255, 0.08);
}

.mode-card h3 {
    font-size: 1.4rem;
    margin-bottom: 10px;
}

.mode-card p {
    color: #101213;
    font-size: 1rem;
    margin-bottom: 20px;
}

.play-btn {
    background: linear-gradient(90deg, #22c55e, #16a34a);
    padding: 14px 28px;
    border-radius: 12px;
    text-decoration: none;
    color: white;
    font-weight: 600;
    transition: background 0.3s ease, transform 0.2s ease;
}

.play-btn:hover {
    background: linear-gradient(90deg, #16a34a, #15803d);
    transform: scale(1.05);
}

.leaderboard {
    margin-top: 70px;
    background: rgba(255, 255, 255, 0.05);
    padding: 25px 20px;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
}

.leaderboard h2 {
    margin-bottom: 10px;
}

.leaderboard p {
    color: #080909;
}

@media (max-width: 500px) {
    .title {
        font-size: 2.2rem;
    }
    .subtitle {
        font-size: 1rem;
    }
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
            <a href="{{ route('quiz.start','classic') }}" class="play-btn">Play</a>
        </div>

        <!-- Survive -->
        <div class="mode-card">
            <h3>🔥 Survive Mode</h3>
            <p>1 wrong answer = GAME OVER.</p>
            <a href="{{ route('quiz.start','infinite') }}" class="play-btn">Survive</a>
        </div>

        <!-- Practice -->
        <div class="mode-card">
            <h3>🎯 Practice</h3>
            <p>Relaxed learning without pressure.</p>
            <a href="{{ route('quiz.start','classic') }}" class="play-btn">Practice</a>
        </div>

    </div>

    <div class="leaderboard">
        <h2>🏆 Leaderboard</h2>
        <p>(Scores will appear here soon)</p>
    </div>

</div>

</x-app-layout>