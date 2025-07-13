<?php

namespace Drupal\uswds_extra\Template;

use Drupal\Core\Language\LanguageManagerInterface;
use Drupal\Core\Routing\UrlGeneratorInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;


class TwigExtension extends AbstractExtension {

  protected $languageManager;

  protected $urlGenerator;

  public function __construct(LanguageManagerInterface $language_manager, UrlGeneratorInterface $url_generator) {
    $this->languageManager = $language_manager;
    $this->urlGenerator = $url_generator;
  }

  public function getName() {
    return 'uswds_extra';
  }

  public function getFunctions() {
    return [
      new TwigFunction('path_lang', [$this, 'getPathLang']),
    ];
  }

  public function getPathLang($path, $langcode = '') {
    $options = ['absolute' => TRUE];
    if (!empty($langcode)) {
      if ($language = $this->languageManager->getLanguage($langcode)) {
        $options['language'] = $language;
      }
    }
    return $this->urlGenerator->generateFromRoute($path, [], $options);
  }
}
