<?php

namespace Tests;

use EdipoElwes\Database\Rules\EfficientUuidExists;
use PHPUnit\Framework\Attributes\Test;
use Ramsey\Uuid\Uuid;
use Tests\Fixtures\EfficientUuidPost;

class EfficientUuidExistsRuleTest extends TestCase
{
    #[Test]
    public function it_passes_valid_existing_uuid()
    {
        /** @var \Tests\Fixtures\EfficientUuidPost $post */
        $post = factory(EfficientUuidPost::class)->create();

        $rule = new EfficientUuidExists(EfficientUuidPost::class);

        $this->assertTrue($rule->passes('uuid', $post->uuid));
    }

    #[Test]
    public function it_fails_on_non_existing_uuid()
    {
        $uuid = Uuid::uuid4();

        $rule = new EfficientUuidExists(EfficientUuidPost::class);

        $this->assertFalse($rule->passes('post_id', $uuid));
    }

    #[Test]
    public function it_fails_on_any_non_uuid_invalid_strings()
    {
        $uuid = '1235123564354633';

        $rule = new EfficientUuidExists(EfficientUuidPost::class, 'uuid');

        $this->assertFalse($rule->passes('post_id', $uuid));
    }

    #[Test]
    public function it_works_with_custom_uuid_column_name()
    {
        /** @var \Tests\Fixtures\EfficientUuidPost $post */
        $post = factory(EfficientUuidPost::class)->create();

        $rule = new EfficientUuidExists(EfficientUuidPost::class, 'custom_uuid');

        $this->assertTrue($rule->passes('custom_uuid', $post->custom_uuid));
    }
}
