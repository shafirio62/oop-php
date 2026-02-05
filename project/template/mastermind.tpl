{extends file="template/layout.tpl"}

{block name="content"}
<h1>Mastermind Game</h1>

{if isset($game_over) && !$game_over} {* If the game_over exists and is set to false *}
    <p>Attempt { $tries }</p>

    {if isset($attempts) && $attempts|@count > 0} {* If attempts exists and has more than 0 *}
        <h2>Previous Attempts</h2>
        <div class="attempts-container">
            {foreach $attempts as $attempt} {* for each loop *}
                <div class="attempt">
                    <div class="guess">
                        {if isset($attempt.guess)} {* If guess array exists *}
                            {foreach $attempt.guess as $color} {* for each loop *}
                                <span style="display: inline-block; width: 50px; height: 50px; background-color: {$color|default:''}; border-radius: 50%; margin-right: 5px;"></span>
                            {/foreach}
                        {/if}
                        {if isset($attempt.feedback)} {* If feedback array exists *}
                            {foreach $attempt.feedback as $result} {* for each loop *}
                                <span> {$result|default:''} </span> {* Shows results *}
                            {/foreach}
                        {/if}
                    </div>
                </div>
            {/foreach}
        </div>
    {/if}
{else}
    {if isset($attempts) && $attempts|@count > 0 && $attempts[$attempts|@count - 1].feedback == ['Correct, ', 'Correct, ', 'Correct, ', 'Correct, ']} 
    {* If attempts exists and is more than 0 and the last attempt was correct *}
        <h2>You Won!</h2>
        <p>Congratulations! You guessed the correct colors!</p>
        <div class="answer">
                {foreach $revealpins as $color} {* for each loop *}
                    <span style="display: inline-block; width: 50px; height: 50px; background-color: {$color|default:''}; border-radius: 50%; margin-right: 5px;"></span>
                    {* Shows the correct pins *}
                {/foreach}
        </div>
    {else} {* If attempts exists and is less than 0 and the last attempt was not correct *}
        <h2>Game Over!</h2>
        <p>Sorry, you've used all attempts. The correct colors were:</p>
        <div class="answer">
                {foreach $revealpins as $color} {* for each loop *}
                    <span style="display: inline-block; width: 50px; height: 50px; background-color: {$color|default:''}; border-radius: 50%; margin-right: 5px;"></span>
                    {* Shows the correct pins *}
                {/foreach}
        </div>
    {/if}
    <a href="index.php?action=resetMastermind" class="btn btn-secondary mt-3">Play Again</a> {* Reset the game to the beginning *}
{/if}

    <form method="POST" action="index.php?action=mastermind">
    {for $i=1 to 4}
        <div class="form-group">
            <label for="color{$i}">Color {$i}</label>
            <select name="color[]" id="color{$i}" class="form-control" required>
                <option value="" disabled selected>Select a color</option>
                <option value="red">Red</option>
                <option value="green">Green</option>
                <option value="blue">Blue</option>
                <option value="yellow">Yellow</option>
                <option value="orange">Orange</option>
                <option value="purple">Purple</option>
            </select>
        </div>
    {/for}
    <button type="submit" class="btn btn-primary mt-2">Submit Guess</button>
    </form>

{/block}