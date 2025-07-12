<?php

namespace Drupal\uswds_hrsa_module\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\Core\Entity\EntityTypeManagerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class FileDownload extends ControllerBase {
  /**
   * The entity type manager.
   *
   * @var \Drupal\Core\Entity\EntityTypeManagerInterface
   */
  protected $entityTypeManager;

  public function __construct(EntityTypeManagerInterface $entityTypeManager) {
    $this->entityTypeManager = $entityTypeManager;
  }

  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('entity_type.manager')
    );
  }

  public function download(string $fid) {
    $fileStorage = $this->entityTypeManager->getStorage('file');
    /** @var \Drupal\file\FileInterface[] $files */
    $files = $fileStorage->loadByProperties(['fid' => $fid]);

    if (empty($files)) {
      throw new NotFoundHttpException();
    }

    $file = reset($files);
    $uri = $file->uri->value;
    if (empty($uri) || !file_exists($uri)) {
      throw new NotFoundHttpException();
    }

    $filename = $file->filename->value;
    if (empty($filename)) {
      throw new NotFoundHttpException();
    }

    $headers = [
      'Content-Type' => $file->filemime->value,
      'Content-Description' => $filename,
      'Content-Disposition' => 'attachment; filename=' . $filename
    ];

    // Return and trigger file donwload.
    return new BinaryFileResponse($uri, 200, $headers, true);
  }
}
