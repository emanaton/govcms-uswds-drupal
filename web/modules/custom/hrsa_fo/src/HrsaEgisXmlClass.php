<?php

namespace Drupal\hrsa_fo;

use \Drupal\Core\Link;
use Drupal\Core\Config\ConfigFactory;
use Exception;

class HrsaEgisXmlClass {

  /**
   * The hrsa_fo configuration.
   */
  protected $config;

  /**
   * The number of items to limit the import to.
   */
  protected $debug_limit_items;

  /**
   * The number of items to skip before starting import.
   */
  protected $debug_skip_items;

  /**
   * The number of items imported.
   */
  protected $item_count;

  /**
   * Configuration Factory.
   *
   * @var \Drupal\Core\Config\ConfigFactory
   */
  protected $configFactory;

  /**
   * Constructor.
   *
   * @param \Drupal\Core\Config\ConfigFactory $config_factory
   */
  public function __construct(ConfigFactory $configFactory) {
    $this->configFactory = $configFactory;
    $this->config = \Drupal::configFactory()->get('hrsa_fo.settings');
    $this->debug_limit_items = $this->config->get('fo_feeds_debug_limit_items');
    $this->debug_limit_items = (!!$this->debug_limit_items ? intval($this->debug_limit_items) : 0);
    $this->debug_skip_items = $this->config->get('fo_feeds_debug_skip_items');
    $this->debug_skip_items = (!!$this->debug_skip_items ? intval($this->debug_skip_items) : 0);
    $this->item_count = ($this->debug_skip_items * -1);
  }

  /**
   * Echo the funding XML; useful as an endpoint for a menu callback to test
   * XML.
   */
  public function fo_feeds_output_funding_cycles_xml() {
    if (
      !($response = $this->fo_feeds_get_funding_cycles_xml($year, $error))
      && !$error
    ) {
      $error = 'An unknown error has occurred.';
    }
    header('Content-Type: text/xml');
    if (!!$error) {
      echo '<ERROR>' . $error . '</ERROR>';
    }
    else {
      echo $response;
    }
    exit();
  }

  /**
   * Echo the funding CSV; useful as an endpoint for a menu callback to test
   * CSV.
   */
  public function fo_feeds_output_funding_cycles_csv() {
    if (
      !($response = $this->fo_feeds_get_funding_cycles_xml($year, $error, 'csv'))
      && !$error
    ) {
      $error = 'An unknown error has occurred.';
    }
    if (!!$error) {
      header('Content-Type: text/xls');
      echo '<ERROR>' . $error . '</ERROR>';
    }
    else {
      header('Content-Type: application/csv');
      header('Content-Disposition: attachment; filename=fo.' . date('Y-m-d.H-i-s') . '.csv');
      header('Pragma: no-cache');
      echo $response;
    }
    exit();
  }

  /**
   * Cleanup SOAP output for ingestion by XML reader.
   *
   * The XML returned by the SOAP call is formatted such that standard XML
   * readers choke while trying to process it.
   *
   * @param $xml string
   *
   * @return string
   */
  public function fo_feeds_xml_cleanup($xml) {

    // remove the problematic colon (i.e. ":"; e.g. "soap:Body" from element names
    // as this causes issues with xml parsing in php
    $xml = preg_replace('/(<\/?)(\w+):([^>]*>)/', '$1$2$3', $xml);

    // remove the declared namespace (e.g. xmlns="http://tempuri.org/"), since the
    // XML returned by these calls doesn't follow the conventions specified, and
    // this causes parsing errors by xml readers.
    $xml = preg_replace('/xmlns="[^"]*?"/', '', $xml);

    return $xml;
  }

