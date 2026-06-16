<?php defined('BASEPATH') or exit('No direct script access allowed');

// Add custom values by settings them to the $config array.
// Example: $config['smtp_host'] = 'smtp.gmail.com';
// @link https://codeigniter.com/user_guide/libraries/email.html

$config['useragent']    = Config::SMTP_USERAGENT;
$config['protocol']     = Config::SMTP_PROTOCOL; // or 'smtp'
$config['mailtype']     = Config::SMTP_MAILTYPE; // or 'text'
$config['smtp_debug']   = Config::SMTP_DEBUG; // or '1'
$config['smtp_auth']    = Config::SMTP_AUTH; //or FALSE for anonymous relay.
$config['smtp_host']    = Config::SMTP_HOST;
$config['smtp_user']    = Config::SMTP_USER;
$config['smtp_pass']    = Config::SMTP_PASS;
$config['smtp_crypto']  = Config::SMTP_CRYPTO; // or 'tls'
$config['smtp_port']    = Config::SMTP_PORT;
$config['from_name']    = Config::SMTP_NAME;
$config['from_address'] = Config::SMTP_ADRESS;
$config['reply_to']     = Config::SMTP_REPLY_TO;
$config['crlf']         = "\r\n";
$config['newline']      = "\r\n";
