<?php

namespace Ephect\Commands\Dev;

use Ephect\Framework\CLI\Console;
use Ephect\Framework\CLI\Enums\ConsoleColors;
use Ephect\Framework\Commands\AbstractCommandLib;
use Ephect\Framework\Utils\File;

class Lib extends AbstractCommandLib
{
    public function publishAssets(): void
    {
        try {
            // Get the target argument from the command line
            $root = \Constants::SITE_ROOT;
            $distRoot = $root . 'dist' . DIRECTORY_SEPARATOR;
            $nodeBin = $root . 'node_modules' . DIRECTORY_SEPARATOR . '.bin' . DIRECTORY_SEPARATOR;
            $appJs = 'app.min.js';
            $assetsDir = \Constants::APP_ROOT . 'Assets' . DIRECTORY_SEPARATOR;
    
            // Remove the 'dist' directory if it exists
            if (is_dir($distRoot)) {
                File::removeDirectory($distRoot);
            }

            Console::writeLine("%s", "Running webpack...", ConsoleColors::CYAN);
            $output = null;
            $returnValue = null;
            exec($nodeBin . 'webpack --config webpack.config.js', $output, $returnValue);

            if(!file_exists($distRoot . $appJs)) {
                throw new \Exception("Webpack build failed. Please check the output for errors.");
            }

            // Copy the built files to the document root
            File::safeCopy($distRoot . $appJs, \Constants::DOCUMENT_ROOT . $appJs);
            File::copyDirectory($assetsDir, \Constants::DOCUMENT_ROOT, function ($dst, $file, $isNewDir) {
                if ($isNewDir) {
                    Console::writeLine("%s", "Created directory: $dst", ConsoleColors::GREEN);
                } else {
                    $dstFile = realpath($dst . DIRECTORY_SEPARATOR . $file);
                    Console::writeLine("%s", "Copied file: $dstFile", ConsoleColors::GREEN);
                }
            });

            // Create the 'modules' directory if it doesn't exist
            $modulesDir = $root . 'modules' . DIRECTORY_SEPARATOR;
            if (!is_dir($modulesDir)) {
                File::safeMkDir($modulesDir);
            }

            // Copy the 'human-writes' module to the 'modules' directory
            File::safeCopy($root . 'node_modules' . DIRECTORY_SEPARATOR . 'human-writes' . DIRECTORY_SEPARATOR . 'dist' . DIRECTORY_SEPARATOR . 'web' . DIRECTORY_SEPARATOR . 'human-writes.min.js', $modulesDir . 'human-writes.min.js');

        } catch (\Exception $ex) {
            Console::error($ex);
        }

    }

}