  /**
   * Execute a SOAP call against the endpoint.
   *
   * @param $type string
   *   Type of SOAP call to make; values include:
   *     opportunities - fetch list of funding opportunities
   *     funding_cycles - fetch detail on the IDs provided in $params['num']
   *
   * @param $year
   *   Year to fetch information for
   *
   * @param array $params
   *   Pass specialty data needed for the $type of SOAP call
   *
   * @return string
   *   XML fetched from source.
   */
  public function fo_feeds_soap_call($type, $year, $params = [], &$error = FALSE) {
    $password = FALSE;
    $service_id = FALSE;
    $soap_wsdl = $this->config->get('fo_feeds_soap_wsdl');
    $soap_method = 'soap';

    switch ($type) {

      // This test run is used to check that the end point can be connected to.
      // The call is designed to be light and fast.
      case 'test':
        $password = $this->config->get('fo_feeds_soap_password');
        $service_id = $this->config->get('fo_feeds_soap_service_id');
        $soap_wsdl = $this->config->get('fo_feeds_soap_wsdl');
        $soap_method = 'soap';
        $request_param = '<Opportunities>';
        $request_param .= '<FiscalYear>' . $year . '</FiscalYear>';
        $request_param .= '<Bureau></Bureau>';
        $request_param .= '<AnnouncementNumber>HRSA</AnnouncementNumber>';
        $request_param .= '<action>getMin</action>';
        $request_param .= '</Opportunities>';
        break;

      // Fetch all the funding opportunity IDs for the span of years indicated on
      // the admin form.
      case 'opportunities':
        $request_param = '';
        foreach ($this->fo_feeds_get_opporunity_years($year) as $fo_year) {
          $request_param .= '<Opportunities>';
          $request_param .= '<FiscalYear>' . $fo_year . '</FiscalYear>';
          $request_param .= '<Bureau></Bureau>';
          $request_param .= '<AnnouncementNumber>HRSA</AnnouncementNumber>';
          $request_param .= '<action>getMin</action>';
          $request_param .= '</Opportunities>';
        }

        break;

      // Fetch details for all the funding opportunity IDs passed in the 'nums'
      // param.
      case 'funding_cycles':
        if (
          !!$this->debug_limit_items
          && (
            empty($params['nums'])
            || $this->item_count >= ($this->debug_limit_items - 1)
          )
        ) {
          return FALSE;
        }
        $request_param = '<fundingCycles>';
        $param_count = 0;
        foreach ($params['nums'] as $num) {
          if (
            !!$this->debug_skip_items
            && 0 > $this->item_count
          ) {
            $this->item_count++;
            continue;
          }

          $param_count++;
          $request_param .=
            '<fundingCycle id="' . $num['id'] . '">'
            . '<action>getMin</action>'
            . '</fundingCycle>';

          if (
            !!$this->debug_limit_items
            && ($this->item_count++ >= ($this->debug_limit_items - 1))
          ) {
            break;
          }
        }
        if (0 == $param_count) {
          return FALSE;
        }

        $request_param .= '</fundingCycles>';
        break;
    }

    if (!($token = $this->fo_feeds_get_soap_hash($date, $password, $service_id))) {
      $error = 'Could not resolve password and service ID into a hash.';
      return FALSE;
    }

    $use_soap = ('soap' == $soap_method);
    $request = $this->fo_feeds_get_request_payload($token, $date, $service_id, $request_param, !$use_soap);

    //  $debug = !!variable_get('fo_feeds_debug_mode', FALSE);
    $debug = $this->config->get('fo_feeds_debug_mode');

    $temp_file_directory = \Drupal::service('file_system')->getTempDirectory();
    $debug_file = $temp_file_directory . '/fo.' . md5(date('Y-m-d') . $soap_wsdl . $soap_method . $request_param) . '.xml';
    $debug_file_exists = file_exists($debug_file);

    // when in debug mode, don't refetch the xml more than once a day; prevents
    // repeatedly calling endpoint during development.
    if (
      $debug
      && $debug_file_exists
    ) {
      try {
        $xml = simplexml_load_file($debug_file);
        $link = Link::createFromRoute('HRSA Funding Opportunities admin form', 'hrsa_fo.settings_form')
          ->toString()
          ->getGeneratedLink();
        $message = t('In "Debug" mode; XML saved to daily cache. This can be changed on the @link.',
          ['@link' => $link]);
        \Drupal::messenger()->addStatus($message);
      } catch (Exception $e) {
        $error = $e->getMessage();
        unlink($debug_file);
      }
    }
    else {
      if ($use_soap) {
        $xml = $this->fo_feeds_make_soap_call($soap_wsdl, $request, $err);
      }
      else {
        $xml = $this->fo_feeds_make_curl_call($soap_wsdl, $request, $err);
      }
    }

    if (
      $debug
      && !$debug_file_exists
    ) {
      $xml->asXML($debug_file);
      $link = Link::createFromRoute('HRSA Funding Opportunities admin form', 'hrsa_fo.settings_form')
        ->toString()
        ->getGeneratedLink();
      $message = t('In "Debug" mode; XML saved to daily cache. This can be changed on the @link.',
        ['@link' => $link]);
      \Drupal::messenger()->addStatus($message);
    }
    if (
      !$xml
      || !!$err
    ) {
      $error = 'SOAP Connection Error: ' . $err->getMessage();
      return FALSE;
    }
    else {
      $xml->addAttribute('method', $soap_method);
      switch ($type) {
        // Fetch the supplimental application deadline date from the previous
        // soap call and preserve it with the returned XML.
        case 'funding_cycles':
          // create an easy way to look up the date per ID; this makes it so we
          // only have to the "hard lookup" once (i.e. looking through each record
          // and examining the ID field) and can do "easy looksups" afterwards
          // (i.e. look up the date in the indexed array by ID)
          $num_map = [];
          foreach ($params['nums'] as $i => $num) {
            $num_map[$num['id']] = $i;
          }
          // for each funding cycle, include the supplementalApplicationDeadline
          // for the given ID.
          foreach ($xml->fundingCycles->fundingCycle as $fc) {
            $fc_id = (string) $fc->attributes()['id'];
            if (array_key_exists($fc_id, $num_map)) {
              $fc->addChild('supplementalApplicationDeadline', $params['nums'][$num_map[$fc_id]]['supplementalApplicationDeadline']);
            }
          }

          break;
      }
      return $xml;
    }
  }

