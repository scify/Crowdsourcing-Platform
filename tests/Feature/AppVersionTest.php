<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User\User;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class AppVersionTest extends TestCase {
    #[Test]
    public function app_version_comes_from_package_json(): void {
        $this->assertSame($this->packageVersion(), config('app.version'));
    }

    #[Test]
    public function home_footer_shows_the_version_and_the_deployed_commit(): void {
        config(['app.commit' => 'abc1234']);

        $this->get(route('home', ['locale' => 'en']))
            ->assertOk()
            ->assertSee('<pre class="d-inline">' . $this->packageVersion() . ' (abc1234)</pre>', false);
    }

    #[Test]
    public function home_footer_shows_no_commit_when_it_is_unknown(): void {
        config(['app.commit' => null]);

        $this->get(route('home', ['locale' => 'en']))
            ->assertOk()
            ->assertSee('<pre class="d-inline">' . $this->packageVersion() . '</pre>', false);
    }

    #[Test]
    public function backoffice_footer_shows_the_version_and_the_deployed_commit(): void {
        config(['app.commit' => 'abc1234']);
        $this->be(User::factory()->create());

        $this->get(route('my-dashboard', ['locale' => 'en']))
            ->assertOk()
            ->assertSee('<b>Version</b> ' . $this->packageVersion() . ' (abc1234)', false);
    }

    private function packageVersion(): string {
        return json_decode(file_get_contents(base_path('package.json')), true, flags: JSON_THROW_ON_ERROR)['version'];
    }
}
