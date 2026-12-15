<?php
declare(strict_types=1);
namespace Helhum\TYPO3\ConfigHandling;

use TYPO3\CMS\Core\Site\Entity\SiteSettings;
use TYPO3\CMS\Core\Site\SiteSettingsFactory;
use TYPO3\CMS\Core\Site\SiteSettingsProvider;

final readonly class Typo3SiteSettingsFactory extends SiteSettingsFactory
{
    public function __construct(SiteSettingsFactory $factory)
    {
        parent::__construct(
            $factory->configPath,
            $factory->setRegistry,
            $factory->settingsTypeRegistry,
            $factory->settingsFactory,
            $factory->yamlFileLoader,
            $factory->cache,
            $factory->cacheIdentifier,
            $factory->settingsFileName,
        );
    }

    public function createSettings(array $sets = [], ?string $siteIdentifier = null, array $inlineSettings = []): SiteSettings
    {
        if ($siteIdentifier === null || $inlineSettings === []) {
            return parent::createSettings($sets, $siteIdentifier, $inlineSettings);
        }

        // Resolve overrides last so nested keys also override dotted keys defined by a site set.
        $providers = $this->getSettingsProviders($this->loadLocalSettings($siteIdentifier) ?? [], $sets);
        $providers[] = new SiteSettingsProvider($inlineSettings);
        return SiteSettings::create($this->settingsFactory->resolveSettings(...$providers));
    }
}
