<?php

namespace Drupal\hrsa_webform_cron\Cron;

use Drupal\Core\Entity\EntityTypeManagerInterface;
use Drupal\Core\Mail\MailManagerInterface;
use Psr\Log\LoggerInterface;

class SpeakerRequestCron {

  protected $entityTypeManager;
  protected $mailManager;
  protected $logger;

  public function __construct(EntityTypeManagerInterface $entityTypeManager, MailManagerInterface $mailManager, LoggerInterface $logger) {
    $this->entityTypeManager = $entityTypeManager;
    $this->mailManager = $mailManager;
    $this->logger = $logger;
  }

  public function runCron() {
    $webform_id = 'speaker_request_form';
    $webform_storage = $this->entityTypeManager->getStorage('webform_submission');
    $start_date = strtotime('yesterday');
    $end_date = strtotime('today') - 1;

    $submissions = $webform_storage->loadByProperties([
      'webform_id' => $webform_id,
      'completed' => TRUE,
    ]);

    $filtered_submissions = array_filter($submissions, function ($submission) use ($start_date, $end_date) {
      $completed_time = $submission->getCompletedTime();
      return $completed_time >= $start_date && $completed_time <= $end_date;
    });

    if (empty($filtered_submissions)) {
      $this->logger->info('No submissions found for the past business day.');
      return;
    }

    $csv_data = [];
    foreach ($filtered_submissions as $submission) {
      $csv_data[] = $submission->toArray();
    }

    $csv_file = '/tmp/speaker_requests_' . date('Y-m-d') . '.csv';
    $this->writeToCsv($csv_file, $csv_data);
    $this->sendEmail($csv_file);
  }

  private function writeToCsv($file_path, $data) {
    $handle = fopen($file_path, 'w');
    foreach ($data as $row) {
      fputcsv($handle, $row);
    }
    fclose($handle);
  }

  private function sendEmail($file_path) {
    $module = 'hrsa_webform_cron';
    $key = 'speaker_request_export';
    $to = 'client@example.com';
    $params = [
      'subject' => 'Daily Speaker Request Export',
      'body' => 'Attached is the CSV export for speaker requests from the past business day.',
      'attachment' => $file_path,
    ];
    $langcode = 'en';
    $send = TRUE;

    $result = $this->mailManager->mail($module, $key, $to, $langcode, $params, NULL, $send);

    if ($result['result'] !== TRUE) {
      $this->logger->error('Failed to send email with Speaker Request export.');
    } else {
      $this->logger->info('Speaker Request export email sent successfully.');
    }
  }
}
