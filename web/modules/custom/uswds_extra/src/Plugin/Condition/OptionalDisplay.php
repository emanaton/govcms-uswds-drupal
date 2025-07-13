<?php

namespace Drupal\uswds_extra\Plugin\Condition;

use Drupal\Core\Cache\Cache;
use Drupal\Core\Condition\ConditionPluginBase;
use Drupal\Core\Entity\EntityStorageInterface;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Plugin\ContainerFactoryPluginInterface;
use Drupal\Core\Plugin\Context\ContextRepositoryInterface;
use Drupal\views\Views;
use Symfony\Component\DependencyInjection\ContainerInterface;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Provides a 'Optional Display' condition.
 *
 * @Condition(
 *   id = "optional_display",
 *   label = @Translation("Optional Display"),
 *   context_definitions = {
 *     "node" = @ContextDefinition("entity:node", label = @Translation("Node"), required = FALSE),
 *   }
 * )
 */
class OptionalDisplay extends ConditionPluginBase implements ContainerFactoryPluginInterface {


  /**
   * The request stack.
   *
   * @var \Symfony\Component\HttpFoundation\RequestStack
   */
  protected $requestStack;

  /**
   * The node storage.
   *
   * @var \Drupal\node\NodeStorageInterface
   */
  protected $nodeStorage;

  /**
   * The context manager service.
   *
   * @var \Drupal\Core\Plugin\Context\ContextRepositoryInterface
   */
  protected $contextRepository;

  /**
   * Constructs a OptionalDisplay condition plugin.
   *
   * @param array $configuration
   *   A configuration array containing information about the plugin instance.
   * @param string $plugin_id
   *   The plugin_id for the plugin instance.
   * @param array $plugin_definition
   *   The plugin implementation definition.
   */
  public function __construct(array $configuration, $plugin_id, $plugin_definition, RequestStack $request_stack, EntityStorageInterface $node_storage, ContextRepositoryInterface $contextRepository) {
    parent::__construct($configuration, $plugin_id, $plugin_definition);

    $this->requestStack = $request_stack;
    $this->nodeStorage = $node_storage;
    $this->contextRepository = $contextRepository;

    // set the defined contexts' values
    $this->setDefinedContextValues();
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container, array $configuration, $plugin_id, $plugin_definition) {
    return new static(
      $configuration,
      $plugin_id,
      $plugin_definition,
      $container->get('request_stack'),
      $container->get('entity_type.manager')->getStorage('node'),
      $container->get('context.repository')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
        'optional_display' => FALSE,
        'optional_display_default_hide' => FALSE,
        'optional_display_id' => FALSE,
        'optional_display_show_theme' => FALSE,
        'optional_display_override_title' => '',
      ] + parent::defaultConfiguration();
  }

