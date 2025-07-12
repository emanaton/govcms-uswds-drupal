<?php

namespace Drupal\hrsa_fo;

class Execute {
  /**
   * @var XMLDOM $XMLDOM
   * @access public
   */
  public $XMLDOM = null;

  /**
   * @param XMLDOM $XMLDOM
   * @access public
   */
  public function __construct($XMLDOM) {
    $this->XMLDOM = $XMLDOM;
  }
}
