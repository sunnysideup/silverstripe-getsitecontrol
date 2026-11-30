<?php

namespace Sunnysideup\GetSiteControl\Extensions;

use SilverStripe\SiteConfig\SiteConfig;
use SilverStripe\View\Requirements;
use SilverStripe\Core\Extension;



class PageControllerExtension extends Extension
{
    public function onAfterInit()
    {
        if (
            ! empty(SiteConfig::current_site_config()->GetSiteControlAPI) &&
            $this->IsGetSiteControlPage()
        ) {
            Requirements::javascript(
                '//l.getsitecontrol.com/' . preg_replace('/[^A-Za-z0-9_-]/', '', (string) SiteConfig::current_site_config()->GetSiteControlAPI) . '.js',
                [
                    'async' => true,
                ]
            );
        }
    }

    public function IsGetSiteControlPage(): bool
    {
        if ($this->getOwner()->hasMethod('IsGetSiteControlEnabledOnPageLevelOverride')) {
            return $this->getOwner()->IsGetSiteControlEnabledOnPageLevelOverride();
        }

        return
            $this->getOwner()->dataRecord->IsGetSiteControlEnabledOnPageLevel() &&
            $this->getOwner()->dataRecord->ActiveGetSiteControl
        ;
    }
}
