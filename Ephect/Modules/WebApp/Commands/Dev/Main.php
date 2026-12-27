<?php

namespace Ephect\Commands\Dev;

use Ephect\Framework\Commands\AbstractCommand;
use Ephect\Framework\Commands\Attributes\CommandDeclaration;

#[CommandDeclaration(verb: "dev")]
#[CommandDeclaration(desc: "Publish assets before building the app")]
class Main extends AbstractCommand
{
    public function run(): int
    {
        
        $lib = new Lib($this->application);
        $lib->publishAssets();

        return 0;
    }
}
