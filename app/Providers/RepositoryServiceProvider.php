<?php

namespace App\Providers;

use App\Interfaces\AutentikasiRepositoryInterface;
use App\Interfaces\PegawaiRepositoryInterface;
use App\Repositories\AutentikasiRepository;
use App\Repositories\PegawaiRepository;
use Illuminate\Support\ServiceProvider;
use App\Interfaces\KategoriLaporanRepositoryInterface;
use App\Repositories\KategoriLaporanRepository;
use App\Interfaces\LaporanRepositoryInterface;
use App\Repositories\LaporanRepository;
use App\Interfaces\StatusLaporanRepositoryInterface;
use App\Repositories\StatusLaporanRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            AutentikasiRepositoryInterface::class,
            AutentikasiRepository::class
        );
        $this->app->bind(
            PegawaiRepositoryInterface::class,
            PegawaiRepository::class
        );

        $this->app->bind(
            KategoriLaporanRepositoryInterface::class,
            KategoriLaporanRepository::class
        );

        $this->app->bind(
            LaporanRepositoryInterface::class,
            LaporanRepository::class
        );

        $this->app->bind(
            StatusLaporanRepositoryInterface::class,
            StatusLaporanRepository::class
        );
    }
}
