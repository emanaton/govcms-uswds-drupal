<?php

/**
 * This file generated from the provided WSDL using the wsdl2phpgenerator library.
 *
 * ref: https://github.com/wsdl2phpgenerator/wsdl2phpgenerator-cli
 */

namespace Drupal\hrsa_fo;

include_once('Execute.php');
include_once('XMLDOM.php');
include_once('ExecuteResponse.php');
include_once('ExecuteResult.php');

class EISWS extends \SoapClient {
  /**
   * @var array $classmap The defined classes
   * @access private
   */
  private static $classmap = [
    'Execute' => '\Execute',
    'XMLDOM' => '\XMLDOM',
    'ExecuteResponse' => '\ExecuteResponse',
    'ExecuteResult' => '\ExecuteResult',
  ];

  /**
   * @param array $options A array of config values
   * @param string $wsdl The wsdl file to use
   * @access public
   */
  public function __construct(array $options = [], $wsdl = 'https://egisqa.hrsa.gov/EIS_v2/EHBEIS/GISWS.asmx?WSDL') {
    foreach (self::$classmap as $key => $value) {
      if (!isset($options['classmap'][$key])) {
        $options['classmap'][$key] = $value;
      }
    }

    parent::__construct($wsdl, $options);
  }

  /**
   * @param Execute $parameters
   * @access public
   * @return ExecuteResponse
   */
  public function Execute(string $request) {
    $xmldom = new XMLDOM($request);
    $execute = new Execute($xmldom);
    $response = $this->__soapCall('Execute', [$execute]);
    return $response->ExecuteResult->any;
  }
}
