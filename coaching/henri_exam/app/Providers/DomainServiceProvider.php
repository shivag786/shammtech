<?php

// app/Providers/DomainServiceProvider.php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use DB;

class DomainServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Make the main domain globally accessible
        view()->share('mainDomain', $this->getMainDomain());
    }

    /**
     * Get the main domain from the subdomain.
     *
     * @return string
     */
    private function getMainDomain()
    {
        $host=DB::table('about_us')->get();
        // dd($host);
        if(count($host) > 0)
        {
             return $host[0]->maindomain;
        }
        $host = request()->getHost();
        $parts = explode('.', $host);

        if (count($parts) > 2) {
            $mainDomain = array_slice($parts, -2, 2);
            return implode('.', 'https://'.$mainDomain);
        }

        return $host;
    }

    public function register()
    {
        //
    }
}