  /**
   * Execute SOAP call against WSDL using cURL.
   *
   * @param $curl
   * @param $soap_wsdl
   * @param string $request
   * @param $response
   * @param $err
   */
  public function fo_feeds_make_curl_call($soap_wsdl, $request, &$err) {
    try {
      $curl = curl_init();

      curl_setopt_array($curl, [
        CURLOPT_URL => $soap_wsdl,
        CURLOPT_RETURNTRANSFER => TRUE,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => FALSE,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => (string) $request,
        CURLOPT_HTTPHEADER => [
          'Content-Type: text/xml',
          'SOAPAction: http://tempuri.org/Execute',
        ],
      ]);

      $response = curl_exec($curl);
      $curl_error = curl_error($curl);

      curl_close($curl);

      if (!!$curl_error) {
        throw new Exception($curl_error);
      }

      $response = $this->fo_feeds_xml_cleanup($response);
      $xml = simplexml_load_string($response);
      $xml = $xml->soapBody->ExecuteResponse->ExecuteResult->GEMS;
      if (!empty($xml->errMsgs->errMsg->comment)) {
        throw new Exception($xml->errMsgs->errMsg->comment);
      }
    } catch (Exception $e) {
      $err = $e;
    }
    return $xml;
  }

  /**
   * Execute SOAP call against WSDL using SoapClient.
   *
   * @param $soap_wsdl
   * @param string $request
   * @param $response
   * @param $err
   */
  public function fo_feeds_make_soap_call($soap_wsdl, $request, &$err = FALSE) {
    try {
     // include_once(drupal_get_path('module', 'hrsa_fo') . '/includes/wsdl/EISWS.php');
      $module_path = \Drupal::service('module_handler')->getModule('hrsa_fo')->getPath();
      include_once($module_path . '/includes/wsdl/EISWS.php');
      $options = [];
      $client = new EISWS($options, $soap_wsdl);
      $response = $client->Execute($request);
      $xml = simplexml_load_string($response);
      if (!empty($xml->errMsgs->errMsg->comment)) {
        throw new Exception($xml->errMsgs->errMsg->comment);
      }
    } catch (Exception $e) {
      $err = $e;
    }

    return $xml;
  }

