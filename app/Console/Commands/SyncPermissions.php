<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Symfony\Component\Finder\Finder;

class SyncPermissions extends Command
{
    protected $signature = 'permissions:sync';
    protected $description = 'Sincroniza permissões baseadas nos Resources Filament';

    public function handle(): int
    {
        $this->info('Sincronizando permissões...');

        $resourcePath = app_path('Filament/Resources');
        
        if (!is_dir($resourcePath)) {
            $this->error('Diretório de Resources não encontrado.');
            return self::FAILURE;
        }

        $finder = new Finder();
        $finder->files()->in($resourcePath)->name('*Resource.php');

        $actions = ['access', 'create', 'edit', 'delete', 'view'];
        $created = 0;

        foreach ($finder as $file) {
            $className = $file->getBasename('.php');
            
            foreach ($actions as $action) {
                $permissionName = "{$action}:{$className}";
                
                Permission::firstOrCreate([
                    'name' => $permissionName,
                    'guard_name' => 'web',
                ]);
                
                $created++;
            }
        }

        $this->info("{$created} permissões sincronizadas com sucesso!");
        
        return self::SUCCESS;
    }
}
