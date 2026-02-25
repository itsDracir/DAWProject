<?php include 'views/header.php'; ?>

<section id="scoreboard-area" style="text-align: center; margin-bottom: 2rem;">
    <button id="start-score-btn" style="padding: 10px 20px; cursor: pointer; background: #5b2fc0; color: white; border: none; border-radius: 5px; font-size: 1rem;">
        🧮 Start Score Keeper
    </button>
    
    <div id="score-container"></div>
</section>

<section id="cards">
    <h2>About Playing Cards</h2>
    <p>A standard deck has 52 cards divided into 4 suits: spades, hearts, diamonds, and clubs.</p>
    <div class="cards">
        <div class="card spade">♠ A</div>
        <div class="card heart">♥ K</div>
        <div class="card diamond">♦ Q</div>
        <div class="card club">♣ J</div>
    </div>
    <p>Every suit contains an Ace (A), cards from 2 to 10,  as well as figures: Jacks (J), Queens (Q) and Kings (K).</p>
</section>

<section id="games">
    <h2>Easy Games for Two or More Players </h2>
    
    <div id="game-accordion">
        <h3>1. The Fishing 👤👤👤+</h3>
        <div>
            <p><strong>Objective:</strong> Form the most quartets of the same cards as possible.</p>
            <p><strong>Setup:</strong> Every player is shuffled 4 cards. When all of the players have their cards you scrumble the rest of the cards in the table.</p>
            <p><strong>How to play:</strong> When a turn starts you can ask the player you want if they have a card, you can only ask about cards you already have in your hand. The player you asked, must give you all of the same rating cards the player has in their hand. Otherwise you have to draw a card from the table. Once you have four of the same cards you can throw them away from your hand, for every quartet you get a point, the player with most points at the end wins.</p>
        </div>

        <h3>2. The Liar 👤👤+</h3>
        <div>
            <p><strong>Objective:</strong> Get rid of all your cards.</p>
            <p><strong>Setup:</strong> Deal all cards to players.</p>
            <p><strong>How to play:</strong>When a round starts, the first player has to put one or more cards in the table facing down and say what it is, what he says may or may not be true. The next player can decide wether he believes Player 1 or not. If Player 1 was lying he picks all cards. If truth, Player 2 gets them.</p>
        </div>
    </div>
</section>

<?php include 'views/footer.php'; ?>