  /**
   * {@inheritdoc}
   */
  public function buildConfigurationForm(array $form, FormStateInterface $form_state) {

    $form['optional_display'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Optional Display'),
      '#default_value' => $this->configuration['optional_display'] ?: FALSE,
      '#description' => $this->t("Checking this will allow content editors to control whether or not to display this block; if it's shown by default, then they'll have the option to hide it, and if it's hidden by default then they'll have the option to show it."),
    ];

    $states = [
      'visible' => [
        '[data-drupal-selector="edit-visibility-optional-display-optional-display"]' => [
          'checked' => TRUE,
        ],
      ],
    ];

    $form['optional_display_default_hide'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Hide By Default'),
      '#default_value' => $this->configuration['optional_display_default_hide'] ?: FALSE,
      '#description' => $this->t("Checking this will cause this block to be hidden by default, allowing Content Editors to select on a per-page-basis whether to show the block or not (as opposed to selecting whether to hide it).<br><br><strong>NOTE:</strong> Due to some complicated internal mechanisms in Drupal, this setting is incompatible with having the Pages visibility \"Hide for the listed pages\" setting set on the same block; if you wish to negate here, then you cannot have pages set to be hidden for hidden for specific paths."),
      '#states' => $states,
    ];

    $form['optional_display_show_theme'] = [
      '#type' => 'checkbox',
      '#title' => $this->t('Show Theme Name'),
      '#default_value' => $this->configuration['optional_display_show_theme'] ?: FALSE,
      '#description' => $this->t("When showing this block as an option on nodes, include the theme name."),
      '#states' => $states,
    ];

    $block_title = (
      ($v = $form_state->getBuildInfo())
      && array_key_exists('callback_object', $v)
      && is_object($v['callback_object'])
      && ($v = $v['callback_object']->getEntity())
      && is_object($v)
      && ($v = $v->get('settings'))
      && is_array($v)
      && ($v = $v['label'])
        ? $v
        : 'UNKNOWN'
    );

    $form['optional_display_override_title'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Override Title'),
      '#default_value' => $this->configuration['optional_display_override_title'] ?: '',
      '#description' => $this->t("Optionally override the title displayed when showing this block as an option on nodes. By default, the block title is used (i.e. \"@title\").", ['@title' => $block_title,]),
      '#states' => $states,
    ];

    $form['context_mapping']['#weight'] = 100;

    $form = parent::buildConfigurationForm($form, $form_state);
    $form['negate']['#access'] = FALSE;
    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function submitConfigurationForm(array &$form, FormStateInterface $form_state) {
    $this->configuration['optional_display'] = $form_state->getValue('optional_display');
    $this->configuration['optional_display_default_hide'] = $form_state->getValue('optional_display_default_hide');

    // Storing the form ID with this condition plugin's values becuase there's
    // not a convenient way to get to that datum in the context of the
    // ->evaluate() function.
    $this->configuration['optional_display_id'] = $form_state->getCompleteFormState()->getValue('id');
    $this->configuration['optional_display_show_theme'] = $form_state->getValue('optional_display_show_theme');
    $this->configuration['optional_display_override_title'] = $form_state->getValue('optional_display_override_title');

    parent::submitConfigurationForm($form, $form_state);
  }

  /**
   * {@inheritdoc}
   */
  public function summary() {
    if (empty($this->configuration['optional_display'])) {
      return $this->t('Not restricted');
    }

    return !!$this->configuration['optional_display_default_hide']
      ? $this->t('Can be displayed')
      : $this->t('Can be hidden');
  }

  /**
   * {@inheritdoc}
   */
  public function evaluate() {
    $form_id = $this->getConfiguration()['optional_display_id'];
    $optional_display = !!$this->getConfiguration()['optional_display'];
    $optional_display_default_hide = !!$this->getConfiguration()['optional_display_default_hide'];

    if (!$optional_display) {
      return TRUE;
    }

    // Only check the field on the node that holds the values that match the
    // settings for this block.
    $field_name = 'optional_block_' . ($optional_display_default_hide ? 'display' : 'hide');

    // Check if this route is to a view, and if so, check if that view has any
    // optional display settings that apply to this block's visibility settings.
    // Failing that, check if the current request is for a node page, and if so,
    // check if the node has any optional display settings that apply to this
    // block's visibility settings.
    if (
      ($route = \Drupal::routeMatch()->getRouteObject())
      && ($view_id = $route->getDefault('view_id'))
      && ($display_id = $route->getDefault('display_id'))
      && ($view = Views::getView($view_id))
      && ($view->setDisplay($display_id))
      && !!($extenders = $view->getDisplay()->getExtenders())
      && (array_key_exists('uswds_extra_display_extender', $extenders))
      && !empty($extenders['uswds_extra_display_extender']->options)
      && array_key_exists('optional_display', $extenders['uswds_extra_display_extender']->options)
      && !empty($extenders['uswds_extra_display_extender']->options['optional_display'][$field_name])
      && ($_values = array_values(array_filter($extenders['uswds_extra_display_extender']->options['optional_display'][$field_name])))
      && !empty($_values)
      && in_array($form_id, $_values)
    ) {
      // The value of optional_display_default_hide is always correct here because:
      // * if "Hide By Default" was not checked, then the block is always visible, and we want to hide the block if it's found in the selected $field_name values
      // * if "Hide By Default" was checked, then the block is always hidden, and we want to show the block if it's found in the selected $field_name values
      return !!$optional_display_default_hide;
    }

    if (
      ($node = $this->requestStack->getCurrentRequest()->get('node'))
      && $node->hasField('field_uswds_extra_' . $field_name)
      && ($_values = $node->get('field_uswds_extra_' . $field_name)->getValue())
      && (array_walk($_values, function(&$v) {$v = $v['value'];}))
      && !empty($_values)
      && in_array($form_id, $_values)
    ) {
      // The value of optional_display_default_hide is always correct here because:
      // * if "Hide By Default" was not checked, then the block is always visible, and we want to hide the block if it's found in the selected $field_name values
      // * if "Hide By Default" was checked, then the block is always hidden, and we want to show the block if it's found in the selected $field_name values
      return !!$optional_display_default_hide;
    }

    // The negated value of optional_display_default_hide is always correct here because:
    // * if "Hide By Default" was not checked, then the block is always visible
    // * if "Hide By Default" was checked, then the block is always hidden
    return !$optional_display_default_hide;
  }

  /**
   * {@inheritdoc}
   */
  public function getCacheContexts() {
    return Cache::mergeContexts(parent::getCacheContexts(), ['route', 'url']);
  }


  /**
   * Set values for the defined contexts of this plugin
   *
   */
  private function setDefinedContextValues() {
    // fetch the available contexts
    $available_contexts = $this->contextRepository->getAvailableContexts();

    // ensure that the contexts have data by getting corresponding runtime contexts
    $available_runtime_contexts = $this->contextRepository->getRuntimeContexts(array_keys($available_contexts));
    $plugin_context_definitions = $this->getContextDefinitions();
    foreach ($plugin_context_definitions as $name => $plugin_context_definition) {

      // identify and fetch the matching runtime context, with the plugin's context definition
      $matches = $this->contextHandler()
        ->getMatchingContexts($available_runtime_contexts, $plugin_context_definition);
      $matching_context = reset($matches);

      // set the value to the plugin's context, from runtime context value
      $this->setContextValue($name,$matching_context->getContextValue());
    }
  }
}
