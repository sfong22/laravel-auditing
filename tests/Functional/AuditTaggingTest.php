<?php

namespace OwenIt\Auditing\Tests\Functional;

use OwenIt\Auditing\Models\AuditTag;
use OwenIt\Auditing\Tests\AuditingTestCase;
use OwenIt\Auditing\Tests\Models\User;

class AuditTaggingTest extends AuditingTestCase
{
    protected bool $auditTaggingEnabled = true;

    public function test_it_will_generate_tags_with_audit_tagging_enabled()
    {
        $this->app['config']->set('AUDIT_TAGGING_ENABLED', true);

        $user = User::factory()->create();
        $audit = $user->audits()->first();

        $this->assertNotNull($audit);
        $this->assertSame($user->first_name, $audit->tags);
    }

    public function test_it_will_generate_audit_tags_with_audit_tagging_enabled()
    {
        $this->app['config']->set('audit.tag_enabled', true);

        $user = User::factory()->create();
        $audit = $user->audits()->first();
        $auditTag = AuditTag::first();

        $this->assertNotNull($auditTag);
        $this->assertSame($user->first_name, $auditTag->tag);
    }

    public function test_it_will_not_generate_duplicate_audit_tags()
    {
        $this->app['config']->set('audit.tag_enabled', true);

        $user = User::factory()->create();
        $user->email = "NewName@example.com";
        $user->save();
        $auditCount = $user->audits()
            ->count();
        $auditTagCount = AuditTag::where('tag', $user->first_name)
            ->count();

        $this->assertEquals(2, $auditCount);
        $this->assertEquals(1, $auditTagCount);
    }

    public function test_it_can_retrieve_audit_tag_from_audit()
    {
        $this->app['config']->set('audit.tag_enabled', true);

        $user = User::factory()->create();
        $audit = $user->audits()->first();

        $this->assertCount(1, $audit->auditTags);
    }

    public function test_it_can_retrieve_audits_from_audit_tag()
    {
        $this->app['config']->set('audit.tag_enabled', true);

        $user1 = User::factory()
            ->create();
        User::factory()->create([
            'first_name' => $user1->first_name
        ]);
        $auditTag = AuditTag::where('tag', $user1->first_name)->first();

        $this->assertCount(2, $auditTag->audits);
    }
}
