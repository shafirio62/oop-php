<?php
/* Smarty version 5.4.1, created on 2024-11-13 09:31:53
  from 'file:guessForm.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.1',
  'unifunc' => 'content_673463f9f09be5_53589051',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '2ee26bb929ceb31b42b4073bedcf202399e2811b' => 
    array (
      0 => 'guessForm.tpl',
      1 => 1731414542,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_673463f9f09be5_53589051 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_1348061029673463f9ed6ca8_25486293', "content");
?>

<?php $_smarty_tpl->getInheritance()->endChild($_smarty_tpl, "template/layout.tpl", $_smarty_current_dir);
}
/* {block "content"} */
class Block_1348061029673463f9ed6ca8_25486293 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
?>

    <h1 class="mt-5">make a guess</h1>
    <form action="index.php?action=Guessing" method="POST">
        <div class="mb-3">
            <label for="guessPin" class="form-label">Pin</label>
            <input type="number" name="pin" class="form-control" id="guessPin" value="<?php echo (($tmp = $_smarty_tpl->getValue('pinValue') ?? null)===null||$tmp==='' ? '' ?? null : $tmp);?>
" required>
        </div>
        <div class="mb-3">
            <label for="guessColor" class="form-label">Color</label>
            <input type="text" name="color" class="form-control" id="guessColor" value="<?php echo (($tmp = $_smarty_tpl->getValue('pinColor') ?? null)===null||$tmp==='' ? '' ?? null : $tmp);?>
" required>
        </div>
        <button type="submit" name="addPin" class="btn btn-primary">Guess</button>
    </form>

       
<?php
}
}
/* {/block "content"} */
}
