<?php

namespace Weloveahmed\AutoValidator\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeOverrideCommand extends Command
{
    protected $signature = 'autovalidator:override {model}';
    protected $description = 'Create a new validation override file for a model';

    public function handle()
    {
        $model = $this->argument('model');
        $path = config('auto-validator.overrides_path', app_path('AutoValidation'));
        $file = "{$path}/{$model}.php";

        if (!File::isDirectory($path)) {
            File::makeDirectory($path, 0755, true);
        }

        if (File::exists($file)) {
            $this->error("Override for {$model} already exists!");
            return;
        }

        $content = "<?php\n\nreturn [\n    // 'column_name' => ['required', 'string', 'max:255'],\n];\n";
        File::put($file, $content);

        $this->info("Override created successfully at {$file}");
    }
}
