<?php

namespace Templates\Wedding\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class WeddingTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Wedding';

    protected string $moduleNameLower = 'wedding';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
