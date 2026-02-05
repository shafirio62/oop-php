<?php
/* Smarty version 5.4.1, created on 2024-11-05 14:12:05
  from 'file:login.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.1',
  'unifunc' => 'content_672a19a5162581_71833035',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'bb349b0b6429168a1e69f0375a8d666888a846fa' => 
    array (
      0 => 'login.tpl',
      1 => 1730811302,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_672a19a5162581_71833035 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_237374381672a19a515cc15_01000064', "content");
$_smarty_tpl->getInheritance()->endChild($_smarty_tpl, "template/layout.tpl", $_smarty_current_dir);
}
/* {block "content"} */
class Block_237374381672a19a515cc15_01000064 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
?>

    <h1 class="mt-5">Login</h1>
    <div class="alert alert-primary" role="alert">
        <?php echo $_smarty_tpl->getValue('message');?>

    </div>

<?php
}
}
/* {/block "content"} */
}