  /**
   * Generate paylaod to use for SOAP request.
   *
   * @param string $token
   * @param string $date
   * @param string $service_id
   * @param string $request_param
   * @param bool optional $include_soap_wrapper
   *
   * @return string
   */
  public function fo_feeds_get_request_payload($token, $date, $service_id, $request_param, $include_soap_wrapper = FALSE) {
    $request = <<<EOT
<GEMS version="1.0" xmlns="">
    <header>
        <token>$token</token>
        <timestamp>$date</timestamp>
        <system id="$service_id" />
    </header>
    $request_param
</GEMS>
EOT;

    if ($include_soap_wrapper) {
      $request = <<<EOT
<?xml version="1.0" encoding="utf-8"?>
<soap:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap="http://schemas.xmlsoap.org/soap/envelope/">
    <soap:Body>
        <Execute xmlns="http://tempuri.org/">
            <XMLDOM>
               $request
            </XMLDOM>
       </Execute>
    </soap:Body>
</soap:Envelope>
EOT;
    }
    return $request;
  }

  /**
   * Fetch the span of years specified by the admin form.
   *
   * @param $year
   *
   * @return array
   */
  public function fo_feeds_get_opporunity_years($year): array {
    $years = [];

    foreach ([
      'fo_feeds_soap_years_past' => '-3',
      'fo_feeds_soap_years_future' => '1',
    ] as $k => $d) {
      $end = !!($x = $this->config->get($k)) || $x === '0' ? $x : $d;
      foreach (range(0, $end) as $i) {
        $y = $year + $i;
        $years[$y] = $y;
      }
    }

    sort($years);
    return $years;
  }

  /**
   * Fetch funding cycle details.
   *
   * @param bool $year
   *   This will be the relative year fetched, with data also being fetched from
   *   the years forward and back indicated by the settings on the admin page.
   * @param bool $error
   *   Passed down to child functions by reference, and returned by reference
   *   populated with any error string that's occured.
   * @param string $format
   *   Indicates whether to return an 'xml' or 'csv' as a string.
   *
   * @return string
   */
  public function fo_feeds_get_funding_cycles_xml(&$year = FALSE, &$error = FALSE, $format = 'xml') {

    if (
      !($nums = $this->fo_feeds_fetch_opportunity_ids($year, $error))
      || !($response = $this->fo_feeds_soap_call('funding_cycles', $year, ['nums' => $nums], $error))
    ) {
      if (!$error) {
        $error = 'No IDs found to import!';
      }
    }

    if (!!$error) {
      \Drupal::messenger()->addError($error);
      \Drupal::logger('fo_feeds')->error($error);
      return FALSE;
    }

    switch ($format) {
      case 'xml':
        return $response->asXML();

      case 'csv':
        return $this->fo_feeds_xml2csv($response->fundingCycles->fundingCycle);

      default:
        return $response;
    }
  }

  /**
   * Test that the given values properly execute the soap call.
   *
   * @param $year (optional)
   *
   * @return bool
   */
  public function fo_feeds_test_call($params = [], &$error = FALSE) {
    $year = date('Y');
    return
      !!($response = $this->fo_feeds_soap_call('test', $year, $params, $error))
      && !$error;
  }

