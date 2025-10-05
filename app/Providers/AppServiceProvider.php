<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Kreait\Firebase\Factory;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind Firestore client for convenience: app('firebase.firestore')
        $this->app->singleton('firebase.firestore', function () {
            $config = config('firebase.default');
            $credentials = $config['credentials'] ?? null;
            $projectId = $config['project_id'] ?? null;

            // Resolve credentials path (supports relative path like "storage/app/firebase_credentials.json")
            $credentialsPath = $credentials;
            if ($credentials && !is_file($credentials)) {
                $credentialsPath = base_path($credentials);
            }

            $factory = (new Factory())->withServiceAccount($credentialsPath);
            if (!empty($projectId)) {
                $factory = $factory->withProjectId($projectId);
            }

            return $factory->createFirestore();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
