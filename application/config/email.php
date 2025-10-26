<?php
defined('BASEPATH') or exit('No direct script access allowed');
$config['protocol']  = 'smtp';
$config['smtp_host'] = 'mail.dtgroup.co.id';
$config['smtp_port'] = 465;
$config['smtp_user'] = 'muhammad.taufiq@dtgroup.co.id';
$config['smtp_pass'] = 'Syarif@030898'; // pastikan passwordnya benar
$config['mailtype']  = 'html';
$config['charset']   = 'utf-8';
$config['crlf']      = "\r\n";
$config['newline']   = "\r\n";
$config['wordwrap']  = TRUE;
$config['smtp_crypto'] = 'ssl'; // ini penting untuk port 465
$config['smtp_timeout'] = 10;
$config['smtp_keepalive'] = TRUE;
