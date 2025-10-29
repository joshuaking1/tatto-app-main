<?php
namespace Deployer;

require 'recipe/laravel.php';

// Config

set('repository', 'https://github.com/joshuaking1/tatto-app.git');

add('shared_files', []);
add('shared_dirs', []);
add('writable_dirs', []);

// Hosts
host('sjinkandbeyond.com') // Your domain or server IP
    ->set('remote_user', 'u457676259') // Your Hostinger SSH username
    ->set('deploy_path', '~/domains/sjinkandbeyond.com/public_html/sjinkandbeyond-app') // Updated path for new app name
    ->set('ssh_multiplexing', true);


// Build frontend assets
task('npm:build', function () {
    cd('{{release_path}}');
    run('npm install');
    run('npm run build');
});

// Add it to the main deployment flow
after('deploy:vendors', 'npm:build');

// Hooks

after('deploy:failed', 'deploy:unlock');
