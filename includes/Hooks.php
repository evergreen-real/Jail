<?php

namespace MediaWiki\Extension\Jail;

use MediaWiki\Context\IContextSource;
use MediaWiki\Title\Title;
use MediaWiki\User\User;
use MediaWiki\Output\OutputPage;
use MediaWiki\Permissions\PermissionStatus;

class Hooks {

    /**
     * Helper function to get allowed jail titles
     */
    private static function getJailTitles( IContextSource $context ): array {
        $config = $context->getConfig();
        $jailPageName = $config->get( 'JailPage' );
        
        $jailTitle = Title::newFromText( $jailPageName );
        $jailTalkTitle = $jailTitle ? $jailTitle->getTalkPage() : null;

        return [ $jailTitle, $jailTalkTitle ];
    }

    /**
     * Intercepts navigation and redirects jailed users back if they wander off
     */
    public static function onBeforeInitialize( Title &$title, $unused, OutputPage &$output, User &$user, IContextSource $context ) {
        if ( in_array( 'jailed', $user->getGroups() ) ) {
            list( $jailTitle, $jailTalkTitle ) = self::getJailTitles( $context );

            // If they aren't on the Jail page or the Jail Talk page, pull them back
            if ( ( !$jailTitle || !$title->equals( $jailTitle ) ) && ( !$jailTalkTitle || !$title->equals( $jailTalkTitle ) ) ) {
                $output->redirect( $jailTitle->getFullURL(), '302' );
                return false;
            }
        }
        return true;
    }

    /**
     * Strictly blocks all editing across the wiki EXCEPT for the designated Jail Chat page
     */
    public static function onGetUserPermissionsErrors( Title $title, User $user, $action, PermissionStatus $status ) {
        // We only care about blocking write actions (edit)
        if ( $action === 'edit' && in_array( 'jailed', $user->getGroups() ) ) {
            global $wgMediaWikiEnv; // Using MediaWiki context helper
            $context = \RequestContext::getMain();
            list( $jailTitle, $jailTalkTitle ) = self::getJailTitles( $context );

            // If they are trying to edit anything that isn't the Jail Talk page, deny it
            if ( !$jailTalkTitle || !$title->equals( $jailTalkTitle ) ) {
                $status->fatal( 'badaccess-groups' );
                return false;
            }
        }
        return true;
    }

    /**
     * Prevents self-unflagging
     */
    public static function onUserAddGroup( User $user, &$group, &$expiry ) { return true; }
    public static function onUserRemoveGroup( User $user, &$group ) {
        if ( in_array( 'jailed', $user->getGroups() ) && $group === 'jailed' ) {
            throw new \ErrorPageError( 'badaccess-groups', 'you-cannot-escape-jail' );
        }
        return true;
    }
}
