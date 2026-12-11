# Expanded Singles
Expanded Singles changes the Entries Index sidebar to list all Singles, rather than grouping them under a 'Singles' link.

![Expanded Singles listed in the Craft 5 sidebar](../../screenshots/expanded-singles-craft5-sidebar.png)

Functionality can be turned off without uninstalling the plugin, reverting to the original layout.

Clicking on a Single in the menu will re-load the main index table with your lone Single. To go straight to editing the single, turn on the 'Redirect to Entry' option in the plugin settings.

For example, if your site has Home, About and Contact singles, open Entries after installing the plugin. Each single appears in the sidebar, so an editor can choose About directly. Enable **Redirect to Entry** if that selection should open the editor immediately, then select About again to check the result. Leave it disabled if you prefer to see the entry in the index before opening it.

## Sidebar Labels

Each single is listed under its section name by default. To show something different in the sidebar, set a label for it under **Sidebar Labels** in the plugin settings, or with the [`singleLabels`](docs:get-started/configuration#singlelabels) config setting. The section keeps its own name everywhere else, including user permissions.

For example, a multi-site install might have a landing page single for each site, named “Site A Landing Page” and “Site B Landing Page” so they're easy to tell apart in permissions. Give each one the label “Landing Page” and the sidebar shows “Landing Page” for whichever site you're viewing.
