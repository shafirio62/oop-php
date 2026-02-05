{extends file="template/layout.tpl"}

{block name="content"}
    <h1 class="mt-5">Add Pin</h1>
    <form action="index.php?action=addPin" method="POST">
        <div class="mb-3">
            <label for="pin" class="form-label">Pin</label>
            <input type="number" name="pin" class="form-control" id="pin" value="{$pinValue|default:''}" >
        </div>
        
        <div class="mb-3">
            <label for="color" class="form-label">Color</label>
            <input type="text" name="color" class="form-control" id="color" value="{$pinColor|default:''}" >
        </div>
        <button type="submit" name="randompin" class="btn btn-primary">Random Pin</button>
    </form>

       {if isset($pins)}
        <h2 class="mt-5">Pins Display</h2>
        {foreach from=$pins item=pin}
            <div class="pin-display">
                <svg height="100" width="100" xmlns="http://www.w3.org/2000/svg">
                    <circle r="45" cx="50" cy="50" fill="{$pin->color}" />
                </svg>
                <p>Pin Number: {$pin->pin}</p>
            </div>
        {/foreach}
    {/if}
{/block}