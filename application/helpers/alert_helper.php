<?php

//////////////////////////////////////////// ALERT /////////////////////////////////////////
function success($text)
{
  $ci = get_instance();

  $alert = $ci->session->set_flashdata('message', "
    Swal.fire({
        position: 'top-end',
        icon: 'success',
        html: '" . $text . "',
        showConfirmButton: false,
        timer: 2000
      })
    ");
  return $alert;
}

function successbutton($text)
{
  $ci = get_instance();

  $alert = $ci->session->set_flashdata('message', "
    Swal.fire(
        'Sukses!',
        '" . $text . "',
        'success'
      )
    ");
  return $alert;
}

function error($text)
{
  $ci = get_instance();

  $alert = $ci->session->set_flashdata('message', "
    Swal.fire({
        icon: 'error',
        html: '" . $text . "'
      })
    ");
  return $alert;
}
