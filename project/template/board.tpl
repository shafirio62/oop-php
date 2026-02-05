{extends file="template/layout.tpl"}

{block name="content"}
    <h1 class="mt-5">Mastermind</h1>
    <form action="index.php?action=boardStart" method="POST">
        <button type="submit" name="boardButton" class="btn btn-primary">Start Game</button>
    </form>
{/block}