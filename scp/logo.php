<?php
/*********************************************************************
    logo.php

    Simple logo to facilitate serving a customized client-side logo from
    osTicet. The logo is configurable in Admin Panel -> Settings -> Pages

    Legend IT Helpdesk Team
    Legend IT Helpdesk Team
    Copyright (c)  2006-2013 nsTicket
    Legend IT Helpdesk - IT Department, Legend Holding Group

    Released under the GNU General Public License WITHOUT ANY WARRANTY.
    See LICENSE.TXT for details.

    vim: expandtab sw=4 ts=4 sts=4:
**********************************************************************/
// Use Noop Session Handler
define('NOOP_SESSION', true);
require_once('../main.inc.php');
$ttl = 86400; // max-age
if (isset($_GET['backdrop'])) {
    if (($backdrop = $ost->getConfig()->getStaffLoginBackdrop())) {
        $backdrop->display(false, $ttl);
        // ::display() will not return
    }
    header("Cache-Control: private, max-age=$ttl");
    header('Pragma: private');
    Http::redirect('images/login-headquarters.jpg');
}

// Get staff logo from database (works for both ?login and normal requests)
if (($logo = $ost->getConfig()->getStaffLogo())) {
    $logo->display(false, $ttl);
    exit; // Ensure we stop here if logo displays
}

// Fallback if no logo in database
header("Cache-Control: private, max-age=$ttl");
header('Pragma: private');
Http::redirect('images/nst-logo.png');

?>
