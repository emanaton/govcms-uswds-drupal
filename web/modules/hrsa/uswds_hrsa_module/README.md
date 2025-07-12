# USWDS HRSA Module

This module provides support for the shared USWDS HRSA theme.

# HRSA Display Extender
The views module is being extended to include settings specific to HRSA
functionality via the Views Display Extender plugin, which provides the means to
add additional configuration options to views. As we have more specialty views
formatting needs across the HRSA sites, we can expand the implementation of this
plugin to capture those settings. There is presently no good guide for how to do
this, but if you look into the code of the HrsaDisplayExtender.php file, it
should be mostly discoverable and/or self-explanatory.

## Reference List
There are several views that have the same display requirements, and rather than coding for each one individually, this logic is now captured in Reference List options in the Views UI via the HRSA Display Extender. For the most part, this module just provides the settings, which the actual changes to the view are made in the uswds_hrsa theme. See the Help screen at /admin/help/uswds_hrsa_module for a deeper explanation on how to implement these views, and what functionality they support.

## Upgrading To Repo Versions
When upgrading a site to a newer tag/version of this repo, check your current version as compared to the one your going to, and perform any upgrade steps on that site as prescribed here.

### 1.2
A new view has been added to the `config/install` directory, and an update hook has been added to install it. However, each site needs to install this view manually after its been added. To accomplish this:
1. run `drush update` import the view the database (not `drush deploy`, as this will run `drush cim` as a part of its process and remove the newly added view).
2. run `drush cex` to export the view to the site's files
3. add the newly exported view and support file to the git repo and commit.

Further, a config page has been created to generate tokens used by that view to insert domain names:
1. Open Configuration -> System -> HRSA Settings (/admin/config/system/hrsa_settings).
2. Populate the URL fields as indicated.
3. Save the settings form.
4. run `drush cex` to export the settings.
5. add the newly exported settings yml file to the git repo and commit.

### 2.7
Converting all field_hrsa_meta_description fields to field_meta_tags. Before running the update process after updating to this version, you must:
1. For each content type that uses the `field_hrsa_meta_description` field:
   1. Open the Manage Fields tab and change the Label of the `field_hrsa_meta_description` field to "DO NOT USE".
   2. Open the Manage Form Display tab and drag the `field_hrsa_meta_description` below the Disabled line.
   3. Open the Manage Display tab and drag the `field_hrsa_meta_description` below the Disabled line.
2. For each content type that can be displayed as a page:
   1. Open the Manage Fields tab and:
      1. if the `field_meta_tags` field does *not* exist on this site, then click Create New Field, select the Meta Tags field type, type "Meta Tags" in the label (generating the machine name of `field_meta_tags`), and save the config screens for the field without making any changes.
      2. If the `field_meta_tags` field *does* exist on this site, then click the Re-Use An Existing Field button, select the `field_meta_tags` field, and save the config screens for the field without making any changes.
   2. Open the Manage Form Display tab and drag the `field_meta_tags` down towards the bottom of the active fields (if it's not already).
   3. Open the Manage Display tab and drag the `field_meta_tags` below the Disabled line.
4. Remove the reference in Meta Tags module to the `field_hrsa_meta_description` field:
   1. Open the Meta Tags config page (/admin/config/search/metatag).
   2. Expand the Content section; if `field_hrsa_meta_description` is mentioned, then click the Edit button for this section.
   3. In the Description field, remove the token for the `field_hrsa_meta_description` field.
   4. Save the page.
5. Export all the new config and commit it.

### 2.19
Adds support config for the USWDS HRSA theme's Featured Content Boxes paragraph type.

### 2.39
Adds support config for the USWDS HRSA theme's Featured Content Boxe paragraph type, HRSA callout buttons paragraph type, and HRSA hero paragraph type.

### 2.75
Adds uswds_hrsa_module_delete_entity_queue function to delete an entity queue and all its associated subqueues.
