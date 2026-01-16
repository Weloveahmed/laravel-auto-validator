<?php

namespace Weloveahmed\AutoValidator\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeProfileCommand extends Command
{
    protected $signature = 'autovalidator:profile {profile} {model?}';
    protected $description = 'Create a new validation profile file';

    public function handle()
    {
        $profile = $this->argument('profile');
        $model   = $this->argument('model') ?? 'Common';

        $path = config('auto-validator.profiles_path', app_path('AutoValidation/Profiles'));
        $dir  = "{$path}/{$profile}";
        $file = "{$dir}/{$model}.php";

        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        if (File::exists($file)) {
            $this->error("Profile {$profile} for {$model} already exists!");
            return;
        }

        $content = "<?php\n\nreturn [\n    // 'column_name' => ['required', 'string', 'max:255'],\n];\n";
        File::put($file, $content);

        $this->info("Profile created successfully at {$file}");
    }
}
