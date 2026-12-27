<?php

namespace Ephect\Framework\Utils;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class File
{
    public static function walkTreeFiltered(string $path, array $filter = [], bool $maxDepth1 = false): array|bool
    {
        if(!is_dir($path)) {
            return false;
        }

        $result = [];

        $l = strlen($path);

        $iterator = null;

        if ($maxDepth1) {
            $iterator = dir($path);

            while ($file = $iterator->read()) {
                $fi = pathinfo($file);

                if ($fi['basename'] == '.' || $fi['basename'] == '..') {
                    continue;
                }

                if (is_dir($file)) {
                    continue;
                }

                if (isset($fi['extension']) && $fi['extension'] === 'DS_Store') {
                    continue;
                }

                if (
                    (count($filter) > 0 && isset($fi['extension']) && in_array($fi['extension'], $filter))
                    || count($filter) === 0
                ) {
                    $result[] = $file;
                }
            }
        } else {
            $dir_iterator = new RecursiveDirectoryIterator($path, FilesystemIterator::FOLLOW_SYMLINKS);
            $iterator = new RecursiveIteratorIterator($dir_iterator, RecursiveIteratorIterator::CHILD_FIRST);

            foreach ($iterator as $file) {
                $fi = pathinfo($file->getPathName());

                if ($fi['basename'] == '.' || $fi['basename'] == '..') {
                    continue;
                }

                if (is_dir($file->getPathName())) {
                    continue;
                }

                if (isset($fi['extension']) && $fi['extension'] === 'DS_Store') {
                    continue;
                }

                if (
                    (count($filter) > 0 && isset($fi['extension']) && in_array($fi['extension'], $filter))
                    || count($filter) === 0
                ) {
                    $result[] = substr($file->getPathName(), $l);
                }
            }
        }

        return $result;
    }

    public static function walkTree(string $path, array &$tree = []): int
    {
        $class_func = array(__CLASS__, __FUNCTION__);
        return is_file($path) ?
            @array_push($tree, $path) :
            array_map($class_func, glob($path . '/*'), $tree);
    }

    public static function delTree(string $path): bool
    {
        $class_func = array(__CLASS__, __FUNCTION__);
        return is_file($path) ?
            @unlink($path) :
            array_map($class_func, glob($path . '/*')) == @rmdir($path);
    }

    public static function safeMkDir(string $directory): bool
    {
        if (!$result = file_exists($directory)) {
            $result = mkdir($directory, 0775, true);
        }

        return $result;
    }

    public static function safeRmdir($src): bool
    {
        if (!file_exists($src)) {
            return false;
        }

        $dir = opendir($src);
        while (false !== ($file = readdir($dir))) {
            if (($file != '.') && ($file != '..')) {
                $full = $src . DIRECTORY_SEPARATOR . $file;
                if (is_dir($full)) {
                    self::safeRmdir($full);
                } else {
                    unlink($full);
                }
            }
        }
        closedir($dir);
        rmdir($src);

        return true;
    }

    public static function safeWrite(string $filename, string $contents): ?int
    {
        $dir = pathinfo($filename, PATHINFO_DIRNAME);
        self::safeMkDir($dir);
        return (false === $len = file_put_contents($filename, $contents)) ? null : $len;
    }

    public static function safeRead(string $filename): ?string
    {
        if (!file_exists($filename)) {
            return null;
        }
        return (false === $contents = file_get_contents($filename)) ? null : $contents;
    }

    public static function safeCopy(string $source, string $destination): bool
    {
        if (!file_exists($source)) {
            return false;
        }

        $dir = pathinfo($destination, PATHINFO_DIRNAME);
        self::safeMkDir($dir);

        copy($source, $destination);

        return true;
    }

    public static function safeReadLines(string $filename): ?array
    {
        if (!file_exists($filename)) {
            return null;
        }
        return (false === $contents = file($filename)) ? null : $contents;
    }

    /**
     * Recursively remove a directory and its contents.
     *
     * @param string $dir The directory to remove
     * @return bool
     */
    public static function removeDirectory($dir)
    {
        if (!is_dir($dir)) {
            return false;
        }

        $files = array_diff(scandir($dir), array('.', '..'));
        foreach ($files as $file) {
            $path = $dir . '/' . $file;
            is_dir($path) ? self::removeDirectory($path) : unlink($path);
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
    public static function copyDirectory($src, $dst, ?callable $callback = null)
    {
        $dir = opendir($src);
        $isNewDir = false;
        if (!is_dir($dst)) {
            mkdir($dst, 0755, true);
            $isNewDir = true;
        }

        while (($file = readdir($dir)) !== false) {
            if ($file !== '.' && $file !== '..') {
                $srcFile = realpath($src . DIRECTORY_SEPARATOR . $file);
                $dstFile = realpath($dst . DIRECTORY_SEPARATOR . $file);
                if (is_dir($srcFile)) {
                    self::copyDirectory($srcFile, $dstFile, $callback);
                } else {
                    copy($srcFile, $dstFile);

                    if ($callback) {
                        $callback($dst, $file, $isNewDir);
                    }
                }
            }
        }

        closedir($dir);
        return true;
    }

    /**
     * Should be replaced by realpath()
     *
     * @param string $path
     * @return string
     */
    public static function reducePath(string $path): string
    {
        $array = explode(DIRECTORY_SEPARATOR, $path);

        $c = count($array);
        $offset = 1;
        for ($i = 0; $i < $c; $i++) {
            if ($array[$i] == '..') {
                unset($array[$i]);
                unset($array[$i - $offset]);
                $offset += 2;
            }
        }

        return implode(DIRECTORY_SEPARATOR, $array);
    }
}
