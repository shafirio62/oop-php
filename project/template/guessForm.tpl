{extends file="template/layout.tpl"}

{block name="content"}
    <h1 class="mt-5">make a guess</h1>
    <form action="index.php?action=Guessing" method="POST">
        <div class="mb-3">
            <label for="guessPin" class="form-label">Pin</label>
            <input type="number" name="pin" class="form-control" id="guessPin" value="{$pinValue|default:''}" required>
        </div>
        <div class="mb-3">
            <label for="guessColor" class="form-label">Color</label>
            <input type="text" name="color" class="form-control" id="guessColor" value="{$pinColor|default:''}" required>
        </div>
        <button type="submit" name="addPin" class="btn btn-primary">Guess</button>
    </form>

       
{/block}
