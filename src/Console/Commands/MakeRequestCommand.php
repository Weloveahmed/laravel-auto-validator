<?php

namespace Weloveahmed\AutoValidator\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeRequestCommand extends Command
{
    protected $signature = 'autovalidator:request {model}';
    protected $description = 'Create new Store and Update FormRequests using AutoValidator';

    public function handle()
    {
        $model = $this->argument('model');
        $this->createRequest($model, 'Store');
        $this->createRequest($model, 'Update');
    }

    protected function createRequest($model, $type)
    {
        $name = "{$type}{$model}Request";
        $path = app_path("Http/Requests/{$model}");
        $file = "{$path}/{$name}.php";

        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0755, true);
        }

        if (File::exists($file)) {
            $this->error("{$name} already exists!");
            return;
        }

        $context = strtolower($type);
        $content = $this->getStub($name, $model, $context);
        File::put($file, $content);

        $this->info("{$name} created successfully at {$file}");
    }

    protected function getStub($name, $model, $context)
    {
        $idParam = $context === 'update' ? '$this->route(\'' . strtolower($model) . '\')' : 'null';

        return "<?php

namespace App\Http\Requests\\{$model};

use Illuminate\Foundation\Http\FormRequest;
use Weloveahmed\AutoValidator\Facades\AutoValidator;

class {$name} extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return AutoValidator::for(\\\\App\\\\Models\\\\{$model}::class)->{$context}({$idParam})->rules();
    }
}";
    }
}
