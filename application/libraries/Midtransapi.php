<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Midtransapi
{
  public function __construct()
  {
    require_once FCPATH . 'vendor/autoload.php'; // load composer autoload

    $CI = &get_instance();
    $CI->config->load('midtrans');

    \Midtrans\Config::$serverKey = $CI->config->item('midtrans_server_key');
    \Midtrans\Config::$isProduction = $CI->config->item('midtrans_is_production');
    \Midtrans\Config::$isSanitized = $CI->config->item('midtrans_is_sanitized');
    \Midtrans\Config::$is3ds = $CI->config->item('midtrans_is_3ds');
  }

  public function getSnapToken($params)
  {
    return \Midtrans\Snap::getSnapToken($params);
  }

  public function status($order_id)
  {
    return \Midtrans\Transaction::status($order_id);
  }
}
