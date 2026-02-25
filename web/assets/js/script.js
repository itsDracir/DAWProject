document.addEventListener('DOMContentLoaded', () => {
    

    const toggleButton = document.getElementById('theme-toggle');
    const body = document.body;

    const currentTheme = localStorage.getItem('theme');

    if (currentTheme === 'light') {
        body.classList.add('light-mode');
        toggleButton.textContent = '🌙 Dark Mode';
    }

    toggleButton.addEventListener('click', function() {
        body.classList.toggle('light-mode');

        if (body.classList.contains('light-mode')) {
            toggleButton.textContent = '🌙 Dark Mode';
            localStorage.setItem('theme', 'light');
        } else {
            toggleButton.textContent = '☀️ Light Mode';
            localStorage.setItem('theme', 'dark');
        }
    });
    const startScoreBtn = document.getElementById('start-score-btn');
    const scoreContainer = document.getElementById('score-container');

    if(startScoreBtn) {
        startScoreBtn.addEventListener('click', () => {
            
            const userInput = prompt("How many players are playing? (Enter a number)");
            const playerCount = parseInt(userInput);

            if (isNaN(playerCount) || playerCount <= 0) {
                alert("Please enter a valid number greater than 0!");
                return; 
            }

            startScoreBtn.style.display = 'none';

            const board = document.createElement('div');
            board.style.border = '2px solid #7d49ff';
            board.style.borderRadius = '10px';
            board.style.padding = '1rem';
            board.style.marginTop = '1rem';
            board.style.background = '#15151b';
            board.style.textAlign = 'center';
            
            const title = document.createElement('h3');
            title.textContent = "Game Scoreboard";
            title.style.color = '#c6b3ff';
            board.appendChild(title);

            for (let i = 1; i <= playerCount; i++) {
                
                const playerRow = document.createElement('div');
                playerRow.style.display = 'flex';
                playerRow.style.justifyContent = 'center';
                playerRow.style.alignItems = 'center';
                playerRow.style.margin = '10px 0';
                playerRow.style.gap = '10px';

                const label = document.createElement('span');
                label.textContent = `Player ${i}: `;
                label.style.fontWeight = 'bold';
                label.style.color = '#a88bff';

                const scoreSpan = document.createElement('span');
                scoreSpan.textContent = "0";
                scoreSpan.style.fontSize = "1.2rem";
                scoreSpan.style.color = "white";
                scoreSpan.style.minWidth = "30px";

                
                const addBtn = document.createElement('button');
                addBtn.textContent = "+";
                addBtn.style.cursor = "pointer";
                addBtn.style.padding = "2px 8px";
                addBtn.style.background = "#4CAF50";
                addBtn.style.border = "none";
                addBtn.style.color = "white";
                addBtn.style.borderRadius = "4px";

                addBtn.addEventListener('click', () => {
                    let currentScore = parseInt(scoreSpan.textContent);
                    scoreSpan.textContent = currentScore + 1;
                });

                const minusBtn = document.createElement('button');
                minusBtn.textContent = "-";
                minusBtn.style.cursor = "pointer";
                minusBtn.style.padding = "2px 10px";
                minusBtn.style.background = "#f44336"; 
                minusBtn.style.border = "none";
                minusBtn.style.color = "white";
                minusBtn.style.borderRadius = "4px";

                minusBtn.addEventListener('click', () => {
                    let currentScore = parseInt(scoreSpan.textContent);
                    if(currentScore > 0) scoreSpan.textContent = currentScore - 1;
                });

                playerRow.appendChild(label);
                playerRow.appendChild(minusBtn);
                playerRow.appendChild(scoreSpan);
                playerRow.appendChild(addBtn);

                board.appendChild(playerRow);
            }
            scoreContainer.appendChild(board);
        });
    } 
});


$(document).ready(function() {
    console.log("✅ jQuery is loaded and running!");

    
    $(".card").draggable({
        containment: "document", cursor: "grabbing", zIndex: 100 });

    $("#game-accordion").accordion({
        collapsible: true, active: false, heightStyle: "content", icons: { "header": "ui-icon-caret-1-e", "activeHeader": "ui-icon-caret-1-s" } });

    
    $("form button").on("click", function(e) {
        confetti({
            particleCount: 100, spread: 70, origin: { y: 0.6 }, colors: ['#7d49ff', '#5b2fc0', '#ff4d88'] });});

    $(document).on("click", "button", function() {
        if($(this).text() === "+") {
             confetti({
                particleCount: 30, spread: 50, origin: { y: 0.7 }, disableForReducedMotion: true, scalar: 0.5 });}});
}); 