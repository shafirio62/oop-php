<?php
/* Smarty version 5.4.1, created on 2024-11-05 13:43:33
  from 'file:board.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.4.1',
  'unifunc' => 'content_672a12f5c567d3_11910011',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '8a059bde6472cadbe69a0401dc6f8b06ae45110f' => 
    array (
      0 => 'board.tpl',
      1 => 1730810329,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_672a12f5c567d3_11910011 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
$_smarty_tpl->getInheritance()->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_58709399672a12f5c4c683_78253878', "content");
$_smarty_tpl->getInheritance()->endChild($_smarty_tpl, "template/layout.tpl", $_smarty_current_dir);
}
/* {block "content"} */
class Block_58709399672a12f5c4c683_78253878 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\oopbasis\\project\\template';
?>

    <h1 class="mt-5">Mastermind</h1>
    <form action="index.php?action=boardStart" method="POST">
        <button type="submit" name="boardButton" class="btn btn-primary">Start Game</button>
    </form>
<?php
}
}
/* {/block "content"} */
}
