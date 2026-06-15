<?php

declare(strict_types=1);

namespace Modules\Core\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

abstract class ModuleServiceProvider extends ServiceProvider
{
    abstract protected function moduleName(): string;
    abstract protected function modulePath(): string;

    public function boot(): void
    {
        $this->loadModuleRoutes();
        $this->loadModuleMigrations();
        $this->loadModuleViews();
    }

    protected function loadModuleViews(): void
    {
        $viewsPath = $this->modulePath() . '/Resources/views';

        if (is_dir($viewsPath)) {
            $this->loadViewsFrom($viewsPath, strtolower($this->moduleName()));
        }
    }
    
    protected function loadModuleRoutes(): void
    {
        $webRoutes = $this->modulePath() . '/Routes/web.php';

        if (file_exists($webRoutes)) {
            Route::middleware('web')->group($webRoutes);
        }
    }

    protected function loadModuleMigrations(): void
    {
        $migrationsPath = $this->modulePath() . '/Database/Migrations';

        if (is_dir($migrationsPath)) {
            $this->loadMigrationsFrom($migrationsPath);
        }
    }
}
