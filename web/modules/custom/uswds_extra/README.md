# USWDS Module

This module provides support for the shared USWDS theme.

# Display Extender
The views module is being extended to include settings specific to USWDS Extra
functionality via the Views Display Extender plugin, which provides the means to
add additional configuration options to views. As we have more specialty views
formatting needs across the sites, we can expand the implementation of this
plugin to capture those settings. There is presently no good guide for how to do
this, but if you look into the code of the UswdsExtraDisplayExtender.php file, it
should be mostly discoverable and/or self-explanatory.

## Reference List
There are several views that have the same display requirements, and rather than coding for each one individually, this logic is now captured in Reference List options in the Views UI via the Display Extender. For the most part, this module just provides the settings, which the actual changes to the view are made in the theme. See the Help screen at /admin/help/uswds_extra for a deeper explanation on how to implement these views, and what functionality they support.

## Upgrading To Repo Versions
When upgrading a site to a newer tag/version of this repo, check your current version as compared to the one your going to, and perform any upgrade steps on that site as prescribed here.

