<?php

namespace Sunnysideup\GetSiteControl\Extensions;

use SilverStripe\Forms\FieldList;
use SilverStripe\Forms\LiteralField;
use SilverStripe\Forms\TextField;

/**
  * ### @@@@ START REPLACEMENT @@@@ ###
  * WHY: automated upgrade
  * OLD: SilverStripe\ORM\DataExtension
  * NEW: SilverStripe\Core\Extension ...  (COMPLEX)
  * EXP: Removed deprecated class SilverStripe\ORM\DataExtension - subclass SilverStripe\Core\Extension instead. See: https://docs.silverstripe.org/en/6/changelogs/6.0.0/
  * ### @@@@ STOP REPLACEMENT @@@@ ###
  */
use SilverStripe\Core\Extension;

class SiteConfigExtension extends DataExtension
{
    private static $db = [
        'GetSiteControlAPI' => 'Varchar(30)',
    ];

    public function updateCMSFields(FieldList $fields)
    {
        $fields->addFieldsToTab(
            'Root.GetSiteControl',
            [
                TextField::create(
                    'GetSiteControlAPI',
                    'GetSiteControl API Key'
                )
                    ->setDescription('Add just the key at the end of the link //l.getsitecontrol.com/3w0pvyd7.js, API Key is 3w0pvyd7'),

                LiteralField::create(
                    'GetSiteControlAPIHelp',
                    'Go to: <a target="_blank" href="https://dash.getsitecontrol.com/">GetSiteControl Dashboard</a>'
                ),
            ]
        );
    }
}
