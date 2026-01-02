<?php
  function update_remove() {
    if ($update = func_get_args()) {
      $input = array_shift($update);
      foreach ($update as $key) {
        unset($input[$key]);
      }
      return $input;
    }
    return false;
  }
?>
