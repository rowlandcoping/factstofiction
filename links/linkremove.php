<?php
  function link_remove() {
    if ($pieceno = func_get_args()) {
      $input = array_shift($pieceno);
      foreach ($pieceno as $key) {
        unset($input[$key]);
      }
      return $input;
    }
    return false;
  }
?>
