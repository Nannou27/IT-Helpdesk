<?php
if(!defined('OSTSCPINC') || !$thisstaff || !$thisstaff->isAdmin()) die('Access Denied');
//Destroy the upgrader - we're done!
$_SESSION['ost_upgrader']=null;
?>
<div id="upgrader">
    <div id="main">
        <h1 style="color:green;"><?php echo __('Upgrade Completed!');?></h1>
        <div id="intro">
        <p><?php echo __('Congratulations! Legend IT Helpdesk upgrade has been completed successfully.');?></p>
        <p><?php echo __('Please check the system for new features and improvements.');?></p>
        </div>
        <p><?php echo __('Once again, thank you for using Legend IT Helpdesk.');?></p>
        <p><?php echo sprintf(__('Please feel free to %1$s let us know %2$s
                    of any other improvements and features you would like to
                    see in the system, so that we may continue to improve it.');?></p>
        <p><?php echo __("We value your feedback and we're dedicated to making improvements based on your input.");?></p>
        <p><?php echo __('Good luck.');?><p>
        <p><?php echo __('Legend IT Helpdesk Team.');?></p>
        <br>
        <p><b><?php echo __('PS');?></b>: <?php echo __("Don't just make customers happy, make happy customers!");?></p>
    </div>
    <div class="sidebar">
            <h3><?php echo __("What's Next?");?></h3>
            <p><b><?php echo __('Post-upgrade');?></b>: <?php
            echo sprintf(__('You can now go to %s to enable the system and explore the new features.'),
                sprintf('<a href="'. ROOT_PATH . 'scp/settings.php" target="_blank">%s</a>', __('Admin Panel')));?></p>
            <p><b><?php echo __('Stay up to date');?></b>: <?php echo __("It's important to keep your Legend IT Helpdesk installation up to date. Contact IT Department for system updates and maintenance.");?></p>
            <p><b><?php echo __('IT Support');?></b>:
            <?php echo __('For assistance with Legend IT Helpdesk, please contact Legend Holding IT Department.');?></p>
   </div>
   <div class="clear"></div>
</div>