  /**
   * Fetch array of announcement numbers for the given year.
   *
   * @param $year (optional)
   *
   * @return array
   */
  public function fo_feeds_fetch_opportunity_ids(&$year = FALSE, &$error = FALSE) {

    if (!$year) {
      $year = date('Y');
    }
    $id = [];

    if (!($response = $this->fo_feeds_soap_call('opportunities', $year, [], $error))) {
      $id = FALSE;
    }
    else {
      foreach ($response->Opportunities->Opportunity as $key => $opp) {
        $id[] = [
          'id' => (string) $opp->attributes()['id'],
          'supplementalApplicationDeadline' => (string) $opp->ApplicationDeadline,
        ];
      }
    }

    return $id;
  }

  /**
   * Returns the credentials hash needed for a given date.
   *
   * @param bool $date
   *   Optional. The date to fetch credentials for. Will autopopulate if blank.
   * @param bool $password
   *   Optional. Password to use for call. Will pull from admin settings if
   *   blank.
   * @param bool $service_id
   *   Optional. Service ID to use for call. Will pull from admin settings if
   *   blank.
   *
   * @return bool|string
   */
  public function fo_feeds_get_soap_hash(&$date = FALSE, &$password = FALSE, &$service_id = FALSE) {
    $password = $this->config->get('fo_feeds_soap_password');
    $service_id = $this->config->get('fo_feeds_soap_service_id');
    $hash_method = $this->config->get('fo_feeds_soap_hash_method') ?? 'sha1';
    if (
      (
        !$password
        && !($password = $password)
      )
      || (
        !$service_id
        && !($service_id = $service_id)
      )
    ) {
      return FALSE;
    }

    if (is_numeric($date)) {
      $time = $date;
    }
    else {
      $time = time();
    }

    $date = date('n/j/Y g:i:s a', $time);

    $hash = $service_id . '*' . $password . '*' . $date;
    $hash = strtolower($hash);
    $hash = mb_convert_encoding($hash, 'UTF-16LE');
    $hash = (
      'sha1' == $hash_method
        ? sha1($hash, TRUE)
        : hash('sha512', $hash, TRUE)
    );
    $hash = base64_encode($hash);
    return $hash;
  }

  /**
   * Helper function to convert simple xml object to a csv.
   *
   * @param $xml
   *
   * @return string
   */
  public function fo_feeds_xml2csv($xml) {
    $header = FALSE;

    $csv = '';

    foreach ($xml as $key => $value) {
      if (!$header) {
        $csv .= $this->fo_feeds_row2csv(array_keys(get_object_vars($value)));
        $header = TRUE;
      }
      $values = $this->fo_feeds_reconcile_array_elements($value);
      $csv .= $this->fo_feeds_row2csv($values);
    }

    return $csv;
  }

  /**
   * Helper function to recursively reconcile simple xml object values to csv.
   *
   * @param $value
   *
   * @return array
   */
  public function fo_feeds_reconcile_array_elements($value) {
    $values = get_object_vars($value);

    foreach ($values as &$v) {
      if (is_array($v)) {
        if (
          1 == count($v)
          && array_key_exists('@attributes', $v)
        ) {
          $v = http_build_query($v['@attributes']);
        }
        else {
          $v = http_build_query($v);
        }
      }
      elseif (is_a($v, 'SimpleXMLElement')) {
        $v = $this->fo_feeds_reconcile_array_elements($v);
        $v = implode('|', $v);
      }
    }
    return $values;
  }

  /**
   * Helper function to convert an array into a properly escaped CSV line.
   *
   * @param $inputArray
   *
   * @return bool|string
   */
  public function fo_feeds_row2csv($inputArray) {
    $fp = fopen('php://temp', 'w+');
    fputcsv($fp, $inputArray, ',', '"');
    rewind($fp);
    $data = stream_get_contents($fp);
    fclose($fp);
    return $data;
  }

}

