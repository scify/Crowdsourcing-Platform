<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Utils\DeployedCommit;
use PHPUnit\Framework\TestCase;

final class DeployedCommitTest extends TestCase {
    private const HASH = '0123456789abcdef0123456789abcdef01234567';

    private string $dir;

    protected function setUp(): void {
        parent::setUp();
        $this->dir = sys_get_temp_dir() . '/deployed-commit-' . bin2hex(random_bytes(4));
        mkdir($this->dir . '/.git/refs/heads', 0777, true);
    }

    protected function tearDown(): void {
        exec('rm -rf ' . escapeshellarg($this->dir));
        parent::tearDown();
    }

    public function test_revision_file_wins_over_git(): void {
        file_put_contents($this->dir . '/REVISION', 'fedcba9876543210fedcba9876543210fedcba98' . "\n");
        $this->writeGit('ref: refs/heads/master', loose: self::HASH);

        $this->assertSame('fedcba9', DeployedCommit::short($this->dir));
    }

    public function test_reads_a_loose_branch_ref(): void {
        $this->writeGit('ref: refs/heads/master', loose: self::HASH);

        $this->assertSame('0123456', DeployedCommit::short($this->dir));
    }

    public function test_reads_a_packed_branch_ref(): void {
        $this->writeGit('ref: refs/heads/master');
        file_put_contents($this->dir . '/.git/packed-refs', "# pack-refs with: peeled fully-peeled sorted\n" . self::HASH . " refs/heads/master\n");

        $this->assertSame('0123456', DeployedCommit::short($this->dir));
    }

    public function test_reads_a_detached_head(): void {
        $this->writeGit(self::HASH);

        $this->assertSame('0123456', DeployedCommit::short($this->dir));
    }

    public function test_returns_null_without_a_source(): void {
        exec('rm -rf ' . escapeshellarg($this->dir . '/.git'));

        $this->assertNull(DeployedCommit::short($this->dir));
    }

    public function test_returns_null_for_a_revision_file_that_is_not_a_hash(): void {
        exec('rm -rf ' . escapeshellarg($this->dir . '/.git'));
        file_put_contents($this->dir . '/REVISION', 'not a hash');

        $this->assertNull(DeployedCommit::short($this->dir));
    }

    private function writeGit(string $head, ?string $loose = null): void {
        file_put_contents($this->dir . '/.git/HEAD', $head . "\n");
        if ($loose !== null) {
            file_put_contents($this->dir . '/.git/refs/heads/master', $loose . "\n");
        }
    }
}
