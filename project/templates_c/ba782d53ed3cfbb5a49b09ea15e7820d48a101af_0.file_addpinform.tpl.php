<?php
/* Smarty version 5.4.1, created on 2024-11-13 10:04:36
  from 'file:addpinform.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.1',
  'unifunc' => 'content_67346ba41b8961_55355895',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ba782d53ed3cfbb5a49b09ea15e7820d48a101af' => 
    array (
      0 => 'addpinform.tpl',
      1 => 1731488670,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_67346ba41b8961_55355895 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_150479021867346ba41aa457_38177496', "content");
?>

<?php $_smarty_tpl->getInheritance()->endChild($_smarty_tpl, "template/layout.tpl", $_smarty_current_dir);
}
/* {block "content"} */
class Block_150479021867346ba41aa457_38177496 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
?>

    <h1 class="mt-5">Add Pin</h1>
    <form action="index.php?action=addPin" method="POST">
        <div class="mb-3">
            <label for="pin" class="form-label">Pin</label>
            <input type="number" name="pin" class="form-control" id="pin" value="<?php echo (($tmp = $_smarty_tpl->getValue('pinValue') ?? null)===null||$tmp==='' ? '' ?? null : $tmp);?>
" >
        </div>
        <div class="mb-3">
            <label for="color" class="form-label">Color</label>
            <input type="text" name="color" class="form-control" id="color" value="<?php echo (($tmp = $_smarty_tpl->getValue('pinColor') ?? null)===null||$tmp==='' ? '' ?? null : $tmp);?>
" >
        </div>
        <button type="submit" name="randompin" class="btn btn-primary">Random Pin</button>
    </form>

       <?php if ((null !== ($_smarty_tpl->getValue('pins') ?? null))) {?>
        <h2 class="mt-5">Pins Display</h2>
        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('pins'), 'pin');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('pin')->value) {
$foreach0DoElse = false;
?>
            <div class="pin-display">
                <svg height="100" width="100" xmlns="http://www.w3.org/2000/svg">
                    <circle r="45" cx="50" cy="50" fill="<?php echo $_smarty_tpl->getValue('pin')->color;?>
" />
                </svg>
                <p>Pin Number: <?php echo $_smarty_tpl->getValue('pin')->pin;?>
</p>
            </div>
        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
    <?php }
}
}
/* {/block "content"} */
}
