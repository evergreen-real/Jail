# Jail
MediaWiki Extension that prevents flagged users from leaving–even if they try to change their permissions!
___
How to use:
Simply 3 steps;
1. Install the Jail package. Best onto your extensions folder.
2. Add `$wgLoadExtension( 'Jail' );` onto your `LocalSettings.php`.
3. Add this to your `LocalSettings.php` as well;

```php
   // Core restrictions for jailed users
   $wgGroupPermissions['jailed']['read'] = true;
   $wgGroupPermissions['jailed']['edit'] = true; // Kept true so they can write to the chat page

   // Prevent them from doing anything else destructive
   $wgGroupPermissions['jailed']['move'] = false;
   $wgGroupPermissions['jailed']['createpage'] = false;
   $wgGroupPermissions['jailed']['createtalk'] = false;
   $wgGroupPermissions['jailed']['upload'] = false;
 ```
