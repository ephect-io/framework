<?php

namespace Ephect\Commands\Dev;

use Ephect\Framework\CLI\Console;
use Ephect\Framework\CLI\Enums\ConsoleColors;
use Ephect\Framework\Commands\AbstractCommandLib;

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
                $this->removeDirectory($distRoot);
            }

            Console::writeLine("%s", "Running webpack...", ConsoleColors::CYAN);
            $output = null;
            $returnValue = null;
            exec($nodeBin . 'webpack --config webpack.config.js', $output, $returnValue);

            if(!file_exists($distRoot . $appJs)) {
                throw new \Exception("Webpack build failed. Please check the output for errors.");
            }

            // Copy the built files to the document root
            copy($distRoot . $appJs, \Constants::DOCUMENT_ROOT . $appJs);
            $this->copyDirectory($assetsDir, \Constants::DOCUMENT_ROOT);

            // Create the 'modules' directory if it doesn't exist
            $modulesDir = $root . 'modules' . DIRECTORY_SEPARATOR;
            if (!is_dir($modulesDir)) {
                mkdir($modulesDir, 0755, true);
            }

            // Copy the 'human-writes' module to the 'modules' directory
            copy($root . 'node_modules' . DIRECTORY_SEPARATOR . 'human-writes' . DIRECTORY_SEPARATOR . 'dist' . DIRECTORY_SEPARATOR . 'web' . DIRECTORY_SEPARATOR . 'human-writes.min.js', $modulesDir . 'human-writes.min.js');

        } catch (\Exception $ex) {
            Console::error($ex);
        }

    }

    /**
     * Recursively remove a directory and its contents.
     *
     * @param string $dir The directory to remove
     * @return bool
     */
    function removeDirectory($dir)
    {
        if (!is_dir($dir)) {
            return false;
        }

        $files = array_diff(scandir($dir), array('.', '..'));
        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            is_dir($path) ? removeDirectory($path) : unlink($path);
        }

        return rmdir($dir);
    }

    /**
     * Recursively copy a directory and its contents.
     *
     * @param string $src The source directory
     * @param string $dst The destination directory
     * @return bool
     */
    function copyDirectory($src, $dst)
    {
        $dir = opendir($src);
        if (!is_dir($dst)) {
            mkdir($dst, 0755, true);
            Console::writeLine("%s", "Created directory: $dst", ConsoleColors::GREEN);
        }

        while (($file = readdir($dir)) !== false) {
            if ($file !== '.' && $file !== '..') {
                $srcFile = realpath($src . DIRECTORY_SEPARATOR . $file);
                $dstFile = realpath($dst . DIRECTORY_SEPARATOR . $file);
                if (is_dir($srcFile)) {
                    $this->copyDirectory($srcFile, $dstFile);
                } else {
                    copy($srcFile, $dstFile);
                    Console::writeLine("%s", "Copied file: $dstFile", ConsoleColors::GREEN);
                }
            }
        }

        closedir($dir);
        return true;
    }
}

