{extends file="template/layout.tpl"}

{block name="content"}
<form action="index.php?action=delete" method="POST">
    <div class="mb-3">
        <label for="emailToRemove" class="form-label">Email of User to Remove</label>
        <input type="email" name="email" class="form-control" id="emailToRemove">
    </div>
    <button type="submit" class="btn btn-danger">Verwijder</button>
</form>


{/block}