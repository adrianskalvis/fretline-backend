<?php

namespace App\Console\Commands;

use Illuminate\Foundation\Console\ServeCommand as LaravelServeCommand;

// php artisan serve ar lielākiem augšupielādes limitiem audio failiem.
// PHP noklusējumā atļauj tikai 2 MB, un šo vērtību nevar mainīt no koda pēc palaišanas.
class ServeCommand extends LaravelServeCommand
{
    protected function serverCommand()
    {
        $command = parent::serverCommand();
        $position = array_search('-S', $command, true);

        array_splice($command, $position, 0, [
            '-d', 'upload_max_filesize=20M',
            '-d', 'post_max_size=25M',
        ]);

        return $command;
    }
}
