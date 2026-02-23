<?php
/*********************************************************************
    dispatcher.php

    Dispatcher for client applications

    Legend IT Helpdesk Team
    Legend IT Helpdesk Team
    Copyright (c)  2006-2013 NS
    Legend IT Helpdesk - IT Department, Legend Holding Group

    Released under the GNU General Public License WITHOUT ANY WARRANTY.
    See LICENSE.TXT for details.

    vim: expandtab sw=4 ts=4 sts=4:
**********************************************************************/

function clientLoginPage($msg='Unauthorized') {
    Http::response(403,'Must login: '.Format::htmlchars($msg));
    exit;
}

require('client.inc.php');

if(!defined('INCLUDE_DIR'))	Http::response(500, 'Server configuration error');
require_once INCLUDE_DIR.'/class.dispatcher.php';

$dispatcher = new Dispatcher();

Signal::send('ajax.client', $dispatcher);
print $dispatcher->resolve(Nsticket::get_path_info());
