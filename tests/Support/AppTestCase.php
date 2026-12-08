<?php

namespace Tests\Support;

use App\Models\Campaign;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

abstract class AppTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    protected function makeUser(string $role = 'relawan', bool $verifiedOrganization = true, array $attributes = []): User
    {
        $factory = User::factory();

        if ($verifiedOrganization) {
            $factory = $factory->verifiedOrganization();
        }

        /** @var User $user */
        $user = $factory->create($attributes);
        $user->assignRole($role);

        return $user;
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    protected function makeCampaign(User $owner, array $attributes = []): Campaign
    {
        return Campaign::factory()->for($owner)->create(array_merge([
            'status' => 'approved',
            'expired_at' => now()->addDays(10),
            'collected_amount' => 0,
            'verified_at' => now()->subDay(),
        ], $attributes));
    }

    protected function attachDocument(Model $model, string $collection = 'source_documents'): void
    {
        $file = UploadedFile::fake()->image('dokumen-'.Str::random(6).'.jpg', 700, 900);

        $model->addMedia($file->getRealPath())
            ->usingFileName('dokumen-'.Str::random(6).'.jpg')
            ->toMediaCollection($collection);
    }
}
