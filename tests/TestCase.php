<?php

namespace Weloveahmed\AutoValidator\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Weloveahmed\AutoValidator\AutoValidatorServiceProvider;
use Weloveahmed\AutoValidator\Facades\AutoValidator;

class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            AutoValidatorServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app)
    {
        return [
            'AutoValidator' => AutoValidator::class,
        ];
    }

    protected function defineDatabaseMigrations()
    {
        $this->loadLaravelMigrations();

        \Illuminate\Support\Facades\Schema::create('employees', function ($table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->integer('age')->nullable();
            $table->foreignId('department_id')->nullable()->constrained('departments');
            $table->timestamps();
        });

        \Illuminate\Support\Facades\Schema::create('departments', function ($table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
    }
}
