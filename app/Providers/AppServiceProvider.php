<?php

namespace App\Providers;
use App\Models\User;
use App\Models\role;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL; // Add this line to import the URL facade

class AppServiceProvider extends ServiceProvider
{
    /** 
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        if(env(key: 'APP_ENV')!='local'){
            URL::forceScheme(scheme:'https');
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        // dd("=--------");

// TODO: can we define multiple gates in this file and how to use them



        // This Content Is Hide For Accountant And Show Another
        Gate::define('isadmin', function(User $user){
            if( $user->role->name === 'admin'){
                return true;
            }else{
                return false;
            }
        });
        Gate::define('isaccountant', function(User $user){
            if( 
                $user->role->name === 'accountant'
                ){

                return true;
            }else{
                return false;
            }
        });
        // This Content Is Hide For receptionist And Show Another
        Gate::define('isreceptionist', function(User $user){

            if( 
                $user->role->name === 'receptionist'
                ){
                return true;
            }else{
                return false;
            }
        });
        // This Content Is Hide For doctor And Show Another
        Gate::define('isdoctor', function(User $user){

            if( 
                $user->role->name === 'doctor' 
                ){
                return true;
            }else{
                return false;
            }
        });
        // This Content Is Hide For pharmacist And Show Another
        Gate::define('ispharmacist', function(User $user){
            if( 
                $user->role->name === 'pharmacist' 
                ){
                return true;
            }else{
                return false;
            }
        });
        // This Content Is Hide For pathologist And Show Another
        Gate::define('ispathologist', function(User $user){
            if( 
                $user->role->name === 'pathologist'
                ){
                return true;
            }else{
                return false;
            }
        });
        // This Content Is Hide For radiologist And Show Another
        Gate::define('isradiologist', function(User $user){
            if( 
                $user->role->name === 'radiologist'
                ){
                return true;
            }else{
                return false;
            }
        });
        // This Content Is Hide For patient And Show Another
        Gate::define('ispatient', function(User $user){
            if(
                $user->role->name === 'patient'
                ){
                return true;
            }else{
                return false;
            }
        });
    }
}
