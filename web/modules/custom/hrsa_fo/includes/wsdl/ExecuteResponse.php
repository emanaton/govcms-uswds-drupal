<?php

class ExecuteResponse {

  /**
   * @var ExecuteResult $ExecuteResult
   * @access public
   */
  public $ExecuteResult = null;

  /**
   * @param ExecuteResult $ExecuteResult
   * @access public
   */
  public function __construct($ExecuteResult) {
    $this->ExecuteResult = $ExecuteResult;
  }

}
