<?php

declare(strict_types=1);

namespace App\Utils;

/**
 * The short hash of the deployed commit, for the footer.
 *
 * A deploy that copies files without .git writes the hash to a REVISION file.
 * A deploy with git pull keeps .git, so the hash comes from HEAD. The files are
 * read directly: git itself may be missing, or refuse a repository that the web
 * server's user does not own.
 */
class DeployedCommit {
    public static function short(string $basePath): ?string {
        $hash = self::fromRevisionFile($basePath) ?? self::fromGit($basePath . '/.git');

        return $hash === null ? null : substr($hash, 0, 7);
    }

    private static function fromRevisionFile(string $basePath): ?string {
        return self::hash(self::read($basePath . '/REVISION'));
    }

    // shortcut: .git as a file (git worktrees, submodules) gives no hash; deploys use a full clone.
    private static function fromGit(string $gitDir): ?string {
        $head = self::read($gitDir . '/HEAD');
        if ($head === null) {
            return null;
        }

        if (! preg_match('/^ref: (\S+)/', $head, $match)) {
            return self::hash($head);
        }

        $ref = $match[1];
        $loose = self::read($gitDir . '/' . $ref);
        if ($loose !== null) {
            return self::hash($loose);
        }

        $packed = self::read($gitDir . '/packed-refs');
        if ($packed !== null && preg_match('/^([0-9a-f]{40}) ' . preg_quote($ref, '/') . '$/m', $packed, $match)) {
            return $match[1];
        }

        return null;
    }

    private static function read(string $path): ?string {
        return is_file($path) && is_readable($path) ? file_get_contents($path) : null;
    }

    private static function hash(?string $text): ?string {
        $text = trim($text ?? '');

        return preg_match('/^[0-9a-f]{40}$/', $text) ? $text : null;
    }
}
